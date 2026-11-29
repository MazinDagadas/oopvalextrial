@extends('borrowing.layout')
@section('title', $transaction->reference)
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-3">
    <h1 class="text-2xl font-semibold">{{ $transaction->reference }}</h1>
    @include('borrowing.partials.status-badge', ['status' => $transaction->status])
</div>

<dl class="mb-6 grid max-w-3xl gap-x-6 gap-y-2 rounded border border-stone-200 bg-white p-4 text-sm sm:grid-cols-2">
    <div><dt class="text-stone-500">Borrower</dt><dd>{{ $transaction->borrower->name }}</dd></div>
    <div><dt class="text-stone-500">Due</dt><dd>{{ $transaction->due_at->format('M d, Y') }}</dd></div>
    <div><dt class="text-stone-500">Requested</dt><dd>{{ $transaction->created_at->format('M d, Y g:i A') }}</dd></div>
    <div><dt class="text-stone-500">Handled by</dt><dd>{{ $transaction->processor?->name ?? '—' }}</dd></div>
    <div><dt class="text-stone-500">Issued</dt><dd>{{ $transaction->issued_at?->format('M d, Y g:i A') ?? '—' }}</dd></div>
    <div><dt class="text-stone-500">Returned</dt><dd>{{ $transaction->returned_at?->format('M d, Y g:i A') ?? '—' }}</dd></div>
    <div class="sm:col-span-2"><dt class="text-stone-500">Purpose</dt><dd>{{ $transaction->purpose ?: '—' }}</dd></div>
    @if ($transaction->remarks)
        <div class="sm:col-span-2"><dt class="text-stone-500">Remarks</dt><dd>{{ $transaction->remarks }}</dd></div>
    @endif
</dl>

@php $canReturn = in_array($transaction->status->value, ['issued', 'overdue']) && auth()->user()->can('processReturn', $transaction); @endphp

<form method="POST" action="{{ route('borrowings.return', $transaction) }}">
    @csrf
    <div class="mb-6 overflow-x-auto rounded border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-stone-100"><tr><th class="p-3">Equipment</th><th class="p-3">Qty</th><th class="p-3">{{ $canReturn ? 'Condition on return' : 'Returned as' }}</th></tr></thead>
        <tbody>
        @foreach ($transaction->items as $item)
            <tr class="border-t border-stone-200">
                <td class="p-3">{{ $item->equipment->name }}</td>
                <td class="p-3">{{ $item->quantity }}</td>
                <td class="p-3">
                    @if ($canReturn)
                        <select name="conditions[{{ $item->id }}]" class="rounded border-stone-300">
                            @foreach ($conditions as $c)<option value="{{ $c->value }}">{{ $c->label() }}</option>@endforeach
                        </select>
                    @else
                        {{ $item->return_condition?->label() ?? '—' }}
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @if ($canReturn)
        <button class="mb-6 rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Record return</button>
    @endif
</form>

<div class="mb-8 flex flex-wrap gap-3">
    @can('approve', $transaction)
        @if ($transaction->status === App\Enums\BorrowStatus::Pending)
            <form method="POST" action="{{ route('borrowings.approve', $transaction) }}">@csrf
                <button class="rounded bg-sky-700 px-4 py-2 text-white">Approve</button></form>
            <form method="POST" action="{{ route('borrowings.reject', $transaction) }}" class="flex gap-2">@csrf
                <input name="remarks" placeholder="Reason for rejecting" class="rounded border-stone-300">
                <button class="rounded bg-stone-700 px-4 py-2 text-white">Reject</button></form>
        @endif
    @endcan
    @can('issue', $transaction)
        @if ($transaction->status === App\Enums\BorrowStatus::Approved)
            <form method="POST" action="{{ route('borrowings.issue', $transaction) }}">@csrf
                <button class="rounded bg-teal-800 px-4 py-2 text-white">Issue equipment</button></form>
        @endif
    @endcan
    @can('cancel', $transaction)
        @if (in_array($transaction->status->value, ['pending', 'approved']))
            <form method="POST" action="{{ route('borrowings.cancel', $transaction) }}" onsubmit="return confirm('Cancel this request?')">@csrf
                <button class="rounded border border-red-300 px-4 py-2 text-red-800">Cancel request</button></form>
        @endif
    @endcan
</div>

@if ($transaction->penalties->isNotEmpty())
    <h2 class="mb-2 text-lg font-semibold">Penalties</h2>
    <div class="overflow-x-auto rounded border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-stone-100"><tr><th class="p-3">Type</th><th class="p-3">Reason</th><th class="p-3">Amount</th><th class="p-3">Paid</th></tr></thead>
        <tbody>
        @foreach ($transaction->penalties as $p)
            <tr class="border-t border-stone-200">
                <td class="p-3">{{ ucfirst($p->type) }}</td>
                <td class="p-3">{{ $p->reason }}</td>
                <td class="p-3">₱{{ number_format($p->amount, 2) }}</td>
                <td class="p-3">
                    @if ($p->is_paid) Paid {{ $p->paid_at->format('M d, Y') }}
                    @else
                        Unpaid
                        @can('managePenalties', $transaction)
                            <form method="POST" action="{{ route('penalties.pay', $p) }}" class="ml-2 inline">@csrf
                                <button class="text-teal-800 underline">Mark paid</button></form>
                        @endcan
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endif
@endsection
