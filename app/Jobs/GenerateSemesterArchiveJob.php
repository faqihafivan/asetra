<?php

namespace App\Jobs;

use App\Services\SemesterArchiveService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class GenerateSemesterArchiveJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function __construct(
        public ?string $semester = null,
        public ?int $userId = null,
    ) {}

    public function handle(SemesterArchiveService $archiveService): void
    {
        $result = $archiveService->generateSemesterZip($this->semester);

        if ($this->userId) {
            Cache::put("asetra.archive_job.{$this->userId}", [
                'filename' => $result['filename'],
                'path' => $result['path'],
                'semester' => $result['semester'],
                'finished_at' => now()->toIso8601String(),
            ], now()->addHours(12));
        }
    }
}
