<?php

namespace App\Domain\Reports;

use App\Enums\BorrowStatus;
use App\Enums\EquipmentCondition;
use App\Models\BorrowItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class OverdueEquipmentReport implements ReportGeneratorInterface
{
    public function title(): string
    {
        return 'Overdue and damaged equipment';
    }

    public function columns(): array
    {
        return ['Issue', 'Reference', 'Borrower', 'Equipment', 'Qty', 'Detail'];
    }

    public function rows(?Carbon $from, ?Carbon $to): Collection
    {
        $overdue = BorrowItem::with(['transaction.borrower', 'equipment'])
            ->whereHas('transaction', fn ($q) => $q
                ->whereIn('status', [BorrowStatus::Issued->value, BorrowStatus::Overdue->value])
                ->whereDate('due_at', '<', Carbon::today())
                ->when($from, fn ($q) => $q->whereDate('due_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('due_at', '<=', $to)))
            ->get()
            ->map(fn (BorrowItem $i) => [
                'Overdue', $i->transaction->reference, $i->transaction->borrower->name,
                $i->equipment->name, $i->quantity,
                $i->transaction->daysLate().' day(s) late, due '.$i->transaction->due_at->format('M d, Y'),
            ]);

        $damaged = BorrowItem::with(['transaction.borrower', 'equipment'])
            ->where('return_condition', EquipmentCondition::Damaged->value)
            ->whereHas('transaction', fn ($q) => $q
                ->when($from, fn ($q) => $q->whereDate('returned_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('returned_at', '<=', $to)))
            ->get()
            ->map(fn (BorrowItem $i) => [
                'Damaged', $i->transaction->reference, $i->transaction->borrower->name,
                $i->equipment->name, $i->quantity,
                'Returned damaged on '.$i->transaction->returned_at?->format('M d, Y'),
            ]);

        return $overdue->concat($damaged)->values();
    }
}
