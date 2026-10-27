@extends('layouts.app')

@section('title', 'About Us | Amara Wellness Spa')

@php
    $img = [
        'room'     => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1200&q=80',
        'lounge'   => 'https://images.unsplash.com/photo-1719760518176-e124a5bcd025?auto=format&fit=crop&w=1200&q=80',
        'candles'  => 'https://images.unsplash.com/photo-1706795033917-dee116e7cba2?auto=format&fit=crop&w=1000&q=80',
        'towels'   => 'https://images.unsplash.com/photo-1706795033855-eee02f726868?auto=format&fit=crop&w=1000&q=80',
        'pool'     => 'https://images.unsplash.com/photo-1676302144341-10563603f99a?auto=format&fit=crop&w=1800&q=80',
        'ritual'   => 'https://images.unsplash.com/photo-1639758597299-81abeebc5f9d?auto=format&fit=crop&w=1000&q=80',
        'detail'   => 'https://images.unsplash.com/photo-1607713128667-f7608c154725?auto=format&fit=crop&w=1000&q=80',
        'treatment'=> 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1000&q=80',
    ];

    $stats = [
        ['12', 'Years of care'],
        ['06', 'Treatment rooms'],
        ['15k+', 'Guests welcomed'],
        ['4.9', 'Average rating'],
    ];

    $pillars = [
        ['01', 'Intentional care', 'Every treatment is shaped around your rhythm, comfort, and personal needs.', 'bg-[#f8f4f0]'],
        ['02', 'Expert rituals', 'Our therapists blend intuition and technique to create deeply calming experiences.', 'bg-[#f2e4d5]'],
    ];

    $why = [
        ['01', 'Rest before rush', 'We believe true wellness begins with quiet, softness, and an intentional pause from the everyday.', 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['02', 'Warm & serene', 'Natural textures, quiet spaces, and a carefully considered atmosphere help you settle deeply.', 'M20 4C12 4 6 7 5 15c4 1 8 0 11-3M4 20c2-6 6-9 12-12'],
        ['03', 'You can exhale', 'From arrival to aftercare, every detail is designed to help you feel calm, cared for, and renewed.', 'M12 21s-7-4.5-9-9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c-2 4.5-9 9-9 9Z'],
    ];

    $team = [
        ['Elena Maren', 'Founder & Wellness Director', $img['detail']],
        ['Maya Chen', 'Lead Massage Therapist', $img['ritual']],
        ['Sofia Reyes', 'Senior Esthetician', $img['treatment']],
    ];

    $gallery = [$img['candles'], $img['towels'], $img['lounge'], $img['room']];

    $arrow = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>';
@endphp

@section('content')
<div class="bg-[#f5f1ea] text-stone-900">

    {{-- ============ HERO ============ --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 pt-16 sm:px-6 lg:px-8 lg:pb-28 lg:pt-24">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div>
                <p class="flex items-center gap-3 text-sm font-medium uppercase tracking-[0.32em] text-stone-500">
                    <span class="h-px w-10 bg-stone-400"></span> About us
                </p>
                <h1 class="mt-6 font-display text-5xl leading-[1.05] text-stone-800 sm:text-6xl lg:text-7xl">
                    A slower kind<br>of <i class="font-light text-[#9a7b5c]">luxury</i>
                </h1>
                <p class="mt-8 max-w-xl text-xl leading-9 text-stone-700">
                    At Amara, wellness is not rushed. It is a slower rhythm of care—one built around feeling restored, centered, and deeply looked after.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#2d2019] px-7 py-3.5 text-sm font-medium tracking-wide text-[#f7f2ec] transition hover:bg-[#443126]">
                        Discover our services {!! $arrow !!}
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-400 px-7 py-3.5 text-sm font-medium tracking-wide text-stone-800 transition hover:bg-white">
                        Get in touch
                    </a>
                </div>
            </div>

            {{-- Collage --}}
            <div class="relative mx-auto w-full max-w-xl pb-12 pl-0 sm:pl-10">
                <div class="overflow-hidden rounded-[2rem] shadow-[0_24px_80px_rgba(52,39,27,0.12)]">
                    <img src="{{ $img['room'] }}" alt="Spa treatment room" class="h-[560px] w-full object-cover">
                </div>
                <div class="absolute -bottom-0 left-0 hidden w-48 overflow-hidden rounded-[1.5rem] border-4 border-[#f5f1ea] shadow-xl sm:block">
                    <img src="{{ $img['candles'] }}" alt="Ritual candles" class="h-56 w-full object-cover">
                </div>
                <div class="absolute -right-2 top-10 rounded-2xl bg-[#2d2019] px-6 py-5 text-[#f5efe8] shadow-xl sm:-right-6">
                    <p class="font-display text-4xl text-[#d4b896]">Since</p>
                    <p class="font-display text-4xl">2013</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STATS ============ --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-[2rem] border border-stone-200 bg-stone-200 lg:grid-cols-4">
            @foreach ($stats as [$value, $label])
                <div class="bg-white px-6 py-10 text-center">
                    <p class="font-display text-5xl text-stone-800">{{ $value }}</p>
                    <p class="mt-2 text-xs font-medium uppercase tracking-[0.2em] text-stone-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ STORY ============ --}}
    <section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
        <div class="grid items-center gap-14 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="grid grid-cols-2 gap-5">
                <img src="{{ $img['lounge'] }}" alt="Amara lounge" class="h-[440px] w-full rounded-[2rem] object-cover shadow-[0_24px_80px_rgba(52,39,27,0.08)]">
                <img src="{{ $img['towels'] }}" alt="Prepared treatment linens" class="mt-14 h-[440px] w-full rounded-[2rem] object-cover shadow-[0_24px_80px_rgba(52,39,27,0.08)]">
            </div>

            <div>
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Our story</p>
                <h2 class="mt-4 font-display text-4xl text-stone-800 sm:text-5xl">Care, shaped around you</h2>

                <p class="mt-8 text-lg leading-8 text-stone-700">
                    Founded to create a more intentional spa experience, Amara brings together restorative therapies, calming rituals, and thoughtful design to help guests reconnect with themselves.
                </p>
                <p class="mt-6 text-lg leading-8 text-stone-700">
                    Every touchpoint is designed with ease in mind: warm lighting, soft textures, quiet spaces, and treatments that encourage stillness rather than speed.
                </p>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    @foreach ($pillars as [$n, $title, $text, $bg])
                        <div class="rounded-[1.6rem] border border-stone-200 {{ $bg }} p-6">
                            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">{{ $n }}</p>
                            <h3 class="mt-4 font-display text-3xl text-stone-800">{{ $title }}</h3>
                            <p class="mt-3 text-base leading-7 text-stone-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ QUOTE BANNER ============ --}}
    <section class="relative flex min-h-[460px] items-center bg-cover bg-center"
             style="background-image: linear-gradient(rgba(36,28,23,.62), rgba(36,28,23,.62)), url('{{ $img['pool'] }}');">
        <div class="mx-auto max-w-3xl px-6 py-24 text-center text-[#f7f2ec]">
            <p class="text-xs font-medium uppercase tracking-[0.3em] text-[#d5c1a9]">Our belief</p>
            <blockquote class="mt-6 font-display text-3xl leading-snug sm:text-5xl">
                “Real wellbeing begins when we are given the space to <i class="font-light text-[#e6d3bc]">slow down.</i>”
            </blockquote>
        </div>
    </section>

    {{-- ============ WHY AMARA ============ --}}
    <section class="bg-[#efe5d6]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="mb-12">
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Why Amara</p>
                <h2 class="mt-3 font-display text-5xl text-stone-800 sm:text-6xl">A sanctuary for rest</h2>
            </div>

            <div class="grid gap-8 lg:grid-cols-3">
                @foreach ($why as [$n, $title, $text, $icon])
                    <article class="rounded-[1.75rem] bg-[#f8f4f0] p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="flex items-center justify-between">
                            <p class="text-sm uppercase tracking-[0.24em] text-stone-500">{{ $n }}</p>
                            <span class="grid h-12 w-12 place-items-center rounded-full bg-[#f2e4d5] text-[#9a7b5c]">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}" /></svg>
                            </span>
                        </div>
                        <h3 class="mt-6 font-display text-4xl text-stone-800">{{ $title }}</h3>
                        <p class="mt-5 text-base leading-7 text-stone-600">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ TEAM ============ --}}
    {{-- <section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
        <div class="mb-14 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Our practitioners</p>
                <h2 class="mt-3 font-display text-5xl text-stone-800 sm:text-6xl">Hands that heal</h2>
            </div>
            <p class="max-w-md text-stone-600">
                A small team with years of training, a shared devotion to the craft, and a deeply human approach.
            </p>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($team as [$name, $role, $photo])
                <article class="group">
                    <div class="overflow-hidden rounded-[2rem]">
                        <img src="{{ $photo }}" alt="{{ $name }}" class="h-[440px] w-full object-cover transition duration-700 group-hover:scale-105">
                    </div>
                    <h3 class="mt-6 font-display text-3xl text-stone-800">{{ $name }}</h3>
                    <p class="mt-1 text-xs font-medium uppercase tracking-[0.2em] text-[#9a7b5c]">{{ $role }}</p>
                </article>
            @endforeach
        </div>
    </section> --}}

    {{-- ============ GALLERY STRIP ============ --}}
    <section class="px-4 pb-24 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($gallery as $i => $photo)
                <div class="overflow-hidden rounded-[1.5rem] {{ $i % 2 ? 'md:mt-10' : '' }}">
                    <img src="{{ $photo }}" alt="Amara atmosphere" class="h-72 w-full object-cover transition duration-700 hover:scale-105">
                </div>
            @endforeach
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 border-b border-stone-700 py-1 text-sm font-medium tracking-wide text-stone-800 transition hover:gap-3">
                View the gallery {!! $arrow !!}
            </a>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="px-4 pb-24 sm:px-6 lg:px-8">
        <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[#2d2019] px-8 py-16 text-center text-[#f5efe8] sm:py-20">
            <div class="pointer-events-none absolute -left-16 -top-20 h-72 w-72 rounded-full bg-[#b08d6b]/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-2xl">
                <p class="text-xs font-medium uppercase tracking-[0.3em] text-[#d5c1a9]">Your time is waiting</p>
                <h2 class="mt-6 font-display text-4xl leading-tight text-white sm:text-6xl">
                    Make space for how you want to <i class="font-light text-[#d4b896]">feel.</i>
                </h2>
                <a href="{{ route('services.index') }}" class="mt-10 inline-flex items-center gap-2 rounded-full bg-[#f7f2ec] px-8 py-4 text-sm font-medium tracking-wide text-[#241c17] transition hover:bg-white">
                    Book your ritual {!! $arrow !!}
                </a>
            </div>
        </div>
    </section>

</div>
@endsection