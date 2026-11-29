@extends('borrowing.layout')
@section('title', 'Borrowings')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Borrowings</h1>
    @can('create', App\Models\BorrowTransaction::class)
        <a href="{{ route('borrowings.create') }}" class="rounded bg-primary px-4 py-2 text-white hover:bg-primary-dark">New request</a>
    @endcan
</div>


@php
    $cards = [
        ['Pending requests', 'pending', 'from-[#0162e8] to-[#8ab4f8]'],
        ['Currently borrowed', 'issued', 'from-[#019667] to-[#4ddbaa]'],
        ['Overdue', 'overdue', 'from-[#f93a5a] to-[#f7778c]'],
        ['Returned', 'returned', 'from-[#f76b1c] to-[#f5a860]'],
    ];
@endphp
<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as [$label, $key, $gradient])
        <div class="rounded-lg bg-gradient-to-r {{ $gradient }} p-5 text-white shadow-card">
            <div class="text-xs font-bold uppercase tracking-wide">{{ $label }}</div>
            <div class="mt-2 text-3xl font-bold">{{ $counts[$key] ?? 0 }}</div>
            <div class="mt-1 text-xs opacity-90">Borrow transactions</div>
        </div>
    @endforeach
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search reference or borrower" class="rounded border-stone-300">
    <select name="status" class="rounded border-stone-300">
        <option value="">Any status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
    </select>
    <button class="rounded bg-ink px-4 py-2 text-white">Filter</button>
</form>

<div class="overflow-x-auto rounded-lg bg-white shadow-card">
<table class="w-full text-left text-sm">
    <thead class="bg-canvas text-ink"><tr>
        <th class="p-3">Reference</th><th class="p-3">Borrower</th><th class="p-3">Equipment</th><th class="p-3">Due</th><th class="p-3">Status</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @forelse ($transactions as $t)
        <tr class="border-t border-slate-100">
            <td class="p-3 font-medium">{{ $t->reference }}</td>
            <td class="p-3">{{ $t->borrower->name }}</td>
            <td class="p-3">{{ $t->items->map(fn ($i) => $i->equipment->name.' ×'.$i->quantity)->implode(', ') }}</td>
            <td class="p-3">{{ $t->due_at->format('M d, Y') }}</td>
            <td class="p-3">@include('borrowing.partials.status-badge', ['status' => $t->status])</td>
            <td class="p-3"><a class="text-primary underline" href="{{ route('borrowings.show', $t) }}">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-stone-500">No borrowings yet. Start with a new request.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
