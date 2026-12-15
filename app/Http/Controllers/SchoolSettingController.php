<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SchoolSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SchoolSetting::current();

        return view('settings.school', compact('setting'));
    }

    public function update(Request $request, ActivityLogService $logService): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'principal_name' => 'required|string|max:255',
            'principal_nip' => 'nullable|string|max:100',
            'asset_officer_name' => 'required|string|max:255',
            'asset_officer_nip' => 'nullable|string|max:100',
            'active_semester' => 'required|string|max:100',
            'letterhead' => 'nullable|image|mimes:jpeg,png,jpg|mimetypes:image/jpeg,image/png|max:4096',
        ], [
            'school_name.required' => 'Nama sekolah wajib diisi.',
            'city.required' => 'Nama kota dokumen wajib diisi.',
            'principal_name.required' => 'Nama Kepala Sekolah wajib diisi.',
            'asset_officer_name.required' => 'Nama Pengurus Barang Pembantu wajib diisi.',
            'active_semester.required' => 'Semester aktif wajib diisi.',
        ]);

        $setting = SchoolSetting::current();
        $data = collect($validated)->except('letterhead')->toArray();
        $oldLetterhead = $setting->letterhead_path;
        $hasNewLetterhead = $request->hasFile('letterhead');

        DB::transaction(function () use ($request, $setting, &$data, $hasNewLetterhead, $logService) {
            if ($hasNewLetterhead) {
                $path = $request->file('letterhead')->store('settings', 'public');
                $data['letterhead_path'] = 'storage/' . $path;
            }

            $setting->update($data);
            $logService->log('settings.update', 'Memperbarui pengaturan sekolah, Kop Surat, & pejabat penanda tangan KIR', $setting);
        });

        if ($hasNewLetterhead && $oldLetterhead) {
            Storage::disk('public')->delete(str_replace('storage/', '', $oldLetterhead));
        }
        Cache::forget('asetra.school_setting');

        return redirect()->route('settings.school.edit')
            ->with('success', 'Pengaturan sekolah & penanda tangan KIR berhasil disimpan.');
    }
}
