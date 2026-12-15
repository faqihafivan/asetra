<?php

namespace App\Http\Controllers;

use App\Models\FundingSource;
use App\Models\Location;
use App\Models\MediaGallery;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class MediaGalleryController extends Controller
{
    public function index(Request $request): View
    {
        $query = MediaGallery::with(['capturer', 'item', 'fundingSource', 'location']);

        if ($request->filled('year')) {
            $query->whereYear('taken_at', $request->year);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('captured_by')) {
            $query->where('captured_by', $request->captured_by);
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('funding_source_id')) {
            $query->where('funding_source_id', $request->funding_source_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('folder_path', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $photos = $query->latest('taken_at')->paginate(24)->withQueryString();

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $yearExpr = $driver === 'sqlite' ? "strftime('%Y', taken_at)" : 'YEAR(taken_at)';
        $years = MediaGallery::selectRaw("DISTINCT {$yearExpr} as yr")
            ->whereNotNull('taken_at')
            ->orderByDesc('yr')
            ->pluck('yr')
            ->filter()
            ->values();

        if ($years->isEmpty()) {
            $years = collect([date('Y')]);
        }

        $users = User::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $fundingSources = FundingSource::orderBy('name')->get();
        $folders = MediaGallery::select('folder_path')->distinct()->orderBy('folder_path')->pluck('folder_path');

        return view('gallery.index', compact('photos', 'years', 'users', 'locations', 'fundingSources', 'folders'));
    }

    public function downloadZip(Request $request): BinaryFileResponse|\Illuminate\Http\RedirectResponse
    {
        $query = MediaGallery::query();

        if ($request->filled('year')) {
            $query->whereYear('taken_at', $request->year);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('captured_by')) {
            $query->where('captured_by', $request->captured_by);
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('funding_source_id')) {
            $query->where('funding_source_id', $request->funding_source_id);
        }

        $photos = $query->get();
        if ($photos->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada foto pada filter terpilih untuk diunduh.');
        }

        $zipDir = storage_path('app/temp');
        if (!is_dir($zipDir)) {
            mkdir($zipDir, 0755, true);
        }

        $zipFilename = 'galeri_asetra_' . date('Ymd_His') . '.zip';
        $zipPath = $zipDir . DIRECTORY_SEPARATOR . $zipFilename;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat arsip ZIP.');
        }

        foreach ($photos as $photo) {
            $relative = str_replace('storage/', '', $photo->file_path);
            if (Storage::disk('public')->exists($relative)) {
                $fullPath = Storage::disk('public')->path($relative);
                $zip->addFile($fullPath, $relative);
            }
        }
        $zip->close();

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }
}
