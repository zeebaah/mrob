@props([
    'active' => null,
])

@php
    $onHomepage = request()->routeIs('home');
    $sectionLink = fn (string $anchor): string => $onHomepage ? "#{$anchor}" : url("/#{$anchor}");
    $navClass = fn (?string $section): string => $active === $section
        ? 'nav-link-metal nav-link-metal-active'
        : 'nav-link-metal';
@endphp

<header x-data="{ open: false }" {{ $attributes->merge(['class' => 'metallic-bar sticky top-0 z-50']) }}>
    <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-4">
        <x-site-logo />

        <div class="flex items-center gap-3 md:gap-4">
            <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a href="{{ $sectionLink('forside') }}" @class([$navClass('forside')])>Forside</a>
                <a href="{{ $sectionLink('projekter') }}" @class([$navClass('projekter')])>Projekter</a>
                <a href="{{ $sectionLink('om-mig') }}" @class([$navClass('om-mig')])>Om mig</a>
            </nav>

            <button
                type="button"
                class="btn-metal-ghost !p-2 md:hidden"
                @click="open = ! open"
                :aria-expanded="open"
                aria-label="Åbn menu"
            >
                <svg x-show="! open" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <nav
        x-show="open"
        x-cloak
        x-transition.opacity
        class="border-t border-border px-6 py-4 md:hidden"
    >
        <a href="{{ $sectionLink('forside') }}" @class([$navClass('forside'), 'block py-2'])" @click="open = false">Forside</a>
        <a href="{{ $sectionLink('projekter') }}" @class([$navClass('projekter'), 'block py-2'])" @click="open = false">Projekter</a>
        <a href="{{ $sectionLink('om-mig') }}" @class([$navClass('om-mig'), 'block py-2'])" @click="open = false">Om mig</a>
    </nav>
</header>
