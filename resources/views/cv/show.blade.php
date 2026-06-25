@extends('layouts.app')

@section('title', $cv->heading.' — '.config('app.name'))

@section('body')
    <div class="flex min-h-screen flex-col">
        <x-site-header active="om-mig" />

        <main class="section-bg-about flex-1 py-12 lg:py-20">
            <article class="mx-auto w-full max-w-4xl px-6">
                <span class="metallic-badge">CV</span>

                <h1 class="metallic-heading mt-6 text-4xl font-bold tracking-tight sm:text-5xl">
                    {{ $cv->heading }}
                </h1>

                @if ($cv->summary)
                    <div class="about-prose mt-8">
                        {!! $cv->summary !!}
                    </div>
                @endif

                @if (filled($cv->skills))
                    <section class="mt-12">
                        <h2 class="metallic-text text-xl font-semibold">Færdigheder</h2>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($cv->skills as $skill)
                                <li class="metallic-badge !normal-case">{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <section class="mt-12">
                    <h2 class="metallic-text text-xl font-semibold">Erhvervserfaring</h2>

                    <div class="mt-6 space-y-6">
                        @forelse ($jobs as $job)
                            <div class="cv-job-card">
                                <div>
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <h3 class="metallic-text text-lg font-semibold">{{ $job->title }}</h3>
                                            <p class="metallic-subheading mt-1 text-sm">
                                                {{ $job->company }}
                                                @if ($job->location)
                                                    <span class="metallic-muted">· {{ $job->location }}</span>
                                                @endif
                                            </p>
                                        </div>
                                        <p class="metallic-badge shrink-0 !normal-case">{{ $job->periodLabel() }}</p>
                                    </div>

                                    @if ($job->description)
                                        <div class="about-prose mt-4 text-sm">
                                            {!! $job->description !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="metallic-panel p-8 text-center">
                                <p class="metallic-muted">Ingen jobs er publiceret endnu.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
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
