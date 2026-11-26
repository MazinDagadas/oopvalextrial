@extends('borrowing.layout')
@section('title', 'Users')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Users</h1>
    <a href="{{ route('users.create') }}" class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Add user</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search name or email" class="rounded border-stone-300">
    <select name="role" class="rounded border-stone-300">
        <option value="">Any role</option>
        @foreach ($roles as $r)<option value="{{ $r->value }}" @selected(request('role') === $r->value)>{{ $r->label() }}</option>@endforeach
    </select>
    <button class="rounded bg-stone-800 px-4 py-2 text-white">Filter</button>
</form>

<div class="overflow-x-auto rounded border border-stone-200 bg-white">
<table class="w-full text-left text-sm">
    <thead class="bg-stone-100"><tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="p-3">Borrower type</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
    <tbody>
    @forelse ($users as $u)
        <tr class="border-t border-stone-200">
            <td class="p-3 font-medium">{{ $u->name }}</td>
            <td class="p-3">{{ $u->email }}</td>
            <td class="p-3">{{ $u->roleOrDefault()->label() }}</td>
            <td class="p-3">{{ $u->borrower_type?->label() ?? '—' }}</td>
            <td class="p-3">{{ $u->isActive() ? 'Active' : 'Deactivated' }}</td>
            <td class="flex gap-3 p-3">
                <a class="text-teal-800 underline" href="{{ route('users.edit', $u) }}">Edit</a>
                @unless ($u->is(auth()->user()))
                    <form method="POST" action="{{ route('users.toggle', $u) }}">@csrf @method('PATCH')
                        <button class="text-stone-700 underline">{{ $u->isActive() ? 'Deactivate' : 'Activate' }}</button></form>
                @endunless
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-stone-500">No users match these filters.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
