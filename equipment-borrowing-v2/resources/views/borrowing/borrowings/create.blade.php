@extends('borrowing.layout')
@section('title', 'New borrowing request')
@section('content')
<h1 class="mb-2 text-2xl font-semibold">New borrowing request</h1>
<p class="mb-4 text-stone-600">
    {{ $rule->label() }} limits: up to {{ $rule->maxItems() }} items at once ({{ $activeQty }} currently active) for up to {{ $rule->maxLoanDays() }} day(s).
</p>
@if ($unpaid > 0)
    <div class="mb-4 rounded border border-amber-300 bg-amber-50 px-4 py-2 text-amber-900">
        You owe ₱{{ number_format($unpaid, 2) }} in unpaid penalties. Settle them with staff before submitting a request.
    </div>
@endif

<form method="POST" action="{{ route('borrowings.store') }}" class="grid gap-4">
    @csrf
    <div class="overflow-x-auto rounded border border-stone-200 bg-white">
    <table class="w-full text-left text-sm">
        <thead class="bg-stone-100"><tr><th class="p-3">Equipment</th><th class="p-3">Category</th><th class="p-3">Condition</th><th class="p-3">Available</th><th class="p-3">Quantity</th></tr></thead>
        <tbody>
        @forelse ($equipment as $item)
            <tr class="border-t border-stone-200">
                <td class="p-3 font-medium">{{ $item->name }} <span class="text-stone-500">({{ $item->asset_tag }})</span></td>
                <td class="p-3">{{ $item->category->name }}</td>
                <td class="p-3">{{ $item->condition->label() }}</td>
                <td class="p-3">{{ $item->quantity_available }}</td>
                <td class="p-3"><input type="number" min="0" max="{{ $item->quantity_available }}" name="items[{{ $item->id }}]"
                    value="{{ old('items.'.$item->id, 0) }}" class="w-20 rounded border-stone-300"></td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-stone-500">Nothing is available to borrow right now. Check back after equipment is returned.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="grid max-w-xl gap-4 rounded border border-stone-200 bg-white p-4">
        <label class="grid gap-1">Return by
            <input type="date" name="due_at" required min="{{ now()->toDateString() }}" max="{{ now()->addDays($rule->maxLoanDays())->toDateString() }}"
                value="{{ old('due_at', now()->addDays($rule->maxLoanDays())->toDateString()) }}" class="rounded border-stone-300"></label>
        <label class="grid gap-1">Purpose
            <textarea name="purpose" rows="2" class="rounded border-stone-300">{{ old('purpose') }}</textarea></label>
        <div><button class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Submit request</button></div>
    </div>
</form>
@endsection
