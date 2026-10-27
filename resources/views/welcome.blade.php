@extends('layouts.app')

@section('title', 'Amara Wellness Spa')

@php
    $heroSlides = [
        'https://static.vecteezy.com/system/resources/thumbnails/035/458/774/small_2x/ai-generated-beautiful-woman-undergoing-therapy-and-bathing-treatment-in-spa-studio-photo.jpg',
        'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1800&q=80',
        'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1800&q=80',
        'https://static.vecteezy.com/system/resources/previews/046/122/700/non_2x/elegant-spa-setting-with-lit-candles-flowers-towels-smooth-stones-calming-wellness-retreat-for-relaxation-concept-of-luxury-thai-spa-tranquility-self-care-indulgence-banner-space-for-text-photo.jpeg',
    ];

    $rituals = [
        [
            'image' => 'https://static.vecteezy.com/system/resources/thumbnails/035/480/811/small_2x/ai-generated-beautiful-woman-undergoing-therapy-and-bathing-treatment-in-spa-studio-photo.jpg',
            'name' => 'Relaxing Massage',
            'price' => '$120',
            'duration' => '60 min',
            'description' => 'A flowing full-body ritual designed to quiet the mind and soften tension.',
        ],
        [
            'image' => 'https://whiterabbitskincare.co.uk/cdn/shop/articles/featured-1774854667315.jpg?v=1774855342&width=1100',
            'name' => 'Facial Treatment',
            'price' => '$90',
            'duration' => '45 min',
            'description' => 'A gentle facial ritual that refreshes the skin and restores its natural glow.',
        ],
        [
            'image' => 'https://tse1.mm.bing.net/th/id/OIP.texrzT9rDTqh-oJzN457EQHaJ4?r=0&rs=1&pid=ImgDetMain&o=7&rm=3',
            'name' => 'Relaxing Spa',
            'price' => '$150',
            'duration' => '90 min',
            'description' => 'A complete wellness experience created to release tension and restore balance.',
        ],
    ];

    $galleryItems = [
        ['src' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Spa room'],
        ['src' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=700&q=80', 'alt' => 'Aromatherapy'],
        ['src' => 'https://www.bing.com/th/id/OIP.XGX_f0pOKbBllE1wYTcivgAAAA?w=193&h=193&c=8&rs=1&qlt=90&o=6&dpr=1.3&pid=ImgAns&rm=2', 'alt' => 'Spa environment'],
        ['src' => 'https://cdn.nhathuoclongchau.com.vn/unsafe/800x0/thuc_khuya_day_muon_co_tac_hai_gi_4_72a3e577e2.jpg', 'alt' => 'Massage therapy'],
        ['src' => 'https://th.bing.com/th/id/OIP.KcS2-cAbgRxjAq0F5r1RYAHaGe?w=226&h=197&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', 'alt' => 'Spa treatment'],
    ];

    $benefits = [
        ['01', 'Personalized rituals', 'Every treatment begins with listening.'],
        ['02', 'Expert practitioners', 'Skilled hands, intuitive and deeply caring.'],
        ['03', 'Pure botanicals', 'High-performance, earth-conscious formulas.'],
    ];

    $stats = [['12', 'Years of care'], ['15k+', 'Guests welcomed'], ['4.9', 'Average rating']];

    $arrow = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>';
    $bookUrl = auth()->check() ? route('services.index') : route('login');
@endphp

@section('content')

{{-- ============ HERO ============ --}}
<section class="relative isolate flex min-h-[calc(100vh-76px)] items-center overflow-hidden">
    <div id="hero-slider" class="absolute inset-0 -z-10">
        @foreach ($heroSlides as $i => $slide)
            <div data-slide class="absolute inset-0 bg-cover bg-center transition-opacity duration-[1400ms] {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}"
                 style="background-image: url('{{ $slide }}');"></div>
        @endforeach
    </div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#1c140f]/80 via-[#1c140f]/45 to-[#1c140f]/10"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-[#1c140f]/60 to-transparent"></div>

    <div class="mx-auto w-full max-w-7xl px-4 pb-32 pt-16 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-3 rounded-full border border-white/40 bg-white/10 px-4 py-2 text-[0.7rem] font-medium uppercase tracking-[0.28em] text-white/95 backdrop-blur-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-[#e6d3bc]"></span>
                {{ __('messages.home_welcome') }}
            </span>

            <h1 class="mt-8 font-display leading-[0.92] text-white drop-shadow-lg">
                <span class="block text-6xl sm:text-8xl lg:text-[8rem]">{{ __('messages.home_title_1') }}</span>
                <span class="mt-1 block text-6xl italic font-light text-[#f0dcc0] sm:text-8xl lg:text-[8rem]">{{ __('messages.home_title_2') }}</span>
            </h1>

            <p class="mt-8 max-w-xl text-lg leading-relaxed text-stone-100/90 sm:text-xl">
                {{ __('messages.home_subtitle') }}
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ $bookUrl }}" class="inline-flex items-center justify-center gap-3 rounded-full bg-[#f7f2ec] px-8 py-4 text-sm font-medium uppercase tracking-[0.1em] text-stone-900 shadow-lg transition hover:bg-white">
                    {{ __('messages.home_book_now') }} {!! $arrow !!}
                </a>
                <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/60 px-8 py-4 text-sm font-medium uppercase tracking-[0.1em] text-white transition hover:bg-white/10">
                    {{ __('messages.home_explore') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Barre d'infos + dots --}}
    <div class="absolute inset-x-0 bottom-0">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-5 px-4 pb-8 sm:px-6 md:flex-row md:items-end lg:px-8">
            <div class="flex flex-wrap gap-x-8 gap-y-3 text-sm text-white/90">
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-[#e6d3bc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                    28 Willow Street, New York
                </span>
                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 text-[#e6d3bc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                    {{ __('messages.footer_hours') }}
                </span>
            </div>

            <div id="hero-dots" class="flex items-center gap-2">
                @foreach ($heroSlides as $i => $slide)
                    <button type="button" data-dot="{{ $i }}" aria-label="Slide {{ $i + 1 }}"
                            class="h-1.5 rounded-full bg-white transition-all duration-500 {{ $i === 0 ? 'w-10 opacity-100' : 'w-5 opacity-40 hover:opacity-70' }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ PHILOSOPHY ============ --}}
<section class="bg-[#f4efe9] px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
    <div class="mx-auto max-w-7xl">
        <div class="grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <div class="mb-6 flex items-center gap-4 text-[0.7rem] font-medium uppercase tracking-[0.32em] text-[#8b6b52]">
                    <span class="inline-block h-px w-12 bg-[#8b6b52]"></span>
                    <span>{{ __('messages.philosophy_label') }}</span>
                </div>

                <h2 class="font-display text-5xl leading-[0.95] text-[#2d2019] sm:text-6xl lg:text-8xl">
                    {{ __('messages.philosophy_line_1') }}<br>
                    {{ __('messages.philosophy_line_2') }}<br>
                    <span class="italic font-light text-[#9a7b5c]">{{ __('messages.philosophy_line_3') }}</span>
                </h2>
            </div>

            <div class="lg:pl-8">
                <p class="font-display text-2xl italic leading-[1.7] text-[#413127] sm:text-3xl">
                    {{ __('messages.philosophy_text') }}
                </p>
                <a href="{{ route('about') }}" class="mt-8 inline-flex items-center gap-3 border-b border-[#2d2019] pb-2 text-[0.72rem] font-medium uppercase tracking-[0.28em] text-[#2d2019] transition hover:gap-4 hover:text-[#6f4a35]">
                    {{ __('messages.philosophy_story') }} {!! $arrow !!}
                </a>
            </div>
        </div>

        <div class="mt-20 grid grid-cols-3 gap-px overflow-hidden rounded-[2rem] border border-stone-200 bg-stone-200">
            @foreach ($stats as [$value, $label])
                <div class="bg-white px-4 py-8 text-center sm:py-10">
                    <p class="font-display text-4xl text-stone-800 sm:text-5xl">{{ $value }}</p>
                    <p class="mt-2 text-[0.65rem] font-medium uppercase tracking-[0.2em] text-stone-500 sm:text-xs">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ SIGNATURE RITUALS ============ --}}
<section class="bg-[#efe7df] px-4 py-24 sm:px-6 lg:px-8 lg:py-28">
    <div class="mx-auto max-w-7xl">
        <div class="mb-14 flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Signature rituals</p>
                <h2 class="mt-3 font-display text-5xl text-stone-800 sm:text-6xl">Restore your <i class="font-light text-[#9a7b5c]">rhythm</i></h2>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-400 px-6 py-3 text-sm font-medium text-stone-800 transition hover:bg-white">
                {{ __('messages.nav_services') }} {!! $arrow !!}
            </a>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($rituals as $ritual)
                <article class="group overflow-hidden rounded-[2rem] bg-[#f9f6f1] transition duration-500 hover:-translate-y-1 hover:shadow-[0_30px_70px_rgba(52,39,27,0.12)]">
                    <a href="{{ route('services.index') }}" class="relative block h-[22rem] overflow-hidden">
                        <img src="{{ $ritual['image'] }}" alt="{{ $ritual['name'] }}" class="h-full w-full object-cover transition duration-[1200ms] group-hover:scale-105">
                        <span class="absolute bottom-4 right-4 flex items-center gap-2 rounded-full bg-[#f7f1e8] px-4 py-2.5 text-xs font-medium uppercase tracking-[0.15em] text-stone-800 shadow transition group-hover:bg-white">
                            Discover {!! $arrow !!}
                        </span>
                    </a>

                    <div class="p-8">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-display text-3xl font-light leading-tight text-stone-800">{{ $ritual['name'] }}</h3>
                            <span class="pt-1 font-display text-2xl text-[#b08d6b]">{{ $ritual['price'] }}</span>
                        </div>
                        <p class="mt-4 leading-7 text-stone-600">{{ $ritual['description'] }}</p>

                        <div class="mt-7 flex items-center justify-between border-t border-stone-300/70 pt-5 text-sm font-medium uppercase tracking-[0.15em] text-stone-700">
                            <span class="flex items-center gap-2.5">
                                <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                                {{ $ritual['duration'] }}
                            </span>
                            <a href="{{ $bookUrl }}" class="inline-flex items-center gap-2 transition hover:gap-3 hover:text-[#b08d6b]">
                                Book now {!! $arrow !!}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ THE AMARA DIFFERENCE ============ --}}
<section class="grid lg:grid-cols-2">
    <div class="relative min-h-[420px] lg:min-h-[640px]">
        <img src="https://images.unsplash.com/photo-1738585608732-49294c24ece0?auto=format&fit=crop&w=1400&q=85"
             alt="Serene Amara treatment room" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute -bottom-8 right-6 flex items-center gap-4 rounded-2xl bg-[#2d2019] px-7 py-6 text-[#f7f2ec] shadow-xl lg:-right-10 lg:bottom-16 lg:z-10">
            <b class="font-display text-6xl font-light text-[#d4b896]">12</b>
            <span class="text-sm leading-snug">years of<br>restorative care</span>
        </div>
    </div>

    <div class="flex items-center bg-[#f7f2ec] px-6 py-24 lg:px-20">
        <div>
            <div class="flex items-center gap-3 text-xs font-medium uppercase tracking-[0.25em] text-[#9a7b5c]">
                <span class="h-px w-8 bg-current opacity-60"></span> The Amara difference
            </div>
            <h2 class="mt-5 max-w-lg font-display text-4xl leading-tight text-[#241c17] md:text-5xl">Care you can feel in every detail</h2>
            <p class="mt-5 max-w-lg leading-relaxed text-[#6b5d52]">From the scent in the air to the warmth of our linens, your experience is considered with intention.</p>

            <div class="mt-12 space-y-8">
                @foreach ($benefits as [$n, $title, $text])
                    <div class="flex gap-6 border-t border-[#e6dccf] pt-6">
                        <span class="font-display text-xl text-[#b08d6b]">{{ $n }}</span>
                        <div>
                            <h3 class="font-display text-2xl text-[#241c17]">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-[#6b5d52]">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ GALLERY ============ --}}
<section class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
    <div class="mb-12 flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Gallery</p>
            <h2 class="mt-3 font-display text-5xl text-stone-800 sm:text-6xl">Moments of <i class="font-light text-[#9a7b5c]">stillness</i></h2>
        </div>
        <a href="{{ route('gallery') }}" class="hidden items-center gap-2 border-b border-stone-700 py-1 text-sm font-medium tracking-wide text-stone-800 transition hover:gap-3 sm:inline-flex">
            View all {!! $arrow !!}
        </a>
    </div>

    <div id="gallery-grid" class="grid auto-rows-[15rem] gap-5 md:grid-cols-4">
        @foreach ($galleryItems as $index => $item)
            <button type="button" data-index="{{ $index }}"
                    class="gallery-trigger group relative overflow-hidden rounded-[1.75rem] bg-stone-200 {{ $index === 0 ? 'md:col-span-2 md:row-span-2' : '' }}">
                <img src="{{ $item['src'] }}" alt="{{ $item['alt'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                <span class="absolute inset-0 grid place-items-center bg-stone-900/0 transition group-hover:bg-stone-900/30">
                    <span class="grid h-12 w-12 scale-75 place-items-center rounded-full bg-white/90 text-stone-800 opacity-0 transition group-hover:scale-100 group-hover:opacity-100">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" /></svg>
                    </span>
                </span>
            </button>
        @endforeach
    </div>

    <div class="mt-10 text-center sm:hidden">
        <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 border-b border-stone-700 py-1 text-sm font-medium text-stone-800">View all {!! $arrow !!}</a>
    </div>
</section>

{{-- Lightbox --}}
<div id="gallery-lightbox" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/90 p-4" role="dialog" aria-modal="true">
    <button type="button" id="gallery-close" aria-label="Fermer" class="absolute right-5 top-5 z-10 grid h-12 w-12 place-items-center rounded-full border border-white/30 bg-white/10 text-white transition hover:bg-white/20">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
    </button>
    <button type="button" id="gallery-prev" aria-label="Précédent" class="absolute left-5 top-1/2 z-10 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full border border-white/30 bg-white/10 text-white transition hover:bg-white/20">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
    </button>

    <figure class="relative w-full max-w-5xl">
        <img id="gallery-image" src="" alt="" class="max-h-[78vh] w-full rounded-[1.5rem] object-contain shadow-2xl">
        <figcaption class="mt-4 flex items-center justify-between text-sm text-white/80">
            <span id="gallery-caption"></span>
            <span id="gallery-counter" class="tracking-[0.2em]"></span>
        </figcaption>
    </figure>

    <button type="button" id="gallery-next" aria-label="Suivant" class="absolute right-5 top-1/2 z-10 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full border border-white/30 bg-white/10 text-white transition hover:bg-white/20">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
    </button>
</div>

{{-- ============ TESTIMONIAL ============ --}}
<section class="bg-[#2d2019] px-6 py-24 text-center text-[#f7f2ec] lg:py-32">
    <div class="mx-auto flex max-w-3xl flex-col items-center">
        <div class="flex items-center gap-3 text-xs font-medium uppercase tracking-[0.25em] text-[#b08d6b]">
            <span class="h-px w-8 bg-current opacity-60"></span> Guest reflections <span class="h-px w-8 bg-current opacity-60"></span>
        </div>
        <blockquote class="mt-10 font-display text-3xl leading-snug md:text-4xl">
            “From the moment I arrived, the world felt quieter. The treatment was deeply intuitive—I left feeling lighter, calmer, and completely restored.”
        </blockquote>
        <div class="mt-10 flex items-center gap-4 text-left">
            <span class="grid h-12 w-12 place-items-center rounded-full bg-[#b08d6b] text-sm font-medium text-[#241c17]">EW</span>
            <div class="flex flex-col">
                <b class="font-medium">Emma Wilson</b>
                <small class="text-[#b9ab9d]">Amara guest since 2021</small>
            </div>
        </div>
    </div>
</section>

{{-- ============ LOCATION ============ --}}
<section id="location" class="bg-[#efe5d6]">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-24 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
        <div class="overflow-hidden rounded-[2rem] shadow-[0_24px_80px_rgba(52,39,27,0.12)]">
            <img src="https://images.unsplash.com/photo-1706795033917-dee116e7cba2?auto=format&fit=crop&w=1400&q=85"
                 alt="Spa towels and candles" class="h-[520px] w-full object-cover lg:h-[620px]">
        </div>

        <div>
            <div class="flex items-center gap-4 text-sm uppercase tracking-[0.32em] text-stone-600">
                <span class="inline-block h-px w-12 bg-stone-500"></span>
                <span>Find your way to stillness</span>
            </div>

            <h2 class="mt-6 font-display text-4xl leading-[1.05] text-stone-800 sm:text-5xl lg:text-6xl">
                In the heart of the city, <i class="font-light text-[#9a7b5c]">a world away</i>
            </h2>

            <p class="mt-6 max-w-xl text-lg leading-8 text-stone-700">
                Tucked into a quiet corner of Tribeca, Amara offers an immediate sense of escape.
            </p>

            <ul class="mt-8 space-y-5">
                <li class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-[#9a7b5c]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                    </span>
                    <div class="text-stone-700">
                        <p class="font-medium text-stone-900">28 Willow Street</p>
                        <p>New York, NY 10013</p>
                    </div>
                </li>
                <li class="flex items-start gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-[#9a7b5c]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                    </span>
                    <div class="text-stone-700">
                        <p>{{ __('messages.footer_hours') }}</p>
                        <p>{{ __('messages.footer_sunday') }}</p>
                    </div>
                </li>
            </ul>

            <a href="{{ route('contact') }}" class="mt-10 inline-flex items-center gap-3 rounded-full bg-[#2d2019] px-8 py-4 text-sm font-medium uppercase tracking-[0.12em] text-white shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-[#443126]">
                Plan your visit {!! $arrow !!}
            </a>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="bg-gradient-to-b from-[#3a2d25] to-[#241c17] px-6 py-28 text-center text-[#f7f2ec]">
    <div class="mx-auto flex max-w-3xl flex-col items-center">
        <div class="flex items-center gap-3 text-xs font-medium uppercase tracking-[0.25em] text-[#b08d6b]">
            <span class="h-px w-8 bg-current opacity-60"></span> Your time is waiting
        </div>
        <h2 class="mt-8 font-display text-5xl leading-tight md:text-6xl">
            Make space for how<br>you want to <i class="font-light text-[#d4b896]">feel.</i>
        </h2>
        <a href="{{ $bookUrl }}" class="mt-10 inline-flex items-center gap-3 rounded-full bg-[#f7f2ec] px-8 py-4 text-sm font-medium uppercase tracking-[0.1em] text-[#241c17] transition hover:bg-white">
            {{ __('messages.home_book_now') }} {!! $arrow !!}
        </a>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ---------- Hero slider ---------- */
        const slides = document.querySelectorAll('#hero-slider [data-slide]');
        const dots = document.querySelectorAll('#hero-dots [data-dot]');
        let current = 0;
        let timer = null;

        function showSlide(index) {
            slides[current].classList.replace('opacity-100', 'opacity-0');
            dots[current]?.classList.replace('w-10', 'w-5');
            dots[current]?.classList.replace('opacity-100', 'opacity-40');

            current = index;

            slides[current].classList.replace('opacity-0', 'opacity-100');
            dots[current]?.classList.replace('w-5', 'w-10');
            dots[current]?.classList.replace('opacity-40', 'opacity-100');
        }

        function startAutoplay() {
            clearInterval(timer);
            timer = setInterval(() => showSlide((current + 1) % slides.length), 5000);
        }

        if (slides.length > 1) {
            dots.forEach(dot => dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.dot));
                startAutoplay();
            }));
            startAutoplay();
        }

        /* ---------- Gallery lightbox ---------- */
        const images = @json($galleryItems);
        const lightbox = document.getElementById('gallery-lightbox');
        if (!lightbox || !images.length) return;

        const imgEl = document.getElementById('gallery-image');
        const caption = document.getElementById('gallery-caption');
        const counter = document.getElementById('gallery-counter');
        let index = 0;

        function open(i) {
            index = (i + images.length) % images.length;
            imgEl.src = images[index].src;
            imgEl.alt = images[index].alt;
            caption.textContent = images[index].alt;
            counter.textContent = String(index + 1).padStart(2, '0') + ' / ' + String(images.length).padStart(2, '0');
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function close() {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('.gallery-trigger').forEach(btn =>
            btn.addEventListener('click', () => open(Number(btn.dataset.index || 0))));

        document.getElementById('gallery-close').addEventListener('click', close);
        document.getElementById('gallery-prev').addEventListener('click', () => open(index - 1));
        document.getElementById('gallery-next').addEventListener('click', () => open(index + 1));
        lightbox.addEventListener('click', e => { if (e.target === lightbox) close(); });

        document.addEventListener('keydown', e => {
            if (lightbox.classList.contains('hidden')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') open(index - 1);
            if (e.key === 'ArrowRight') open(index + 1);
        });
    });
</script>
@endpush

@endsection