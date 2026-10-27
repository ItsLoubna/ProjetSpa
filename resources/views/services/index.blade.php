@extends('layouts.app')

@section('title', 'Services | Amara Wellness Spa')

@php
    $fallbackImages = [
        'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1400&q=80',
        'https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=1400&q=80',
        'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1400&q=80',
        'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1400&q=80',
        'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=1400&q=80',
        'https://images.unsplash.com/photo-1596178060671-7a80dc8059ea?auto=format&fit=crop&w=1400&q=80',
    ];

    $perks = [
        ['Personalized rituals', 'M12 21s-7-4.5-9-9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c-2 4.5-9 9-9 9Z'],
        ['Expert therapists', 'M20 4C12 4 6 7 5 15c4 1 8 0 11-3M4 20c2-6 6-9 12-12'],
        ['Pure botanicals', 'M12 3v18M5 8c3 0 7 1 7 5M19 8c-3 0-7 1-7 5'],
    ];

    $input = 'w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-[#b08d6b] focus:ring-2 focus:ring-[#b08d6b]/20';
    $label = 'mb-2 block text-xs font-medium uppercase tracking-[0.18em] text-stone-600';
@endphp

@section('content')
<div class="bg-[#f5f1ea] text-stone-900">

    {{-- ============ HERO ============ --}}
    <section class="bg-[#efe7df]">
        <div class="mx-auto max-w-7xl px-4 py-20 text-center sm:px-6 lg:px-8 lg:py-15">
            <p class="inline-flex items-center gap-3 text-sm font-medium uppercase tracking-[0.32em] text-stone-500">
                <span class="h-px w-10 bg-stone-400"></span> Our rituals <span class="h-px w-10 bg-stone-400"></span>
            </p>
            <h1 class="mx-auto mt-6 max-w-4xl font-display text-5xl leading-[1.05] text-stone-800 sm:text-7xl">
                Tailored care for <i class="font-light text-[#9a7b5c]">every moment</i>
            </h1>
            <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-stone-600">
                Discover restorative treatments designed to relax the body, calm the mind, and renew your energy.
            </p>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                @foreach ($perks as [$text, $icon])
                    <span class="inline-flex items-center gap-2 rounded-full border border-stone-300/70 bg-white/70 px-4 py-2 text-sm text-stone-700 backdrop-blur">
                        <svg class="h-4 w-4 text-[#9a7b5c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}" /></svg>
                        {{ $text }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">

        {{-- ============ MESSAGES ============ --}}
        @if (session('success'))
            <div class="mb-8 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-8 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ============ SERVICES ============ --}}
        <div class="space-y-10">
            @forelse ($services as $service)
                @php
                    $serviceImage = $service->image ?: $fallbackImages[$loop->index % count($fallbackImages)];
                    $formOpen = old('service_id') == $service->id;
                @endphp

                <article class="group overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-[0_20px_60px_rgba(23,17,13,0.06)] transition duration-500 hover:shadow-[0_30px_80px_rgba(23,17,13,0.10)]">
                    <div class="grid lg:grid-cols-2">

                        {{-- Image (alternée gauche / droite) --}}
                        <div class="relative min-h-[320px] overflow-hidden lg:min-h-[460px] {{ $loop->even ? 'lg:order-2' : '' }}">
                            <img src="{{ $serviceImage }}" alt="{{ $service->name }}"
                                 class="absolute inset-0 h-full w-full object-cover transition duration-[1200ms] group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-stone-900/50 via-transparent to-transparent"></div>

                            <span class="absolute left-6 top-6 rounded-full border border-white/60 bg-white/15 px-4 py-1.5 text-[0.62rem] font-medium uppercase tracking-[0.28em] text-white backdrop-blur-sm">
                                Signature ritual
                            </span>

                            <div class="absolute bottom-6 left-6 flex items-center gap-3 rounded-2xl bg-[#f7f2ec]/95 px-5 py-3 shadow-lg backdrop-blur">
                                <span class="font-display text-3xl text-stone-800">{{ $service->price }} €</span>
                                <span class="h-6 w-px bg-stone-300"></span>
                                <span class="flex items-center gap-1.5 text-sm text-stone-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                                    {{ $service->duration }} min
                                </span>
                            </div>
                        </div>

                        {{-- Contenu --}}
                        <div class="flex flex-col justify-center p-8 lg:p-14">
                            <div class="flex items-center gap-4">
                                <span class="font-display text-2xl text-[#b08d6b]">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <span class="h-px flex-1 bg-stone-200"></span>
                                <span class="text-xs uppercase tracking-[0.25em] text-stone-500">Spa ritual</span>
                            </div>

                            <h2 class="mt-6 font-display text-4xl leading-tight text-stone-800 sm:text-5xl">{{ $service->name }}</h2>
                            <p class="mt-5 max-w-xl text-lg leading-8 text-stone-600">{{ $service->description }}</p>

                            <ul class="mt-8 grid gap-3 text-sm text-stone-700 sm:grid-cols-2">
                                <li class="flex items-center gap-2.5">
                                    <span class="grid h-6 w-6 place-items-center rounded-full bg-[#f2e8dd] text-[#9a7b5c]">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                                    </span>
                                    Tailored to your needs
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="grid h-6 w-6 place-items-center rounded-full bg-[#f2e8dd] text-[#9a7b5c]">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                                    </span>
                                    Natural botanical products
                                </li>
                            </ul>

                            <div class="mt-10 flex flex-wrap items-center gap-4">
                                @auth
                                    <button type="button"
                                            class="open-booking-form inline-flex items-center justify-center gap-3 rounded-full bg-[#2d2019] px-8 py-4 text-sm font-medium uppercase tracking-[0.12em] text-[#f7f2ec] shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-[#443126]"
                                            data-target="booking-form-{{ $service->id }}">
                                        Book now
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center justify-center gap-3 rounded-full bg-[#2d2019] px-8 py-4 text-sm font-medium uppercase tracking-[0.12em] text-[#f7f2ec] shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-[#443126]">
                                        Login to book
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>

                    {{-- ============ BOOKING FORM ============ --}}
                    @auth
                        <div id="booking-form-{{ $service->id }}"
                             class="{{ $formOpen ? '' : 'hidden' }} border-t border-stone-200 bg-[#f7f3ee] p-6 lg:p-12">
                            <div class="mb-8 flex flex-col gap-1">
                                <p class="text-xs font-medium uppercase tracking-[0.3em] text-[#9a7b5c]">Reservation</p>
                                <h3 class="font-display text-3xl text-stone-800">Réserver « {{ $service->name }} »</h3>
                            </div>

                            <form method="POST" action="{{ route('reservations.store') }}" class="grid gap-5 md:grid-cols-2">
                                @csrf
                                <input type="hidden" name="service_id" value="{{ $service->id }}">

                                <div>
                                    <label for="name-{{ $service->id }}" class="{{ $label }}">Nom complet</label>
                                    <input id="name-{{ $service->id }}" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="{{ $input }}">
                                </div>

                                <div>
                                    <label for="email-{{ $service->id }}" class="{{ $label }}">Email</label>
                                    <input id="email-{{ $service->id }}" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="{{ $input }}">
                                </div>

                                <div>
                                    <label for="phone-{{ $service->id }}" class="{{ $label }}">Téléphone</label>
                                    <input id="phone-{{ $service->id }}" type="tel" name="phone" value="{{ old('phone') }}" required class="{{ $input }}">
                                </div>

                                <div>
                                    <label for="date-{{ $service->id }}" class="{{ $label }}">Date</label>
                                    <input id="date-{{ $service->id }}" type="date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" required class="{{ $input }}">
                                </div>

                                <div>
                                    <label for="time-{{ $service->id }}" class="{{ $label }}">Heure</label>
                                    <input id="time-{{ $service->id }}" type="time" name="time" value="{{ old('time') }}" min="09:00" max="20:00" step="1800" required class="{{ $input }}">
                                    <p class="mt-2 text-xs uppercase tracking-[0.18em] text-stone-500">Horaires disponibles : 09:00 à 20:00</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="message-{{ $service->id }}" class="{{ $label }}">Message</label>
                                    <textarea id="message-{{ $service->id }}" name="message" rows="4" placeholder="Préférences, zones à privilégier, informations utiles..." class="{{ $input }}">{{ old('message') }}</textarea>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 md:col-span-2">
                                    <button type="button" class="close-booking-form rounded-full border border-stone-300 bg-white px-6 py-3 text-sm font-medium uppercase tracking-[0.12em] text-stone-700 transition hover:bg-stone-100">
                                        Fermer
                                    </button>
                                    <button type="submit" class="inline-flex items-center gap-3 rounded-full bg-[#2d2019] px-8 py-3.5 text-sm font-medium uppercase tracking-[0.12em] text-[#f7f2ec] shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-[#443126]">
                                        Confirmer la réservation
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endauth
                </article>
            @empty
                <div class="rounded-[2rem] border border-dashed border-stone-300 bg-white/60 px-6 py-20 text-center">
                    <p class="font-display text-3xl text-stone-700">Nos rituels arrivent bientôt</p>
                    <p class="mt-3 text-stone-500">Aucun service n'est disponible pour le moment.</p>
                </div>
            @endforelse
        </div>

        {{-- ============ CTA ============ --}}
        <section class="relative mt-24 overflow-hidden rounded-[2rem] bg-[#2d2019] px-8 py-16 text-center text-[#f5efe8] sm:py-20">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-[#b08d6b]/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-2xl">
                <p class="text-xs font-medium uppercase tracking-[0.3em] text-[#d5c1a9]">Need guidance?</p>
                <h2 class="mt-6 font-display text-4xl leading-tight text-white sm:text-5xl">
                    Not sure which ritual is <i class="font-light text-[#d4b896]">right for you?</i>
                </h2>
                <p class="mt-5 text-[#e8d7c3]">Our team will gladly help you choose the perfect treatment.</p>
                <a href="{{ route('contact') }}" class="mt-10 inline-flex items-center gap-2 rounded-full bg-[#f7f2ec] px-8 py-4 text-sm font-medium tracking-wide text-[#241c17] transition hover:bg-white">
                    Contact us
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
                </a>
            </div>
        </section>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.open-booking-form').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.getElementById(this.dataset.target);
                if (!target) return;

                target.classList.toggle('hidden');
                if (!target.classList.contains('hidden')) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });

        document.querySelectorAll('.close-booking-form').forEach(function (button) {
            button.addEventListener('click', function () {
                const form = this.closest('[id^="booking-form-"]');
                if (form) form.classList.add('hidden');
            });
        });
    });
</script>
@endsection