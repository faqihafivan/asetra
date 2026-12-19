<?php

namespace App\Console\Commands;

use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Throwable;

class GenerateUserManualCommand extends Command
{
    protected $signature = 'asetra:generate-manual {--output=paket-panduan-asetra-smkn3-palu/01_Buku_Panduan_ASETRA_SMKN3_Palu.pdf : Path file PDF tujuan relatif terhadap root proyek atau absolut}';

    protected $description = 'Generate Buku Panduan Penggunaan Sistem ASETRA v2.2 (PDF A4) untuk Bendahara & Sarpras SMKN 3 Palu';

    public function handle(): int
    {
        $outputOption = (string) $this->option('output');
        $outputPath = $this->isAbsolutePath($outputOption)
            ? $outputOption
            : base_path($outputOption);

        $setting = $this->resolveSchoolSetting();

        $logoBase64 = null;
        $logoPath = public_path('logo.png');
        if (File::exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,'.base64_encode(File::get($logoPath));
        }

        Carbon::setLocale('id');
        $generatedAt = Carbon::now('Asia/Makassar')->translatedFormat('d F Y');

        $pdf = Pdf::loadView('docs.user_manual_pdf', [
            'schoolName' => $setting['school_name'],
            'city' => $setting['city'],
            'principalName' => $setting['principal_name'],
            'principalNip' => $setting['principal_nip'],
            'assetOfficerName' => $setting['asset_officer_name'],
            'assetOfficerNip' => $setting['asset_officer_nip'],
            'activeSemester' => $setting['active_semester'],
            'logoBase64' => $logoBase64,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'portrait');

        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);

        $directory = dirname($outputPath);
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        File::put($outputPath, $pdf->output());

        $sizeKb = number_format(File::size($outputPath) / 1024, 1);
        $this->info("Buku Panduan PDF berhasil dibuat: {$outputPath} ({$sizeKb} KB)");

        return self::SUCCESS;
    }

    /**
     * @return array<string, string>
     */
    private function resolveSchoolSetting(): array
    {
        $defaults = [
            'school_name' => 'SMK Negeri 3 Palu',
            'city' => 'Palu',
            'principal_name' => 'H. Hamka, S.Pd',
            'principal_nip' => '19690427 199412 1 003',
            'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
            'asset_officer_nip' => '19940203 201908 1 001',
            'active_semester' => 'Ganjil 2026/2027',
        ];

        try {
            $setting = SchoolSetting::current();

            return [
                'school_name' => $setting->school_name ?: $defaults['school_name'],
                'city' => $setting->city ?: $defaults['city'],
                'principal_name' => $setting->principal_name ?: $defaults['principal_name'],
                'principal_nip' => $setting->principal_nip ?: $defaults['principal_nip'],
                'asset_officer_name' => $setting->asset_officer_name ?: $defaults['asset_officer_name'],
                'asset_officer_nip' => $setting->asset_officer_nip ?: $defaults['asset_officer_nip'],
                'active_semester' => $setting->active_semester ?: $defaults['active_semester'],
            ];
        } catch (Throwable) {
            return $defaults;
        }
    }

    private function isAbsolutePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, '\\')
            || preg_match('/^[A-Za-z]:[\\\\\/]/', $path) === 1;
    }
}
