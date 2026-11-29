<?php

namespace App\Http\Controllers;

use App\Domain\Eligibility\EligibilityRuleResolver;
use App\Enums\BorrowStatus;
use App\Enums\EquipmentCondition;
use App\Exceptions\BorrowingException;
use App\Models\BorrowTransaction;
use App\Models\Equipment;
use App\Models\Penalty;
use App\Services\BorrowingService;
use App\Services\PenaltyService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BorrowTransactionController extends Controller
{
    public function index(Request $request, BorrowingService $service): View
    {
        Gate::authorize('viewAny', BorrowTransaction::class);

        $service->flagOverdue();
        $user = $request->user();

        $transactions = BorrowTransaction::with(['borrower', 'items.equipment'])
            ->when(! $user->canManageBorrowing(), fn ($q) => $q->where('borrower_id', $user->id))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('reference', 'like', "%{$term}%")
                ->orWhereHas('borrower', fn ($b) => $b->where('name', 'like', "%{$term}%"))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = BorrowTransaction::query()
            ->when(! $user->canManageBorrowing(), fn ($q) => $q->where('borrower_id', $user->id))
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('borrowing.borrowings.index', [
            'transactions' => $transactions,
            'statuses' => BorrowStatus::cases(),
            'counts' => $counts,
        ]);
    }

    public function create(Request $request, EligibilityRuleResolver $rules, BorrowingService $service, PenaltyService $penalties): View
    {
        Gate::authorize('create', BorrowTransaction::class);

        $user = $request->user();

        return view('borrowing.borrowings.create', [
            'equipment' => Equipment::with('category')->borrowable()->orderBy('name')->get(),
            'rule' => $rules->for($user),
            'activeQty' => $service->activeQuantity($user),
            'unpaid' => $penalties->unpaidTotal($user),
        ]);
    }

    public function store(Request $request, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('create', BorrowTransaction::class);

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'due_at' => ['required', 'date'],
            'purpose' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $transaction = $service->request($request->user(), $data['items'], Carbon::parse($data['due_at']), $data['purpose'] ?? null);
        } catch (BorrowingException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('borrowings.show', $transaction)->with('success', 'Request submitted. Staff will review it.');
    }

    public function show(BorrowTransaction $borrowing): View
    {
        Gate::authorize('view', $borrowing);

        $borrowing->load(['borrower', 'processor', 'items.equipment', 'penalties']);

        return view('borrowing.borrowings.show', ['transaction' => $borrowing, 'conditions' => EquipmentCondition::cases()]);
    }

    public function approve(Request $request, BorrowTransaction $borrowing, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('approve', $borrowing);

        return $this->run(fn () => $service->approve($borrowing, $request->user()), 'Request approved.');
    }

    public function reject(Request $request, BorrowTransaction $borrowing, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('reject', $borrowing);
        $data = $request->validate(['remarks' => ['nullable', 'string', 'max:500']]);

        return $this->run(fn () => $service->reject($borrowing, $request->user(), $data['remarks'] ?? null), 'Request rejected.');
    }

    public function issue(Request $request, BorrowTransaction $borrowing, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('issue', $borrowing);

        return $this->run(fn () => $service->issue($borrowing, $request->user()), 'Equipment issued.');
    }

    public function processReturn(Request $request, BorrowTransaction $borrowing, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('processReturn', $borrowing);
        $data = $request->validate([
            'conditions' => ['nullable', 'array'],
            'conditions.*' => ['required', Rule::enum(EquipmentCondition::class)],
        ]);

        return $this->run(fn () => $service->receiveReturn($borrowing, $request->user(), $data['conditions'] ?? []), 'Return recorded.');
    }

    public function cancel(Request $request, BorrowTransaction $borrowing, BorrowingService $service): RedirectResponse
    {
        Gate::authorize('cancel', $borrowing);

        return $this->run(fn () => $service->cancel($borrowing, $request->user()), 'Request cancelled.');
    }

    public function payPenalty(Penalty $penalty, PenaltyService $penalties): RedirectResponse
    {
        Gate::authorize('managePenalties', $penalty->transaction);

        if (! $penalty->is_paid) {
            $penalties->markPaid($penalty);
        }

        return back()->with('success', 'Penalty marked as paid.');
    }

    private function run(Closure $action, string $successMessage): RedirectResponse
    {
        try {
            $action();
        } catch (BorrowingException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $successMessage);
    }
}
