@extends('borrowing.layout')
@section('title', 'Equipment')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Equipment</h1>
    @can('create', App\Models\Equipment::class)
        <a href="{{ route('equipment.create') }}" class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Add equipment</a>
    @endcan
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search name or asset tag" class="rounded border-stone-300">
    <select name="category_id" class="rounded border-stone-300">
        <option value="">All categories</option>
        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <select name="status" class="rounded border-stone-300">
        <option value="">Any status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach
    </select>
    <select name="condition" class="rounded border-stone-300">
        <option value="">Any condition</option>
        @foreach ($conditions as $c)<option value="{{ $c->value }}" @selected(request('condition') === $c->value)>{{ $c->label() }}</option>@endforeach
    </select>
    <button class="rounded bg-stone-800 px-4 py-2 text-white">Filter</button>
</form>

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr>
        <th class="p-3">Asset tag</th><th class="p-3">Name</th><th class="p-3">Category</th><th class="p-3">Condition</th>
        <th class="p-3">Status</th><th class="p-3">Available</th><th class="p-3"></th>
    </tr></thead>
    <tbody>
    @forelse ($equipment as $item)
        <tr class="border-t border-stone-200">
            <td class="p-3">{{ $item->asset_tag }}</td>
            <td class="p-3 font-medium">{{ $item->name }}</td>
            <td class="p-3">{{ $item->category->name }}</td>
            <td class="p-3">{{ $item->condition->label() }}</td>
            <td class="p-3">{{ $item->status->label() }}</td>
            <td class="p-3">{{ $item->quantity_available }} / {{ $item->quantity_total }}</td>
            <td class="flex gap-3 p-3">
                @can('update', $item)<a class="text-teal-800 underline" href="{{ route('equipment.edit', $item) }}">Edit</a>@endcan
                @can('delete', $item)
                    <form method="POST" action="{{ route('equipment.destroy', $item) }}" onsubmit="return confirm('Delete this equipment?')">@csrf @method('DELETE')
                        <button class="text-red-700 underline">Delete</button>
                    </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="p-6 text-center text-stone-500">No equipment matches these filters. Clear them or add new equipment.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $equipment->links() }}</div>
@endsection
