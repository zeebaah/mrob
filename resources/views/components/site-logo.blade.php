@props([
    'showName' => true,
])

<a {{ $attributes->merge(['href' => url('/'), 'class' => 'group flex items-center gap-3']) }}>
    <img
        src="{{ asset('images/logo.png') }}"
        alt="{{ config('app.name') }}"
        class="size-9 shrink-0 rounded-lg object-cover "
        width="36"
        height="36"
    >

    @if ($showName)
        <span class="metallic-text text-lg font-semibold tracking-tight transition group-hover:text-accent">
            {{ config('app.name') }}
        </span>
    @endif
</a>
