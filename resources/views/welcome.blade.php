@extends('layouts.app')

@section('title', config('app.name'))

@section('body')
    <div class="flex min-h-screen flex-col">
        <x-site-header />

        <main class="flex-1">
            {{-- Sektion 1: Under opbygning --}}
            <section id="forside" class="section-bg-construction flex min-h-[calc(100dvh-4.5rem)] items-center">
                <div class="mx-auto w-full max-w-6xl px-6 py-20 lg:py-28">
                    <div class="mx-auto max-w-3xl text-center">
                        <h1 class="metallic-heading mt-8 text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                            Velkommen til mrob.dk
                        </h1>

                        <p class="metallic-subheading mx-auto mt-6 max-w-2xl text-lg leading-8">
                            Siden er stadig under opbygning. Jeg arbejder på at samle mine projekter og undersider ét sted —
                            kom snart tilbage for at se mere.
                        </p>

                        <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                            <a href="#projekter" class="btn-metal">Se mine projekter</a>
                            <a href="#om-mig" class="btn-metal-ghost">Om mig</a>
                        </div>

                        <div class="metallic-panel mx-auto mt-14 max-w-md p-6">
                            <div class="flex items-center gap-4 text-left">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-accent/20 bg-accent-soft text-2xl">
                                    🚧
                                </span>
                                <div>
                                    <p class="metallic-text font-semibold">Kommer snart</p>
                                    <p class="metallic-muted mt-1 text-sm">Nyt indhold og flere sider er på vej.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Sektion 2: Projekter --}}
            <section id="projekter" class="section-bg-sites py-20 lg:py-28">
                <div class="mx-auto w-full max-w-6xl px-6">
                    <div class="max-w-2xl">
                        <h2 class="metallic-heading mt-6 text-3xl font-bold tracking-tight sm:text-4xl">
                            Mine projekter
                        </h2>
                        <p class="metallic-subheading mt-4 text-lg leading-8">
                            Klik på et projekt for at læse mere. Nye projekter tilføjes løbende.
                        </p>
                    </div>

                    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($projects as $project)
                            <a href="{{ route('projects.show', $project) }}" class="project-tile group">
                                <div>
                                    <div class="project-tile-image">
                                        <img
                                            src="{{ $project->tileImageUrl() }}"
                                            alt=""
                                            class="size-full object-cover transition duration-300 group-hover:scale-105"
                                            loading="lazy"
                                        >
                                    </div>

                                    <div class="mt-4 flex items-start justify-between gap-3">
                                        <h3 class="metallic-text text-lg font-semibold transition group-hover:text-accent">
                                            {{ $project->title }}
                                        </h3>
                                        <span class="metallic-badge shrink-0 !px-2 !py-0.5 !text-[10px]">{{ $project->status }}</span>
                                    </div>

                                    @if ($project->description)
                                        <p class="metallic-muted mt-2 text-sm leading-6">{{ $project->description }}</p>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <div class="metallic-panel col-span-full p-8 text-center sm:col-span-2 lg:col-span-3">
                                <p class="metallic-muted">Ingen projekter er publiceret endnu.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Sektion 3: Om mig --}}
            <section id="om-mig" class="section-bg-about py-20 lg:py-28">
                <div class="mx-auto w-full max-w-6xl px-6">
                    <div class="grid items-center gap-12 lg:grid-cols-[0.9fr_1.1fr]">
                        <div class="order-2 lg:order-1">
                            <div class="metallic-panel overflow-hidden p-2">
                                <img
                                    src="{{ $about->imageUrl() }}"
                                    alt="{{ $about->heading }}"
                                    class="w-full rounded-xl object-cover"
                                    width="480"
                                    height="480"
                                >
                            </div>
                        </div>

                        <div class="order-1 lg:order-2">

                            <h2 class="metallic-heading mt-6 text-3xl font-bold tracking-tight sm:text-4xl">
                                {{ $about->heading }}
                            </h2>

                            <div class="about-prose mt-6">
                                {!! $about->content !!}
                            </div>

                            <div class="mt-8">
                                <a href="{{ route('cv.show') }}" class="btn-metal-ghost inline-flex items-center gap-2">
                                    Læs mere — se mit CV
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="metallic-bar">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-6 py-6 text-sm metallic-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
                <p>Bygget med Laravel</p>
            </div>
        </footer>
    </div>
@endsection
