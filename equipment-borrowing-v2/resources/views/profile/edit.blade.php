@extends('borrowing.layout')
@section('title', 'My profile')
@section('content')
@php
    $stats = [
        ['Total requests', $counts->sum(), 'from-[#0162e8] to-[#8ab4f8]'],
        ['Currently borrowed', $counts['issued'] ?? 0, 'from-[#019667] to-[#4ddbaa]'],
        ['Overdue', $counts['overdue'] ?? 0, 'from-[#f93a5a] to-[#f7778c]'],
        ['Returned', $counts['returned'] ?? 0, 'from-[#f76b1c] to-[#f5a860]'],
    ];
@endphp

<h1 class="text-2xl font-semibold">My profile</h1>
<p class="mb-5 text-sm text-slate-500">Manage your account details, password and security.</p>

{{-- Header card --}}
<div class="mb-6 overflow-hidden rounded-lg bg-white shadow-card">
    <div class="h-24 bg-gradient-to-r from-[#0162e8] to-[#8ab4f8] sm:h-32"></div>
    <div class="px-5 pb-6 sm:px-8">
        <div class="-mt-12 flex flex-col items-center gap-4 text-center sm:-mt-14 sm:flex-row sm:items-end sm:text-left">
            <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full border-4 border-white bg-primary text-4xl font-bold text-white sm:h-28 sm:w-28">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1 sm:pb-2">
                <h2 class="truncate text-xl font-bold sm:text-2xl">{{ $user->name }}</h2>
                <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
                <div class="mt-2 flex flex-wrap justify-center gap-2 sm:justify-start">
                    <span class="rounded-full bg-primary/10 px-3 py-0.5 text-xs font-medium text-primary">{{ $user->roleOrDefault()->label() }}</span>
                    @if ($user->borrower_type)
                        <span class="rounded-full bg-canvas px-3 py-0.5 text-xs font-medium text-ink">{{ $user->borrower_type->label() }}</span>
                    @endif
                    <span class="rounded-full px-3 py-0.5 text-xs font-medium {{ $user->isActive() ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $user->isActive() ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Borrowing stats --}}
<div class="mb-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
    @foreach ($stats as [$label, $value, $gradient])
        <div class="rounded-lg bg-gradient-to-r {{ $gradient }} p-4 text-white shadow-card sm:p-5">
            <div class="text-xs font-bold uppercase tracking-wide">{{ $label }}</div>
            <div class="mt-1 text-2xl font-bold sm:text-3xl">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- Account details --}}
    <div class="h-fit rounded-lg bg-white p-5 shadow-card sm:p-6 lg:col-span-1">
        <h3 class="mb-4 text-lg font-semibold">Account details</h3>
        <dl class="divide-y divide-slate-100 text-sm">
            <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Full name</dt><dd class="font-medium text-ink">{{ $user->name }}</dd></div>
            <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Email</dt><dd class="break-all font-medium text-ink">{{ $user->email }}</dd></div>
            <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Phone</dt><dd class="font-medium text-ink">{{ $user->phone ?: 'Not set' }}</dd></div>
            <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Role</dt><dd class="font-medium text-ink">{{ $user->roleOrDefault()->label() }}</dd></div>
            @if ($user->borrower_type)
                <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Borrower type</dt><dd class="font-medium text-ink">{{ $user->borrower_type->label() }}</dd></div>
            @endif
            <div class="flex flex-wrap justify-between gap-x-4 py-2.5"><dt class="text-slate-500">Member since</dt><dd class="font-medium text-ink">{{ $user->created_at?->format('M j, Y') ?? '—' }}</dd></div>
        </dl>
    </div>

    {{-- Forms --}}
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-lg bg-white p-5 shadow-card sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="rounded-lg bg-white p-5 shadow-card sm:p-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="rounded-lg border border-red-200 bg-white p-5 shadow-card sm:p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
