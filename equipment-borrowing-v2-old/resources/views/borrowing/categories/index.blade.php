@extends('borrowing.layout')
@section('title', 'Categories')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">Equipment categories</h1>

<form method="POST" action="{{ route('categories.store') }}" class="mb-6 flex flex-wrap gap-2 rounded border border-stone-200 bg-white p-4">
    @csrf
    <input name="name" placeholder="Category name" required class="rounded border-stone-300">
    <input name="description" placeholder="Description (optional)" class="min-w-64 flex-1 rounded border-stone-300">
    <button class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Add category</button>
</form>

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr><th class="p-3">Name</th><th class="p-3">Description</th><th class="p-3">Items</th><th class="p-3"></th></tr></thead>
    <tbody>
    @forelse ($categories as $category)
        <tr class="border-t border-stone-200">
            <form method="POST" action="{{ route('categories.update', $category) }}" id="cat-{{ $category->id }}">@csrf @method('PUT')</form>
            <td class="p-3"><input form="cat-{{ $category->id }}" name="name" value="{{ $category->name }}" class="w-full rounded border-stone-300"></td>
            <td class="p-3"><input form="cat-{{ $category->id }}" name="description" value="{{ $category->description }}" class="w-full rounded border-stone-300"></td>
            <td class="p-3">{{ $category->equipment_count }}</td>
            <td class="flex gap-3 p-3">
                <button form="cat-{{ $category->id }}" class="text-teal-800 underline">Save</button>
                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')
                    <button class="text-red-700 underline">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="p-6 text-center text-stone-500">No categories yet. Add one above before registering equipment.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
