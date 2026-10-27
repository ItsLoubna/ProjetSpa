<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Amara Wellness Spa')</title>

    {{-- Polices : retire ce bloc si elles sont déjà chargées dans ton CSS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-[#f5f1ea] font-sans text-stone-900 antialiased">

    @php
        $currentLocale = session('locale', app()->getLocale());
        $isAuthPage = request()->routeIs('login', 'register');

        $links = [
            [__('messages.nav_home'), route('home'), request()->routeIs('home')],
            [__('messages.nav_gallery'), route('gallery'), request()->routeIs('gallery*')],
            [__('messages.nav_services'), route('services.index'), request()->routeIs('services.*')],
            [__('messages.nav_about'), route('about'), request()->routeIs('about')],
            [__('messages.nav_contact'), route('contact'), request()->routeIs('contact*')],
        ];

        $arrow = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>';
    @endphp

    {{-- ============ NAVBAR ============ --}}
    @unless ($isAuthPage)
        <header class="sticky top-0 z-40 border-b border-stone-200/70 bg-[#f5f1ea]/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-4 sm:px-6 lg:px-8">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full border border-[#d9c5ae] bg-white font-display text-xl text-stone-800">A</span>
                    <span class="leading-none">
                        <span class="block font-display text-2xl tracking-[0.2em] text-stone-800">AMARA</span>
                        <span class="mt-1 block text-[0.55rem] uppercase tracking-[0.35em] text-stone-500">Wellness Spa</span>
                    </span>
                </a>

                {{-- Navigation desktop --}}
                <nav class="hidden items-center gap-9 xl:flex">
                    @foreach ($links as [$label, $href, $active])
                        <a href="{{ $href }}"
                           class="relative whitespace-nowrap py-1 text-sm font-medium transition
                                  {{ $active ? 'text-stone-950' : 'text-stone-600 hover:text-stone-950' }}">
                            {{ $label }}
                            <span class="absolute -bottom-0.5 left-0 h-px w-full origin-left bg-[#9a7b5c] transition-transform duration-300 {{ $active ? 'scale-x-100' : 'scale-x-0' }}"></span>
                        </a>
                    @endforeach
                </nav>

                {{-- Actions --}}
                <div class="flex shrink-0 items-center gap-3">

                    {{-- Langue --}}
                    {{-- <div class="hidden items-center gap-1 rounded-full border border-[#d9c5ae] bg-white/90 p-1 shadow-sm sm:flex">
                        @foreach (['fr', 'en'] as $lang)
                            <a href="{{ route('language.switch', $lang) }}"
                               class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-wider transition
                                      {{ $currentLocale === $lang ? 'bg-[#2d2019] text-white' : 'text-[#4b3529] hover:bg-[#f5efe8]' }}">
                                {{ $lang }}
                            </a>
                        @endforeach
                    </div> --}}

                    {{-- Connexion / Déconnexion --}}
                    <div class="hidden sm:block">
                      @auth
                        <div class="flex items-center gap-2">

                            {{-- Profile: admin seulement --}}
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-[#d9c5ae] bg-white px-5 py-2.5 text-xs font-medium uppercase tracking-[0.1em] text-stone-900 transition hover:bg-[#efe5d6]">

                                    Profile
                                </a>
                            @endif

                            {{-- Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-stone-800 bg-transparent px-5 py-2.5 text-xs font-medium uppercase tracking-[0.1em] text-stone-900 transition hover:bg-stone-900 hover:text-white">

                                    {{ __('messages.nav_logout') }} {!! $arrow !!}
                                </button>
                            </form>

                        </div>
                    @else
                        <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-full bg-[#2d2019] px-5 py-2.5 text-xs font-medium uppercase tracking-[0.1em] text-[#f5efe8] shadow-sm transition hover:bg-[#47352d]">

                            {{ __('messages.nav_reservation') }} {!! $arrow !!}
                        </a>
                    @endauth
                    </div>

                    {{-- Burger --}}
                    <button id="menu-btn" type="button" aria-label="Menu" aria-expanded="false" aria-controls="mobile-menu"
                            class="grid h-11 w-11 place-items-center rounded-full border border-[#d9c5ae] bg-white xl:hidden">
                        <svg id="icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                        <svg id="icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
                    </button>
                </div>
            </div>

            {{-- Menu mobile --}}
            <div id="mobile-menu" class="hidden border-t border-stone-200/70 bg-[#f5f1ea] xl:hidden">
                <nav class="mx-auto flex max-w-7xl flex-col px-4 py-4 sm:px-6">
                    @foreach ($links as [$label, $href, $active])
                        <a href="{{ $href }}"
                           class="flex items-center justify-between border-b border-stone-200/70 py-4 font-display text-2xl
                                  {{ $active ? 'text-[#9a7b5c]' : 'text-stone-800' }}">
                            {{ $label }}
                            @if ($active) <span class="h-1.5 w-1.5 rounded-full bg-[#9a7b5c]"></span> @endif
                        </a>
                    @endforeach

                    <div class="flex items-center justify-between gap-4 pt-5 sm:hidden">
                        <div class="flex items-center gap-1 rounded-full border border-[#d9c5ae] bg-white p-1">
                            @foreach (['fr', 'en'] as $lang)
                                <a href="{{ route('language.switch', $lang) }}"
                                   class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-wider
                                          {{ $currentLocale === $lang ? 'bg-[#2d2019] text-white' : 'text-[#4b3529]' }}">
                                    {{ $lang }}
                                </a>
                            @endforeach
                        </div>

                        @auth
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-stone-800 px-5 py-2.5 text-xs font-medium uppercase tracking-[0.1em]">
                                    {{ __('messages.nav_logout') }} {!! $arrow !!}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-full bg-[#2d2019] px-5 py-2.5 text-xs font-medium uppercase tracking-[0.1em] text-[#f5efe8]">
                                {{ __('messages.nav_reservation') }} {!! $arrow !!}
                            </a>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>
    @endunless

    {{-- ============ CONTENU ============ --}}
    <main>
        @yield('content')
    </main>

    {{-- ============ FOOTER ============ --}}
    @unless ($isAuthPage)
        <footer class="relative overflow-hidden bg-[#2d2019] text-[#f5efe8]">
            <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-[#b08d6b]/15 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-16 sm:px-6 lg:px-8">

                {{-- Message de succès (ex : inscription newsletter) --}}
                @if (session('success'))
                    <div class="mb-10 flex items-center gap-3 rounded-2xl border border-[#b7d7c0] bg-[#edf6ef] px-5 py-4 text-sm text-[#234b39] shadow-sm">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-[1.3fr_0.7fr_0.9fr_1.1fr]">

                    {{-- Brand --}}
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-full border border-[#d5c1a9]/40 font-display text-xl text-white">A</span>
                            <span class="leading-none">
                                <span class="block font-display text-3xl tracking-[0.2em] text-white">AMARA</span>
                                <span class="mt-1 block text-[0.55rem] uppercase tracking-[0.42em] text-[#d5c1a9]">Wellness Spa</span>
                            </span>
                        </a>
                        <p class="mt-6 max-w-xs leading-7 text-[#e8d7c3]">{{ __('messages.footer_intro') }}</p>
                    </div>

                    {{-- Explore --}}
                    <div>
                        <h3 class="text-xs font-medium uppercase tracking-[0.3em] text-[#b08d6b]">{{ __('messages.footer_explore') }}</h3>
                        <ul class="mt-6 space-y-3 text-[#d8cab8]">
                            <li><a href="{{ route('home') }}" class="transition hover:text-white">{{ __('messages.nav_home') }}</a></li>
                            <li><a href="{{ route('about') }}" class="transition hover:text-white">{{ __('messages.nav_about') }}</a></li>
                            <li><a href="{{ route('services.index') }}" class="transition hover:text-white">{{ __('messages.nav_services') }}</a></li>
                            <li><a href="{{ route('gallery') }}" class="transition hover:text-white">{{ __('messages.nav_gallery') }}</a></li>
                            <li><a href="{{ route('contact') }}" class="transition hover:text-white">{{ __('messages.nav_contact') }}</a></li>
                        </ul>
                    </div>

                    {{-- Visit --}}
                    <div>
                        <h3 class="text-xs font-medium uppercase tracking-[0.3em] text-[#b08d6b]">{{ __('messages.footer_visit') }}</h3>
                        <div class="mt-6 space-y-4 text-[#d8cab8]">
                            <p>28 Willow Street<br>New York, NY 10013</p>
                            <p>{{ __('messages.footer_hours') }}<br>{{ __('messages.footer_sunday') }}</p>
                        </div>
                    </div>

                    {{-- Newsletter --}}
                    <div>
                        <h3 class="text-xs font-medium uppercase tracking-[0.3em] text-[#b08d6b]">{{ __('messages.footer_stay_close') }}</h3>

                        <form action="{{ route('subscribe') }}" method="POST" class="mt-6">
                            @csrf
                            <div class="flex items-center gap-2 rounded-full border border-white/20 bg-white/5 p-1.5 pl-5 transition focus-within:border-[#d4b896]">
                                <input type="email" name="email" required
                                       placeholder="{{ __('messages.footer_email_placeholder') }}"
                                       class="w-full bg-transparent text-sm text-[#f5efe8] outline-none placeholder:text-[#a8917a]">
                                <button type="submit" aria-label="{{ __('messages.footer_subscribe') }}"
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#f7f2ec] text-[#241c17] transition hover:bg-white">
                                    {!! $arrow !!}
                                </button>
                            </div>
                            @error('email')
                                <p class="mt-2 text-xs text-red-300">{{ $message }}</p>
                            @enderror
                        </form>

                        <p class="mt-5 text-sm leading-6 text-[#d8cab8]">{{ __('messages.footer_note') }}</p>
                    </div>
                </div>

                {{-- Bas de page --}}
                <div class="mt-14 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#a8917a] sm:flex-row">
                    <span>© {{ date('Y') }} Amara Wellness Spa</span>
                    <span class="uppercase tracking-[0.25em]">Relax · Renew · Reconnect</span>
                </div>
            </div>
        </footer>
    @endunless

    <script>
        (function () {
            const btn = document.getElementById('menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (!btn || !menu) return;

            btn.addEventListener('click', function () {
                const open = menu.classList.toggle('hidden') === false;
                btn.setAttribute('aria-expanded', open);
                document.getElementById('icon-open').classList.toggle('hidden', open);
                document.getElementById('icon-close').classList.toggle('hidden', !open);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>