@extends('layouts.app')

@section('title', 'Réservations | Amara Wellness Spa')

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

                <nav class="hidden items-center gap-8 text-sm font-medium text-stone-700 lg:flex">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-stone-950">Dashboard</a>
                    <a href="{{ route('admin.services.index') }}" class="hover:text-stone-950">Services</a>
                    <a href="{{ route('admin.reservations.index') }}" class="hover:text-stone-950">Réservations</a>
                </nav>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-md border border-stone-800 bg-stone-900 px-5 py-3 text-sm font-medium uppercase tracking-[0.08em] text-white shadow-sm transition hover:bg-stone-700">
                        Déconnexion
                    </button>
                </form>
            </div> --}}
        </header>

        <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.32em] text-stone-500">Administration</p>
                    <h1 class="mt-3 font-display text-5xl text-stone-800 sm:text-6xl">Gestion des réservations</h1>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-full border border-stone-300 bg-white px-5 py-3 text-sm font-medium uppercase tracking-[0.12em] text-stone-700 transition hover:bg-stone-100">
                    ← Retour au dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <section class="overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-[0_20px_60px_rgba(23,17,13,0.06)]">
                <div class="border-b border-stone-200 bg-[#f7f3ee] px-6 py-5 sm:px-8">
                    <h2 class="font-display text-3xl text-stone-800">Réservations clients</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-[#f8f4f0] text-stone-700">
                            <tr>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Client</th>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Service</th>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Date</th>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Heure</th>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Statut</th>
                                <th class="px-6 py-4 text-sm font-medium uppercase tracking-[0.18em]">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $reservation)
                                @php
                                    $statusLabel = match ($reservation->status) {
                                        'pending' => 'En attente',
                                        'confirmed' => 'Confirmée',
                                        'completed' => 'Terminée',
                                        'cancelled' => 'Annulée',
                                        default => ucfirst($reservation->status),
                                    };
                                @endphp

                                <tr class="border-t border-stone-200 align-top">
                                    <td class="px-6 py-5 text-stone-800">
                                        <div class="font-medium">{{ $reservation->name }}</div>
                                        <div class="mt-1 text-sm text-stone-500">{{ $reservation->email ?? '—' }}</div>
                                    </td>
                                    <td class="px-6 py-5 text-stone-700">{{ $reservation->service?->name ?? 'Service supprimé' }}</td>
                                    <td class="px-6 py-5 text-stone-700">{{ $reservation->date }}</td>
                                    <td class="px-6 py-5 text-stone-700">{{ $reservation->time }}</td>
                                    <td class="px-6 py-5">
                                        <span class="rounded-full border border-stone-200 bg-stone-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.12em] text-stone-700">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if ($reservation->status === 'pending')
                                            <div class="flex flex-col gap-3">
                                                <form method="POST" action="{{ route('admin.reservations.updateStatus', $reservation) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="w-full rounded-xl border border-stone-300 bg-[#f9f6f2] px-3 py-2 text-sm text-stone-800 outline-none focus:border-stone-500 focus:ring-2 focus:ring-stone-200">
                                                        <option value="pending" @selected($reservation->status === 'pending')>En attente</option>
                                                        <option value="confirmed" @selected($reservation->status === 'confirmed')>Confirmée</option>
                                                        <option value="cancelled" @selected($reservation->status === 'cancelled')>Annulée</option>
                                                    </select>
                                                    <select name="room" class="mt-2 w-full rounded-xl border border-stone-300 bg-[#f9f6f2] px-3 py-2 text-sm text-stone-800 outline-none focus:border-stone-500 focus:ring-2 focus:ring-stone-200">
                                                        <option value="" @selected(empty($reservation->room))>Choisir une salle</option>
                                                        <option value="Salle 1" @selected($reservation->room === 'Salle 1')>Salle 1</option>
                                                        <option value="Salle 2" @selected($reservation->room === 'Salle 2')>Salle 2</option>
                                                        <option value="Salle 3" @selected($reservation->room === 'Salle 3')>Salle 3</option>
                                                        <option value="Salle 4" @selected($reservation->room === 'Salle 4')>Salle 4</option>
                                                    </select>
                                                    <button type="submit" class="mt-2 inline-flex items-center justify-center rounded-lg border border-stone-800 bg-stone-900 px-4 py-2 text-xs font-medium uppercase tracking-[0.12em] text-white transition hover:bg-stone-700">
                                                        Valider
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs font-medium uppercase tracking-[0.12em] text-red-700 transition hover:bg-red-100">
                                                        Annuler
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-sm text-stone-500">Aucune action</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
@endsection
