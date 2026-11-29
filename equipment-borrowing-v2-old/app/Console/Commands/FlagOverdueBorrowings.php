<?php

namespace App\Console\Commands;

use App\Services\BorrowingService;
use Illuminate\Console\Command;

class FlagOverdueBorrowings extends Command
{
    protected $signature = 'borrowing:flag-overdue';

    protected $description = 'Mark issued equipment past its due date as overdue';

    public function handle(BorrowingService $service): int
    {
        $this->info($service->flagOverdue().' transaction(s) flagged as overdue.');

        return self::SUCCESS;
    }
}
