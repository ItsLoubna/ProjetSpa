@extends('layouts.app')

@section('title', 'Contact | Amara Wellness Spa')

@php
    $infos = [
        ['Email', 'hello@amara-spa.com', 'mailto:hello@amara-spa.com', 'M3 6h18v12H3V6Zm0 0 9 7 9-7'],
        ['Phone', '+1 (212) 555-0148', 'tel:+12125550148', 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z'],
        ['Opening hours', '09:00 – 20:00', null, 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['Address', '28 Willow Street, New York, NY 10013', null, 'M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z'],
    ];

    $faq = [
        ['How far in advance should I book?', 'We recommend booking at least 48 hours ahead, especially on weekends. Same-day appointments depend on availability.'],
        ['Can I cancel or reschedule?', 'Yes. Please let us know at least 24 hours before your appointment so we can offer your slot to another guest.'],
        ['What should I bring?', 'Just yourself. We provide robes, towels, and everything you need for a calm, comfortable visit.'],
    ];

    $input = 'w-full rounded-2xl border bg-[#faf7f3] px-4 py-3.5 text-stone-900 outline-none transition placeholder:text-stone-400 focus:ring-2';
    $ok  = 'border-[#e3d4c2] focus:border-[#b98d61] focus:ring-[#eadccb]';
    $bad = 'border-red-300 focus:border-red-400 focus:ring-red-100';
    $label = 'mb-2 block text-[0.7rem] font-medium uppercase tracking-[0.22em] text-stone-600';
@endphp

@section('content')
<div class="bg-[#f5f1ea] text-stone-900">

    {{-- ============ HERO ============ --}}
    <section class="bg-[#efe7df]">
        <div class="mx-auto max-w-7xl px-4 py-20 text-center sm:px-6 lg:px-8 lg:py-17">
            <p class="inline-flex items-center gap-3 text-sm font-medium uppercase tracking-[0.32em] text-stone-500">
                <span class="h-px w-10 bg-stone-400"></span> Contact <span class="h-px w-10 bg-stone-400"></span>
            </p>
            <h1 class="mx-auto mt-6 max-w-4xl font-display text-5xl leading-[1.05] text-stone-800 sm:text-7xl">
                Let us create <i class="font-light text-[#9a7b5c]">your ritual</i>
            </h1>
            <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-stone-600">
                Share your needs and we will guide you toward the experience best suited to your moment.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8">

        {{-- Cards flottantes sur le hero --}}
        <div class="-mt-10 grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">

            {{-- ============ INFO CARD ============ --}}
            <aside class="relative overflow-hidden rounded-[2rem] bg-[#2d2019] p-8 text-[#f5efe8] shadow-[0_24px_80px_rgba(23,17,13,0.18)] sm:p-10">
                <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#b08d6b]/20 blur-3xl"></div>

                <div class="relative">
                    <div class="flex items-center gap-4">
                        <span class="grid h-12 w-12 place-items-center rounded-full border border-[#d5c1a9]/40 font-display text-xl text-white">A</span>
                        <div class="leading-none">
                            <p class="font-display text-2xl tracking-[0.2em] text-white">AMARA</p>
                            <p class="mt-1 text-[0.55rem] uppercase tracking-[0.4em] text-[#d5c1a9]">Wellness Spa</p>
                        </div>
                    </div>

                    <p class="mt-8 text-lg leading-8 text-[#e8d7c3]">
                        We would love to welcome you into a slower, more restorative rhythm.
                    </p>

                    <ul class="mt-10 space-y-6">
                        @foreach ($infos as [$title, $value, $href, $icon])
                            <li class="flex items-start gap-4">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/10 text-[#d4b896]">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}" /></svg>
                                </span>
                                <div>
                                    <p class="text-[0.65rem] font-medium uppercase tracking-[0.28em] text-[#d5c1a9]">{{ $title }}</p>
                                    @if ($href)
                                        <a href="{{ $href }}" class="mt-1 block text-base text-white transition hover:text-[#d4b896]">{{ $value }}</a>
                                    @else
                                        <p class="mt-1 text-base text-white">{{ $value }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-10 overflow-hidden rounded-2xl">
                        <img src="https://images.unsplash.com/photo-1719760518176-e124a5bcd025?auto=format&fit=crop&w=900&q=80"
                             alt="Amara lounge" class="h-53  w-full object-cover opacity-90">
                    </div>
                </div>
            </aside>

            {{-- ============ FORM ============ --}}
            <div class="rounded-[2rem] border border-[#e6d7c5] bg-white p-8 shadow-[0_24px_80px_rgba(44,31,25,0.08)] sm:p-10">
                <p class="text-xs font-medium uppercase tracking-[0.3em] text-[#9a7b5c]">Write to us</p>
                <h2 class="mt-3 font-display text-4xl text-stone-800">Send a message</h2>
                <p class="mt-2 text-stone-500">We usually reply within 24 hours.</p>

                @if (session('success'))
                    <div class="mt-6 flex items-center gap-3 rounded-2xl border border-[#b7d7c0] bg-[#edf6ef] px-5 py-4 text-sm text-[#234b39]">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-6 flex items-center gap-3 rounded-2xl border border-[#e7c0b7] bg-[#fdf1ef] px-5 py-4 text-sm text-[#7a413d]">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="mt-8">
                    @csrf
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="contact-name" class="{{ $label }}">Nom</label>
                            <input id="contact-name" type="text" name="name" required value="{{ old('name') }}" placeholder="Votre nom"
                                   class="{{ $input }} {{ $errors->has('name') ? $bad : $ok }}">
                            @error('name') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="{{ $label }}">Email</label>
                            <input id="contact-email" type="email" name="email" required value="{{ old('email') }}" placeholder="vous@email.com"
                                   class="{{ $input }} {{ $errors->has('email') ? $bad : $ok }}">
                            @error('email') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="contact-phone" class="{{ $label }}">Téléphone <span class="normal-case tracking-normal text-stone-400">(optionnel)</span></label>
                            <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+212 ..."
                                   class="{{ $input }} {{ $errors->has('phone') ? $bad : $ok }}">
                            @error('phone') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="contact-message" class="{{ $label }}">Message</label>
                            <textarea id="contact-message" name="message" rows="6" required placeholder="Parlez-nous de vos besoins..."
                                      class="{{ $input }} {{ $errors->has('message') ? $bad : $ok }}">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col-reverse items-stretch justify-between gap-4 sm:flex-row sm:items-center">
                        <p class="text-xs text-stone-500">Vos informations restent confidentielles.</p>
                        <button type="submit" class="inline-flex items-center justify-center gap-3 rounded-full bg-[#2d2019] px-8 py-4 text-sm font-medium uppercase tracking-[0.12em] text-[#f5efe8] shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-[#47352d]">
                            Envoyer
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ============ FAQ ============ --}}
        <div class="mx-auto mt-24 max-w-3xl">
            <div class="text-center">
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Good to know</p>
                <h2 class="mt-3 font-display text-4xl text-stone-800 sm:text-5xl">Frequently asked</h2>
            </div>

            <div class="mt-10 divide-y divide-stone-200 overflow-hidden rounded-[2rem] border border-stone-200 bg-white">
                @foreach ($faq as [$question, $answer])
                    <details class="group px-6 py-5 sm:px-8">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-2xl text-stone-800">
                            {{ $question }}
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#f2e8dd] text-[#9a7b5c] transition group-open:rotate-45">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                            </span>
                        </summary>
                        <p class="mt-3 max-w-2xl leading-7 text-stone-600">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection