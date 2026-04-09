<?php

namespace App\Jobs;

use App\Mail\CsvImportCompletedMail;
use App\Models\User;
use App\Services\CsvImportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class ImportUsersFromCsvJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 300;

    public function __construct(
        private string $filePath,
        private int $adminId,
    ) {}

    public function handle(CsvImportService $csvImportService): void
    {
        $result = $csvImportService->import($this->filePath);

        $admin = User::find($this->adminId);
        if ($admin) {
            Mail::to($admin->email)->send(new CsvImportCompletedMail(
                imported: $result['imported'],
                errors: $result['errors'],
            ));
        }

        if (file_exists($this->filePath)) {
            unlink($this->filePath);
        }
    }
}
