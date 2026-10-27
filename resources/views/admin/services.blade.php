@extends('layouts.app')

@section('title', 'Gestion des services')

@section('content')
    <div class="min-h-screen bg-[#f5f1ea] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.32em] text-[#8b6b52]">Amara Wellness Spa</p>
                    <h1 class="mt-2 font-display text-5xl text-[#2d2019]">Gestion des services</h1>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-full border border-[#d9c5ae] bg-white px-5 py-2.5 text-sm font-medium text-[#2d2019] shadow-sm transition hover:border-[#b98d61] hover:text-[#6f4a35]">
                    Retour au dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-[#b7d7c0] bg-[#edf6ef] px-4 py-3 text-sm text-[#234b39] shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-[#e7c0b7] bg-[#fdf1ef] px-4 py-3 text-sm text-[#7a413d] shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[420px_minmax(0,1fr)]">
                <section class="rounded-[28px] border border-[#e9dccb] bg-white/80 p-6 shadow-[0_20px_50px_rgba(62,45,35,0.08)] backdrop-blur-sm">
                    <div class="mb-6">
                        <p class="text-xs font-medium uppercase tracking-[0.28em] text-[#8b6b52]">Ajouter</p>
                        <h2 class="mt-2 font-display text-4xl text-[#2d2019]">Nouveau service</h2>
                    </div>

                    <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#4b3529]">Nom</label>
                            <input type="text" name="name" required
                                class="w-full rounded-2xl border border-[#e3d4c2] bg-[#fdfaf7] px-4 py-3 text-[#2d2019] outline-none transition focus:border-[#b98d61] focus:ring-2 focus:ring-[#e7d9c8]"
                                placeholder="Nom du service">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#4b3529]">Description</label>
                            <textarea name="description" rows="4"
                                class="w-full rounded-2xl border border-[#e3d4c2] bg-[#fdfaf7] px-4 py-3 text-[#2d2019] outline-none transition focus:border-[#b98d61] focus:ring-2 focus:ring-[#e7d9c8]"
                                placeholder="Décrivez le service..."></textarea>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-[#4b3529]">Prix</label>
                                <input type="number" step="0.01" name="price" required
                                    class="w-full rounded-2xl border border-[#e3d4c2] bg-[#fdfaf7] px-4 py-3 text-[#2d2019] outline-none transition focus:border-[#b98d61] focus:ring-2 focus:ring-[#e7d9c8]"
                                    placeholder="120.00">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-[#4b3529]">Durée (min)</label>
                                <input type="number" name="duration" required
                                    class="w-full rounded-2xl border border-[#e3d4c2] bg-[#fdfaf7] px-4 py-3 text-[#2d2019] outline-none transition focus:border-[#b98d61] focus:ring-2 focus:ring-[#e7d9c8]"
                                    placeholder="60">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-[#4b3529]">Image</label>
                            <input type="text" name="image"
                                class="w-full rounded-2xl border border-[#e3d4c2] bg-[#fdfaf7] px-4 py-3 text-[#2d2019] outline-none transition focus:border-[#b98d61] focus:ring-2 focus:ring-[#e7d9c8]"
                                placeholder="URL ou nom de fichier image">
                        </div>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-full bg-[#2d2019] px-5 py-3 text-sm font-semibold uppercase tracking-[0.12em] text-[#f5efe8] transition hover:bg-[#47352d]">
                            Ajouter le service
                        </button>
                    </form>
                </section>

                <section class="rounded-[28px] border border-[#e9dccb] bg-[#f9f4ef] p-6 shadow-[0_20px_50px_rgba(62,45,35,0.06)]">
                    <div class="mb-6 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.28em] text-[#8b6b52]">Catalogue</p>
                            <h2 class="mt-2 font-display text-4xl text-[#2d2019]">Services actuels</h2>
                        </div>
                        <span class="rounded-full border border-[#d9c5ae] bg-white px-3 py-1 text-sm text-[#5f4539]">
                            {{ $services->count() }} services
                        </span>
                    </div>

                    @if ($services->isEmpty())
                        <div class="rounded-[24px] border border-dashed border-[#d7c3aa] bg-white/60 p-8 text-center text-[#6d5145]">
                            Aucun service ajouté pour le moment.
                        </div>
                    @else
                        <div class="grid gap-4">
                            @foreach ($services as $service)
                                <div class="flex flex-col gap-4 rounded-[24px] border border-[#e9dccb] bg-white p-4 shadow-sm sm:flex-row sm:items-center">
                                    <div class="h-24 w-full overflow-hidden rounded-[18px] bg-gradient-to-br from-[#eadcc8] via-[#f6efe9] to-[#d7b897] sm:w-28">
                                        @if (!empty($service->image))
                                            <img src="{{ $service->image }}" alt="{{ $service->name }}"
                                                class="h-full w-full object-cover" onerror="this.style.display='none'">
                                        @endif
                                    </div>

                                    <div class="flex-1">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                            <h3 class="text-xl font-semibold text-[#2d2019]">{{ $service->name }}</h3>
                                            <span class="rounded-full bg-[#f3e9df] px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-[#7f5a45]">
                                                {{ $service->duration }} min
                                            </span>
                                        </div>

                                        <p class="mt-2 max-w-xl text-sm leading-6 text-[#5d473d]">
                                            {{ $service->description ?: 'Aucune description ajoutée pour ce service.' }}
                                        </p>

                                        <div class="mt-3 flex items-center justify-between gap-4">
                                            <span class="text-lg font-semibold text-[#2d2019]">{{ number_format((float) $service->price, 2) }} €</span>

                                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-full border border-[#d7b5a6] bg-[#fff6f3] px-4 py-2 text-xs font-semibold uppercase tracking-[0.15em] text-[#7a413d] transition hover:bg-[#fceae6]">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
