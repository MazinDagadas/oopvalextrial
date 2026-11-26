@extends('borrowing.layout')
@section('title', 'Audit trail')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">Audit trail</h1>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-2">
    <label class="grid gap-1 text-sm">Event
        <select name="action" class="rounded border-stone-300">
            <option value="">All events</option>
            @foreach ($actions as $a)<option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>@endforeach
        </select></label>
    <label class="grid gap-1 text-sm">From <input type="date" name="from" value="{{ request('from') }}" class="rounded border-stone-300"></label>
    <label class="grid gap-1 text-sm">To <input type="date" name="to" value="{{ request('to') }}" class="rounded border-stone-300"></label>
    <button class="rounded bg-stone-800 px-4 py-2 text-white">Filter</button>
</form>

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr><th class="p-3">When</th><th class="p-3">Who</th><th class="p-3">Event</th><th class="p-3">Details</th></tr></thead>
    <tbody>
    @forelse ($logs as $log)
        <tr class="border-t border-stone-200">
            <td class="whitespace-nowrap p-3">{{ $log->created_at->format('M d, Y g:i A') }}</td>
            <td class="p-3">{{ $log->user?->name ?? 'System' }}</td>
            <td class="p-3">{{ $log->action }}</td>
            <td class="p-3">{{ $log->description }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="p-6 text-center text-stone-500">No events recorded for these filters.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
