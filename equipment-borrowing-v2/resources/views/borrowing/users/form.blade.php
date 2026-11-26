@extends('borrowing.layout')
@section('title', $user->exists ? 'Edit user' : 'Add user')
@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $user->exists ? 'Edit user' : 'Add user' }}</h1>
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}"
      class="grid max-w-xl gap-4 rounded border border-stone-200 bg-white p-6">
    @csrf
    @if ($user->exists) @method('PUT') @endif

    <label class="grid gap-1">Full name
        <input name="name" value="{{ old('name', $user->name) }}" required class="rounded border-stone-300"></label>
    <label class="grid gap-1">Email
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="rounded border-stone-300"></label>
    <label class="grid gap-1">{{ $user->exists ? 'New password (leave blank to keep the current one)' : 'Password' }}
        <input type="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="8" class="rounded border-stone-300"></label>
    <label class="grid gap-1">Phone
        <input name="phone" value="{{ old('phone', $user->phone) }}" class="rounded border-stone-300"></label>
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="grid gap-1">Role
            <select name="role" class="rounded border-stone-300">
                @foreach ($roles as $r)<option value="{{ $r->value }}" @selected(old('role', $user->role?->value ?? 'borrower') === $r->value)>{{ $r->label() }}</option>@endforeach
            </select></label>
        <label class="grid gap-1">Borrower type
            <select name="borrower_type" class="rounded border-stone-300">
                <option value="">Not a borrower</option>
                @foreach ($types as $t)<option value="{{ $t->value }}" @selected(old('borrower_type', $user->borrower_type?->value) === $t->value)>{{ $t->label() }}</option>@endforeach
            </select></label>
    </div>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->isActive() : true)) class="rounded border-stone-300">
        Account is active</label>
    <div class="flex gap-3">
        <button class="rounded bg-teal-800 px-4 py-2 text-white hover:bg-teal-900">Save user</button>
        <a href="{{ route('users.index') }}" class="px-4 py-2 text-stone-600 underline">Cancel</a>
    </div>
</form>
@endsection
