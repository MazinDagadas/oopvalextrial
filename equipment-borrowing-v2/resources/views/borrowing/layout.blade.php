<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Equipment Borrowing') · Valex</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}@media print { .no-print { display: none !important; } body { background: #fff; } }</style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-canvas text-slate-700 antialiased" x-data="{ sidebar: window.innerWidth >= 768 }">
@php
    $isPrint = $print ?? false;
    $me = auth()->user();
    $canCategories = Gate::allows('viewAny', App\Models\EquipmentCategory::class);
    $canReports = Gate::allows('viewReports', App\Models\BorrowTransaction::class);
    $canUsers = Gate::allows('viewAny', App\Models\User::class);
    $canAudit = Gate::allows('viewAny', App\Models\AuditLog::class);
@endphp
@unless ($isPrint)
    <div x-show="sidebar" x-cloak @click="sidebar = false" class="no-print fixed inset-0 z-20 bg-black/30 md:hidden"></div>
    <aside x-show="sidebar" x-cloak class="no-print fixed inset-y-0 left-0 z-30 flex w-64 flex-col overflow-y-auto border-r border-slate-100 bg-white">
        <div class="flex h-[60px] shrink-0 items-center border-b border-slate-100 px-5">
            {{-- To use an image logo, replace the link text with <img src="/logo.png" class="h-8"> --}}
            <a href="{{ route('borrowings.index') }}" class="text-lg font-bold text-ink">Gear Share</a>
        </div>
        <nav class="flex-1 px-3 py-5">
            <p class="mb-2 px-3 text-xs font-bold uppercase tracking-wide text-ink">Main</p>
            <x-side-link :href="route('borrowings.index')" :active="request()->routeIs('borrowings.*')" icon="M7 7h12m0 0-4-4m4 4-4 4M17 17H5m0 0 4-4m-4 4 4 4">Borrowings</x-side-link>
            <x-side-link :href="route('equipment.index')" :active="request()->routeIs('equipment.*')" icon="M21 8l-9-5-9 5v8l9 5 9-5V8zM3 8l9 5m0 0l9-5m-9 5v8">Equipment</x-side-link>

            @if ($canCategories || $canReports || $canUsers || $canAudit)
                <p class="mb-2 mt-6 px-3 text-xs font-bold uppercase tracking-wide text-ink">General</p>
                @if ($canCategories)
                    <x-side-link :href="route('categories.index')" :active="request()->routeIs('categories.*')" icon="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z">Categories</x-side-link>
                @endif
                @if ($canReports)
                    <x-side-link :href="route('reports.show', 'activity')" :active="request()->is('*reports/activity*')" icon="M4 20V10m6 10V4m6 16v-7m4 7H2">Activity report</x-side-link>
                    <x-side-link :href="route('reports.show', 'overdue')" :active="request()->is('*reports/overdue*')" icon="M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z">Overdue and damaged</x-side-link>
                @endif
                @if ($canUsers)
                    <x-side-link :href="route('users.index')" :active="request()->routeIs('users.*')" icon="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75">Users</x-side-link>
                @endif
                @if ($canAudit)
                    <x-side-link :href="route('audit.index')" :active="request()->routeIs('audit.*')" icon="M9 5h11M9 12h11M9 19h11M4 5h.01M4 12h.01M4 19h.01">Audit trail</x-side-link>
                @endif
            @endif
        </nav>
    </aside>
@endunless

<div @unless ($isPrint) :class="sidebar ? 'md:pl-64' : ''" @endunless>
    @unless ($isPrint)
        <header class="no-print sticky top-0 z-10 flex h-[60px] items-center gap-4 border-b border-slate-100 bg-white px-4">
            <button type="button" @click="sidebar = !sidebar" class="rounded p-2 text-slate-500 hover:bg-canvas" aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 6h16M4 12h10M4 18h16"/></svg>
            </button>
            <form method="GET" action="{{ route('equipment.index') }}" class="hidden w-full max-w-sm sm:block">
                <input name="q" placeholder="Search equipment..." class="w-full rounded-full border-0 bg-canvas px-4 py-2 text-sm placeholder-slate-400 focus:ring-2 focus:ring-primary">
            </form>
            <div class="ml-auto flex items-center gap-3 text-sm">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg p-1 hover:bg-canvas" title="My profile">
                    <div class="hidden text-right leading-tight sm:block">
                        <div class="font-medium text-ink">{{ $me->name }}</div>
                        <div class="text-xs text-slate-500">{{ $me->roleOrDefault()->label() }}</div>
                    </div>
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">{{ strtoupper(mb_substr($me->name, 0, 1)) }}</div>
                </a>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="text-primary underline">Log out</button>
                    </form>
                @endif
            </div>
        </header>
    @endunless

    <main class="px-5 py-6">
    <div class="mx-auto max-w-7xl">
        @if (session('success'))
            <div class="no-print mb-4 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-emerald-900">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="no-print mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-900">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="no-print mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-900">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </div>
    </main>
</div>
</body>
</html>
