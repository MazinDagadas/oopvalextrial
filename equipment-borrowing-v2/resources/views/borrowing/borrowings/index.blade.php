@extends('borrowing.layout')
@section('title', 'Borrowings')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Borrowings</h1>
    @can('create', App\Models\BorrowTransaction::class)
        <a href="{{ route('borrowings.create') }}" class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">New request</a>
    @endcan
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search reference or borrower" class="rounded border-stone-300">
    <select name="status" class="rounded border-stone-300">
        <option value="">Any status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
    </select>
    <button class="rounded bg-stone-800 px-4 py-2 text-white">Filter</button>
</form>

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr>
        <th class="p-3">Reference</th><th class="p-3">Borrower</th><th class="p-3">Equipment</th><th class="p-3">Due</th><th class="p-3">Status</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @forelse ($transactions as $t)
        <tr class="border-t border-stone-200">
            <td class="p-3 font-medium">{{ $t->reference }}</td>
            <td class="p-3">{{ $t->borrower->name }}</td>
            <td class="p-3">{{ $t->items->map(fn ($i) => $i->equipment->name.' ×'.$i->quantity)->implode(', ') }}</td>
            <td class="p-3">{{ $t->due_at->format('M d, Y') }}</td>
            <td class="p-3">@include('borrowing.partials.status-badge', ['status' => $t->status])</td>
            <td class="p-3"><a class="text-teal-800 underline" href="{{ route('borrowings.show', $t) }}">Open</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-stone-500">No borrowings yet. Start with a new request.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
