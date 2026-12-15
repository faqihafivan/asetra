<?php

namespace App\Http\Controllers;

use App\Models\AssetLoan;
use App\Models\AssetUnit;
use App\Models\SchoolSetting;
use App\Services\AssetLoanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssetLoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = AssetLoan::with(['assetUnit.item', 'assetUnit.location', 'creator', 'returner']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhere('borrower_name', 'like', "%{$search}%")
                  ->orWhereHas('assetUnit', fn ($uq) => $uq->where('asset_code', 'like', "%{$search}%"));
            });
        }

        $loans = $query->latest('loan_date')->latest('id')->paginate(15)->withQueryString();

        return view('asset_loans.index', compact('loans'));
    }

    public function create(Request $request): View
    {
        $units = AssetUnit::with(['item', 'location'])
            ->where('availability_status', 'tersedia')
            ->where('condition', '!=', 'HILANG')
            ->orderBy('asset_code')
            ->get();
        $selectedUnitId = $request->query('unit_id');

        return view('asset_loans.create', compact('units', 'selectedUnitId'));
    }

    public function store(Request $request, AssetLoanService $service): RedirectResponse
    {
        $validated = $request->validate([
            'asset_unit_id' => 'required|exists:asset_units,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_unit' => 'nullable|string|max:255',
            'purpose' => 'nullable|string',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ], [
            'asset_unit_id.required' => 'Unit alat wajib dipilih.',
            'borrower_name.required' => 'Nama peminjam wajib diisi.',
            'loan_date.required' => 'Tanggal pinjam wajib diisi.',
            'due_date.required' => 'Tanggal batas pengembalian wajib diisi.',
            'due_date.after_or_equal' => 'Batas pengembalian harus sama atau setelah tanggal pinjam.',
        ]);

        try {
            $loan = $service->createLoan($validated, Auth::id());

            return redirect()->route('asset_loans.index')
                ->with('success', "Peminjaman berhasil dicatat dengan nomor: {$loan->loan_number}.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function returnLoan(Request $request, AssetLoan $assetLoan, AssetLoanService $service): RedirectResponse
    {
        $validated = $request->validate([
            'condition_after' => 'required|in:B,KB,RB,HILANG',
            'notes' => 'nullable|string',
            'photo' => 'nullable|required_if:condition_after,RB|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ], [
            'condition_after.required' => 'Kondisi alat saat kembali wajib dipilih.',
            'photo.required_if' => 'Foto bukti wajib diunggah apabila alat dikembalikan dalam kondisi Rusak Berat (RB).',
        ]);

        try {
            $service->returnLoan(
                $assetLoan->id,
                $validated['condition_after'],
                Auth::id(),
                $validated['notes'] ?? null,
                $request->file('photo')
            );

            return redirect()->route('asset_loans.index')
                ->with('success', "Alat pada pinjaman {$assetLoan->loan_number} telah dikembalikan (Kondisi: {$validated['condition_after']}).");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function receiptPdf(AssetLoan $assetLoan)
    {
        $assetLoan->load(['assetUnit.item', 'assetUnit.location', 'creator', 'returner']);
        $setting = SchoolSetting::current();

        $pdf = Pdf::loadView('asset_loans.receipt_pdf', compact('assetLoan', 'setting'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream("Struk_Pinjam_{$assetLoan->loan_number}.pdf");
    }
}
