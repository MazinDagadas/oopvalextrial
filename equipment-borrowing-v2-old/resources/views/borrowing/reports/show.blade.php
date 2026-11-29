@extends('borrowing.layout')
@section('title', $report->title())
@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <div>
        <h1 class="text-2xl font-semibold">{{ $report->title() }}</h1>
        <p class="text-sm text-stone-600">
            {{ $from || $to ? 'Period: '.($from ?: 'start').' to '.($to ?: 'today') : 'All dates' }}
            · generated {{ now()->format('M d, Y g:i A') }}
        </p>
    </div>
    @if ($print)
        <button onclick="window.print()" class="no-print rounded bg-teal-800 px-4 py-2 text-white">Print this report</button>
    @endif
</div>

@unless ($print)
    <form method="GET" class="no-print mb-4 flex flex-wrap items-end gap-2">
        <label class="grid gap-1 text-sm">From <input type="date" name="from" value="{{ $from }}" class="rounded border-stone-300"></label>
        <label class="grid gap-1 text-sm">To <input type="date" name="to" value="{{ $to }}" class="rounded border-stone-300"></label>
        <button class="rounded bg-stone-800 px-4 py-2 text-white">Apply dates</button>
        <a target="_blank" href="{{ route('reports.show', ['type' => $type, 'from' => $from, 'to' => $to, 'print' => 1]) }}"
           class="rounded border border-stone-400 px-4 py-2">Printable view</a>
    </form>
@endunless

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr>@foreach ($report->columns() as $col)<th class="p-3">{{ $col }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse ($rows as $row)
        <tr class="border-t border-stone-200">@foreach ($row as $cell)<td class="p-3">{{ $cell }}</td>@endforeach</tr>
    @empty
        <tr><td colspan="{{ count($report->columns()) }}" class="p-6 text-center text-stone-500">No records for this period.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<p class="mt-3 text-sm text-stone-600">{{ $rows->count() }} record(s)</p>
@endsection
