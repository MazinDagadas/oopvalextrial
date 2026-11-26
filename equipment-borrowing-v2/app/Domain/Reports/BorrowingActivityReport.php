<?php

namespace App\Domain\Reports;

use App\Models\BorrowTransaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BorrowingActivityReport implements ReportGeneratorInterface
{
    public function title(): string
    {
        return 'Borrowing activity';
    }

    public function columns(): array
    {
        return ['Reference', 'Borrower', 'Equipment', 'Requested', 'Due', 'Returned', 'Status'];
    }

    public function rows(?Carbon $from, ?Carbon $to): Collection
    {
        return BorrowTransaction::with(['borrower', 'items.equipment'])
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->orderBy('created_at')
            ->get()
            ->map(fn (BorrowTransaction $t) => [
                $t->reference,
                $t->borrower->name,
                $t->items->map(fn ($i) => $i->equipment->name.' ×'.$i->quantity)->implode(', '),
                $t->created_at->format('M d, Y'),
                $t->due_at->format('M d, Y'),
                $t->returned_at?->format('M d, Y') ?? '—',
                $t->status->label(),
            ]);
    }
}
