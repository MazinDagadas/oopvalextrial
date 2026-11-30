@props(['href', 'icon', 'active' => false])
<a href="{{ $href }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ $active ? 'bg-white/20 font-medium text-white' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
    <span>{{ $slot }}</span>
</a>
