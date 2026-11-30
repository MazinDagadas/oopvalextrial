@php
    // EDIT HERE: your team's details.
    $siteName = 'Gear Share';
    $members = ['Hilary Kiera G. Canas', 'Mazin S. Dagadas', 'Josef Adrian Umbay'];
    $courseSection = '2/BSCS/A';
@endphp
<footer class="no-print mt-8 bg-ink text-slate-300">
    <div class="mx-auto max-w-7xl px-5 py-10">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-2 text-white">
                    <svg class="h-8 w-8 text-sky-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8zM3 8l9 5m0 0l9-5m-9 5v8"/></svg>
                    <span class="text-xl font-bold">{{ $siteName }}</span>
                </div>
                <p class="mt-4 text-sm leading-relaxed">Need equipment for class or a project? {{ $siteName }} lets you request, track and return borrowed gear in one place, with clear limits and fair penalties for late, damaged or lost items.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide text-white">Project Members</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($members as $member)
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-sky-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></svg>
                            {{ $member }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide text-white">Portals &amp; access</h3>
                <div class="mt-4 space-y-3 text-sm">
                    <a href="{{ route('borrowings.index') }}" class="block rounded-lg bg-primary px-4 py-2.5 font-medium text-white hover:bg-primary-dark">My borrowings</a>
                    <a href="{{ route('equipment.index') }}" class="block rounded-lg bg-primary px-4 py-2.5 font-medium text-white hover:bg-primary-dark">Browse equipment</a>
                    <a href="{{ route('borrowings.create') }}" class="block rounded-lg bg-primary px-4 py-2.5 font-medium text-white hover:bg-primary-dark">Request equipment</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg bg-primary px-4 py-2.5 font-medium text-white hover:bg-primary-dark">My profile</a>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-2 border-t border-white/20 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
            <span class="font-medium uppercase tracking-wide">{{ $courseSection }}</span>
        </div>
    </div>
</footer>
