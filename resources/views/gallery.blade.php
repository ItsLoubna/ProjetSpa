@extends('layouts.app')

@section('title', 'Gallery | Amara Wellness Spa')

@section('content')
    {{-- <div class="min-h-screen bg-[#f5f1ea] text-stone-900">
        <header class="sticky top-0 z-50 border-b border-stone-200/80 bg-[#f7f4ef]/90 backdrop-blur-md">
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

                <nav class="hidden items-center gap-10 text-sm font-medium text-stone-700 lg:flex">
                  <a href="{{ route('home') }}" class="hover:text-stone-950">{{ __('messages.nav_home') }}</a>
                    <a href="{{ route('gallery') }}" class="hover:text-stone-950">{{ __('messages.nav_gallery') }}</a>
                    <a href="{{ route('services.index') }}" class="hover:text-stone-950">{{ __('messages.nav_services') }}</a>
                    {{-- <a href="{{ route('home') }}#location" class="hover:text-stone-950">{{ __('messages.nav_location') }}</a> --}}
                     {{-- <a href="{{ route('about') }}" class="hover:text-stone-950">{{ __('messages.nav_about') }}</a>
                    <a href="{{ route('contact') }}" class="hover:text-stone-950">{{ __('messages.nav_contact') }}</a>

                
                </nav>

                @auth
                    <div class="flex items-center gap-3">
                        <a href="{{ route('client.dashboard') }}" class="inline-flex items-center justify-center rounded-md border border-stone-800 bg-white/80 px-4 py-2.5 text-xs font-medium uppercase tracking-[0.12em] text-stone-800 shadow-sm transition hover:bg-white">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-md border border-stone-800 bg-stone-900 px-5 py-3 text-sm font-medium uppercase tracking-[0.08em] text-white shadow-sm transition hover:bg-stone-700">
                                Déconnexion <span class="ml-2 text-lg">→</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md border border-stone-800 bg-stone-900 px-5 py-3 text-sm font-medium uppercase tracking-[0.08em] text-white shadow-sm transition hover:bg-stone-700">
                        Reservation <span class="ml-2 text-lg">→</span>
                    </a>
                @endauth
            </div> --}}
        </header>

        <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <section class="pb-12 text-center">
                <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Gallery</p>
                <h1 class="mt-4 font-display text-5xl text-stone-800 sm:text-7xl">A sanctuary in every moment</h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-stone-600">
                    Discover the soft textures, calm atmosphere, and ritual-inspired spaces that define the Amara experience.
                </p>
            </section>

            @php
                $galleryItems = [
                    ['src' => 'https://www.edinburghnews.scotsman.com/jpim-static/image/2025/12/11/11/33/Dont-wait-for-summer-book-a-cheeky-spa-weekend-now-locations-across-the-UK-from-79.jpeg?trim=0,0,0,0&crop=&width=1200&auto=webp&quality=75', 'alt' => 'Spa room'],
                    ['src' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=900&q=80', 'alt' => 'Spa treatment'],
                    
                    ['src' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1200&q=80', 'alt' => 'Massage therapy'],
                    ['src' => 'https://cdn.soloist.ai/2e2e9559-03c4-406d-8125-24f5b151c38c/ef4049c7-f6f9-4c1c-8e64-d4601bb92d3c_2048x2048.webp', 'alt' => 'Relaxation details'],

                    ['src' => 'https://tse2.mm.bing.net/th/id/OIP.71YggcNcpCrh9XwzbIg3sgHaE8?r=0&w=1536&h=1024&rs=1&pid=ImgDetMain&o=7&rm=3', 'alt' => 'Aroma wellness'],
                  
                    ['src' => 'https://static.vecteezy.com/system/resources/thumbnails/035/458/774/small_2x/ai-generated-beautiful-woman-undergoing-therapy-and-bathing-treatment-in-spa-studio-photo.jpg', 'alt' => 'Woman enjoying spa treatment'],
                    ['src' => 'https://i.pinimg.com/736x/7b/67/ba/7b67ba59ba5771b12889cc270d931495.jpg', 'alt' => 'Luxury spa environment'],

                    ];
            @endphp

            <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($galleryItems as $index => $item)
                    <button
                        type="button"
                        class="gallery-trigger group overflow-hidden rounded-[2rem] bg-stone-200 text-left {{ $index === 0 ? 'md:col-span-2 xl:col-span-2' : '' }}"
                        data-index="{{ $index }}"
                    >
                        <img
                            src="{{ $item['src'] }}"
                            alt="{{ $item['alt'] }}"
                            class="{{ $index === 0 ? 'h-[420px] w-full' : 'h-[320px] w-full' }} object-cover transition duration-500 group-hover:scale-105"
                        />
                    </button>
                @endforeach
            </section>

            <div id="gallery-lightbox" class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/85 p-4">
                <button type="button" id="gallery-close" class="absolute right-5 top-5 z-10 flex h-12 w-12 items-center justify-center rounded-full border border-white/30 bg-white/10 text-2xl text-white transition hover:bg-white/15">
                    ×
                </button>

                <button type="button" id="gallery-prev" class="absolute left-5 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-white/10 text-3xl text-white transition hover:bg-white/15">
                    ‹
                </button>

                <div class="relative w-full max-w-5xl">
                    <img id="gallery-image" src="" alt="" class="max-h-[80vh] w-full rounded-[1.5rem] object-contain shadow-2xl" />
                </div>

                <button type="button" id="gallery-next" class="absolute right-5 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-white/10 text-3xl text-white transition hover:bg-white/15">
                    ›
                </button>
            </div>
        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const galleryItems = @json($galleryItems ?? []);
            const lightbox = document.getElementById('gallery-lightbox');
            const lightboxImage = document.getElementById('gallery-image');
            const closeBtn = document.getElementById('gallery-close');
            const prevBtn = document.getElementById('gallery-prev');
            const nextBtn = document.getElementById('gallery-next');
            const triggers = document.querySelectorAll('.gallery-trigger');

            let currentGalleryIndex = 0;

            function openGallery(index) {
                currentGalleryIndex = index;
                const item = galleryItems[currentGalleryIndex];

                if (!item) return;

                lightboxImage.src = item.src;
                lightboxImage.alt = item.alt;
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
            }

            function closeGallery() {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
            }

            function moveGallery(step) {
                currentGalleryIndex = (currentGalleryIndex + step + galleryItems.length) % galleryItems.length;
                openGallery(currentGalleryIndex);
            }

            triggers.forEach((trigger) => {
                trigger.addEventListener('click', function () {
                    currentGalleryIndex = Number(trigger.dataset.index || 0);
                    openGallery(currentGalleryIndex);
                });
            });

            closeBtn.addEventListener('click', closeGallery);
            prevBtn.addEventListener('click', () => moveGallery(-1));
            nextBtn.addEventListener('click', () => moveGallery(1));

            lightbox.addEventListener('click', function (event) {
                if (event.target === lightbox) {
                    closeGallery();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (lightbox.classList.contains('hidden')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeGallery();
                }

                if (event.key === 'ArrowLeft') {
                    moveGallery(-1);
                }

                if (event.key === 'ArrowRight') {
                    moveGallery(1);
                }
            });
        });
    </script>
@endsection
