<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificationService;

class CheckDocumentExpiry extends Command
{
    protected $signature = 'notifications:check-documents';
    protected $description = 'Check STNK/KIR expiry for all units and create notifications (H-30)';

    public function handle(): int
    {
        $count = NotificationService::checkDocumentExpiry();

        if ($count > 0) {
            $this->info("Created {$count} document expiry notifications.");
        } else {
            $this->info('No document expiry notifications needed.');
        }

        return self::SUCCESS;
    }
}
