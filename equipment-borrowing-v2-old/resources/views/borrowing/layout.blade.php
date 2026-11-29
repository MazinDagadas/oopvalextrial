<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Equipment Borrowing') · Valex</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>@media print { .no-print { display: none !important; } body { background: #fff; } }</style>
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
@unless ($print ?? false)
    <header class="no-print border-b border-stone-800 bg-black">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ route('borrowings.index') }}" class="text-lg font-semibold text-black">GearShare</a>
            <nav class="text-stone-200 flex flex-wrap gap-4 text-sm">
                <a class="hover:text-teal-300" href="{{ route('borrowings.index') }}">RECORDS</a>
                <a class="hover:text-teal-300" href="{{ route('equipment.index') }}">EQUIPMENTS</a>
                @can('viewAny', App\Models\EquipmentCategory::class)
                    <a class="hover:text-teal-300" href="{{ route('categories.index') }}">CATEGORIES</a>
                @endcan
                @can('viewReports', App\Models\BorrowTransaction::class)
                    <a class="hover:text-teal-300" href="{{ route('reports.show', 'activity') }}">HISTORY</a>
                    <a class="hover:text-teal-300" href="{{ route('reports.show', 'overdue') }}">OVERDUE AND DAMAGE</a>
                @endcan
                @can('viewAny', App\Models\User::class)
                    <a class="hover:text-teal-300" href="{{ route('users.index') }}">USERS</a>
                @endcan
                @can('viewAny', App\Models\AuditLog::class)
                    <a class="hover:text-teal-300" href="{{ route('audit.index') }}">AUDIT TRAIL</a>
                @endcan
            </nav>
            <div class="ml-auto flex items-center gap-3 text-sm text-stone-300">
                <span>{{ auth()->user()->name }} ({{ auth()->user()->roleOrDefault()->label() }})</span>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="text-teal-300 underline">Log out</button>
                    </form>
                @endif
            </div>
        </div>
    </header>
@endunless

<main class="mx-auto max-w-6xl px-4 py-6">
    @if (session('success'))
        <div class="no-print mb-4 rounded border border-emerald-300 bg-emerald-50 px-4 py-2 text-emerald-900">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="no-print mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-red-900">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="no-print mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-red-900">
            <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>