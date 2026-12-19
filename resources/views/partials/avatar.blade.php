@php
    $modifier = ($modifier ?? '') ? ' ' . $modifier : '';
    $initials = \Illuminate\Support\Str::of($name ?? '')
        ->explode(' ')
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp
<span class="person-avatar{{ $modifier }}">
    <img src="{{ $url }}" alt="{{ $name }}" loading="lazy"
         onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
    <span class="avatar-fallback">{{ strtoupper($initials) }}</span>
</span>
