<?php

namespace App\Http\Controllers;

use App\Domain\Reports\BorrowingActivityReport;
use App\Domain\Reports\OverdueEquipmentReport;
use App\Domain\Reports\ReportGeneratorInterface;
use App\Models\BorrowTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    /** @var array<string, class-string<ReportGeneratorInterface>> */
    private const REPORTS = [
        'activity' => BorrowingActivityReport::class,
        'overdue' => OverdueEquipmentReport::class,
    ];

    public function show(Request $request, string $type): View
    {
        Gate::authorize('viewReports', BorrowTransaction::class);
        abort_unless(isset(self::REPORTS[$type]), 404);

        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        /** @var ReportGeneratorInterface $report */
        $report = app(self::REPORTS[$type]);
        $from = isset($filters['from']) ? Carbon::parse($filters['from']) : null;
        $to = isset($filters['to']) ? Carbon::parse($filters['to']) : null;

        return view('borrowing.reports.show', [
            'type' => $type,
            'report' => $report,
            'rows' => $report->rows($from, $to),
            'from' => $filters['from'] ?? null,
            'to' => $filters['to'] ?? null,
            'print' => $request->boolean('print'),
        ]);
    }
}
