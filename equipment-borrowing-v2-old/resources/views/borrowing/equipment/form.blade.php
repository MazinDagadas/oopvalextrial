@extends('borrowing.layout')
@section('title', $equipment->exists ? 'Edit equipment' : 'Add equipment')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $equipment->exists ? 'Edit equipment' : 'Add equipment' }}</h1>
<form method="POST" action="{{ $equipment->exists ? route('equipment.update', $equipment) : route('equipment.store') }}"
      class="grid max-w-2xl gap-4 rounded border border-stone-200 bg-white p-6">
    @csrf
    @if ($equipment->exists) @method('PUT') @endif

    <label class="grid gap-1">Name
        <input name="name" value="{{ old('name', $equipment->name) }}" required class="rounded border-stone-300"></label>
    <label class="grid gap-1">Asset tag
        <input name="asset_tag" value="{{ old('asset_tag', $equipment->asset_tag) }}" required class="rounded border-stone-300"></label>
    <label class="grid gap-1">Category
        <select name="equipment_category_id" required class="rounded border-stone-300">
            <option value="">Choose a category</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('equipment_category_id', $equipment->equipment_category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select></label>
    <label class="grid gap-1">Description
        <textarea name="description" rows="3" class="rounded border-stone-300">{{ old('description', $equipment->description) }}</textarea></label>
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="grid gap-1">Total quantity
            <input type="number" min="1" name="quantity_total" value="{{ old('quantity_total', $equipment->quantity_total ?? 1) }}" required class="rounded border-stone-300"></label>
        <label class="grid gap-1">Replacement value (₱)
            <input type="number" step="0.01" min="0" name="replacement_value" value="{{ old('replacement_value', $equipment->replacement_value ?? 0) }}" required class="rounded border-stone-300"></label>
        <label class="grid gap-1">Status
            <select name="status" class="rounded border-stone-300">
                @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(old('status', $equipment->status?->value) === $s->value)>{{ $s->label() }}</option>@endforeach
            </select></label>
        <label class="grid gap-1">Condition
            <select name="condition" class="rounded border-stone-300">
                @foreach ($conditions as $c)<option value="{{ $c->value }}" @selected(old('condition', $equipment->condition?->value) === $c->value)>{{ $c->label() }}</option>@endforeach
            </select></label>
    </div>
    <div class="flex gap-3">
        <button class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Save equipment</button>
        <a href="{{ route('equipment.index') }}" class="px-4 py-2 text-stone-600 underline">Cancel</a>
    </div>
</form>
@endsection
