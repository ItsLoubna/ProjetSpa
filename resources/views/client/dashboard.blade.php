{{-- @extends('layouts.app')

@section('title', 'Client Dashboard | Amara Wellness Spa')

@section('content')
    <div class="min-h-screen bg-[#f5f1ea] text-stone-900">
        <header class="border-b border-stone-200/80 bg-[#f7f4ef]/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full border border-stone-300 bg-white/80 text-2xl font-light text-stone-700 shadow-sm">
                        A
                    </div>
                    <div class="leading-none">
                        <div class="font-display text-3xl tracking-[0.2em] text-stone-800">AMARA</div>
                        <div class="mt-1 text-[0.55rem] tracking-[0.42em] uppercase text-stone-500">Wellness Spa</div>
                    </div>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-stone-700 lg:flex">
                    <a href="{{ route('services.index') }}" class="hover:text-stone-950">Services</a>
                    <a href="{{ route('gallery') }}" class="hover:text-stone-950">Gallery</a>
                    <a href="{{ route('home') }}#location" class="hover:text-stone-950">Location</a>
                </nav>

                <div class="flex items-center gap-4">
                    <span class="hidden text-sm font-medium text-stone-600 sm:inline">Bonjour, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center border border-stone-800 bg-stone-900 px-4 py-2 text-xs font-medium uppercase tracking-[0.12em] text-white transition hover:bg-stone-700">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <section class="rounded-[2rem] border border-stone-200 bg-white p-8 shadow-[0_20px_60px_rgba(23,17,13,0.06)] sm:p-10">
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Client dashboard</p>
                <h1 class="mt-4 font-display text-5xl text-stone-800 sm:text-6xl">Bienvenue, {{ auth()->user()->name }}</h1>
                <p class="mt-4 max-w-2xl text-lg leading-8 text-stone-700">
                    Votre espace personnel vous permet de consulter nos soins, gérer vos réservations et profiter d’une expérience de wellness personnalisée.
                </p>
            </section>

            <section class="mt-10 grid gap-6 md:grid-cols-3">
                <article class="rounded-[2rem] border border-stone-200 bg-[#f3ede6] p-6 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.2em] text-stone-500">01</p>
                    <h2 class="mt-4 font-display text-4xl text-stone-800">Services</h2>
                    <p class="mt-4 text-base leading-7 text-stone-600">Explorez nos soins et choisissez celui qui correspond à votre besoin.</p>
                    <a href="{{ route('services.index') }}" class="mt-6 inline-flex items-center text-sm font-medium uppercase tracking-[0.12em] text-stone-800 hover:text-stone-950">
                        Voir les services <span class="ml-2">→</span>
                    </a>
                </article>

                <article class="rounded-[2rem] border border-stone-200 bg-[#f3ede6] p-6 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.2em] text-stone-500">02</p>
                    <h2 class="mt-4 font-display text-4xl text-stone-800">Réservation</h2>
                    <p class="mt-4 text-base leading-7 text-stone-600">Planifiez votre prochain moment de relaxation, selon votre calendrier.</p>
                    <a href="{{ route('services.index') }}" class="mt-6 inline-flex items-center text-sm font-medium uppercase tracking-[0.12em] text-stone-800 hover:text-stone-950">
                        Réserver <span class="ml-2">→</span>
                    </a>
                </article>

                <article class="rounded-[2rem] border border-stone-200 bg-[#f3ede6] p-6 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.2em] text-stone-500">03</p>
                    <h2 class="mt-4 font-display text-4xl text-stone-800">Profil</h2>
                    <p class="mt-4 text-base leading-7 text-stone-600">Retrouvez vos informations et gardez le contrôle sur votre expérience.</p>
                    <a href="{{ route('home') }}" class="mt-6 inline-flex items-center text-sm font-medium uppercase tracking-[0.12em] text-stone-800 hover:text-stone-950">
                        Retour à l'accueil <span class="ml-2">→</span>
                    </a>
                </article>
            </section>
        </main>
    </div>
@endsection --}}
