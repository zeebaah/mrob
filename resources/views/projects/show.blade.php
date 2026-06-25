@extends('layouts.app')

@section('title', $project->title.' — '.config('app.name'))

@section('body')
    <div class="flex min-h-screen flex-col">
        <x-site-header active="projekter" />

        <main class="section-bg-about flex-1 py-12 lg:py-20">
            <article class="mx-auto w-full max-w-4xl px-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="metallic-badge">{{ $project->status }}</span>
                </div>

                <h1 class="metallic-heading mt-6 text-4xl font-bold tracking-tight sm:text-5xl">
                    {{ $project->title }}
                </h1>

                @if ($project->description)
                    <p class="metallic-subheading mt-4 text-lg leading-8">
                        {{ $project->description }}
                    </p>
                @endif

                @if ($project->content)
                    <div class="about-prose mt-10">
                        {!! $project->content !!}
                    </div>
                @endif

                @if (count($gallery = $project->galleryUrls()) > 0)
                    <div class="mt-12">
                        <h2 class="metallic-text text-xl font-semibold">Billeder</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            @foreach ($gallery as $imageUrl)
                                <div class="metallic-panel overflow-hidden p-2">
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt=""
                                        class="w-full rounded-xl object-cover"
                                        loading="lazy"
                                    >
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($project->external_url)
                    <div class="mt-12">
                        <a
                            href="{{ $project->external_url }}"
                            class="btn-metal"
                            @if ($project->opens_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                        >
                            Besøg projekt
                        </a>
                    </div>
                @endif
            </article>
        </main>

        <footer class="metallic-bar">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-6 py-6 text-sm metallic-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
                <p>Bygget med Laravel</p>
            </div>
        </footer>
    </div>
@endsection
