@extends('layouts.app')

@section('title', 'Dashboard admin | Amara Wellness Spa')
@section('eyebrow', 'Administration')
@section('page-title', 'Tableau de bord')

@php
    use App\Models\ContactMessage;
    use App\Models\Reservation;
    use App\Models\Service;

    $serviceCount = Service::count();
    $reservationCount = Reservation::count();
    $pendingReservations = Reservation::where('status', 'pending')->count();
    $contactMessageCount = ContactMessage::count();

    $recentReservations = Reservation::with('service')->latest()->take(6)->get();
    $recentMessages = ContactMessage::latest()->take(4)->get();

    // Réservations des 7 derniers jours (pour le graphe)
    $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
    $perDay = Reservation::where('created_at', '>=', $days->first())
        ->get()
        ->groupBy(fn ($r) => $r->created_at->format('Y-m-d'));
    $chart = $days->map(fn ($d) => [
        'label' => $d->translatedFormat('D'),
        'count' => $perDay->get($d->format('Y-m-d'), collect())->count(),
    ]);
    $max = max($chart->max('count'), 1);

    $stats = [
        ['Services', $serviceCount, 'Total des offres', 'bg-[#f2e8dd] text-[#9a7b5c]', 'M20 4C12 4 6 7 5 15c4 1 8 0 11-3M4 20c2-6 6-9 12-12'],
        ['Réservations', $reservationCount, 'Toutes les demandes', 'bg-[#e9efe6] text-[#5f7a58]', 'M3 5h18v16H3V5Zm5-2v4m8-4v4M3 10h18'],
        ['En attente', $pendingReservations, 'À valider', 'bg-[#fbebd5] text-[#b7791f]', 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['Messages', $contactMessageCount, 'Dans la boîte', 'bg-[#efe9e2] text-[#7a6757]', 'M3 6h18v12H3V6Zm0 0 9 7 9-7'],
    ];

    $badge = [
        'pending'   => 'bg-amber-100 text-amber-800',
        'confirmed' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-rose-100 text-rose-800',
    ];
    $statusLabel = [
        'pending'   => 'En attente',
        'confirmed' => 'Confirmée',
        'cancelled' => 'Annulée',
    ];
@endphp

@section('content')
<div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

{{-- ============ WELCOME ============ --}}
<section class="relative overflow-hidden rounded-3xl bg-[#2d2019] px-8 py-10 text-[#f5efe8] shadow-[0_20px_60px_rgba(23,17,13,0.18)]">
    <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-[#b08d6b]/20 blur-3xl"></div>
    <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#d5c1a9]">{{ now()->translatedFormat('l d F Y') }}</p>
            <h2 class="mt-3 font-display text-4xl text-white sm:text-5xl">
                Bonjour, {{ auth()->user()->name ?? 'Admin' }}
            </h2>
            <p class="mt-3 max-w-xl text-[#e8d7c3]">
                @if ($pendingReservations > 0)
                    Vous avez <b class="text-white">{{ $pendingReservations }}</b> réservation{{ $pendingReservations > 1 ? 's' : '' }} en attente de validation.
                @else
                    Tout est à jour, aucune réservation en attente.
                @endif
            </p>
        </div>
        <a href="{{ route('admin.reservations.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full bg-[#f7f2ec] px-6 py-3 text-sm font-medium text-[#241c17] transition hover:bg-white">
            Gérer les réservations
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
        </a>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as [$label, $value, $hint, $iconClass, $iconPath])
        <article class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-[0_10px_40px_rgba(23,17,13,0.04)] transition hover:-translate-y-0.5 hover:shadow-[0_18px_50px_rgba(23,17,13,0.08)]">
            <div class="flex items-start justify-between">
                <p class="text-xs font-medium uppercase tracking-[0.18em] text-stone-500">{{ $label }}</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl {{ $iconClass }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $iconPath }}" /></svg>
                </span>
            </div>
            <p class="mt-5 font-display text-5xl text-stone-800">{{ $value }}</p>
            <p class="mt-1 text-sm text-stone-500">{{ $hint }}</p>
        </article>
    @endforeach
</section>

{{-- ============ CHART + MESSAGES ============ --}}
<section class="mt-8 grid gap-6 xl:grid-cols-3">

    {{-- Graphe 7 jours --}}
    <article class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-[0_10px_40px_rgba(23,17,13,0.04)] xl:col-span-2">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-display text-2xl text-stone-800">Réservations</h3>
                <p class="text-sm text-stone-500">Nouvelles demandes sur les 7 derniers jours</p>
            </div>
            <span class="rounded-full bg-[#f2e8dd] px-3 py-1 text-xs font-medium text-stone-700">{{ $chart->sum('count') }} au total</span>
        </div>

        <div class="mt-8 flex h-52 items-end gap-3 sm:gap-5">
            @foreach ($chart as $bar)
                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-medium text-stone-600">{{ $bar['count'] }}</span>
                    <div class="w-full rounded-t-lg bg-gradient-to-t from-[#b08d6b] to-[#e6d3bc] transition hover:from-[#9a7b5c]"
                         style="height: {{ max(($bar['count'] / $max) * 100, 4) }}%"></div>
                    <span class="text-xs uppercase tracking-wider text-stone-500">{{ $bar['label'] }}</span>
                </div>
            @endforeach
        </div>
    </article>

    {{-- Derniers messages --}}
    <article class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-[0_10px_40px_rgba(23,17,13,0.04)]">
        <div class="flex items-center justify-between">
            <h3 class="font-display text-2xl text-stone-800">Messages</h3>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-[#9a7b5c] transition hover:text-stone-900">Voir tout</a>
        </div>

        <ul class="mt-5 divide-y divide-stone-100">
            @forelse ($recentMessages as $message)
                <li class="flex gap-3 py-4 first:pt-0 last:pb-0">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#efe9e2] text-sm font-medium text-stone-700">
                        {{ strtoupper(mb_substr($message->name ?? '?', 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="flex items-baseline justify-between gap-2">
                            <b class="truncate text-sm font-medium text-stone-800">{{ $message->name }}</b>
                            <small class="shrink-0 text-xs text-stone-400">{{ $message->created_at->diffForHumans(null, true) }}</small>
                        </p>
                        <p class="truncate text-sm text-stone-500">{{ $message->message }}</p>
                    </div>
                </li>
            @empty
                <li class="py-8 text-center text-sm text-stone-500">Aucun message pour le moment.</li>
            @endforelse
        </ul>
    </article>
</section>

{{-- ============ RECENT RESERVATIONS ============ --}}
<section class="mt-8 overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-[0_10px_40px_rgba(23,17,13,0.04)]">
    <div class="flex items-center justify-between px-6 py-5">
        <div>
            <h3 class="font-display text-2xl text-stone-800">Dernières réservations</h3>
            <p class="text-sm text-stone-500">Les demandes les plus récentes de vos clients.</p>
        </div>
        <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-2 rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
            Tout voir
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14" /><path d="m13 6 6 6-6 6" /></svg>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-left text-sm">
            <thead class="bg-[#faf7f2] text-xs uppercase tracking-[0.15em] text-stone-500">
                <tr>
                    <th class="px-6 py-3 font-medium">Client</th>
                    <th class="px-6 py-3 font-medium">Service</th>
                    <th class="px-6 py-3 font-medium">Date</th>
                    <th class="px-6 py-3 font-medium">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($recentReservations as $reservation)
                    <tr class="transition hover:bg-[#fcfaf6]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-[#f2e8dd] text-xs font-medium text-stone-700">
                                    {{ strtoupper(mb_substr($reservation->name ?? '?', 0, 1)) }}
                                </span>
                                <span class="font-medium text-stone-800">{{ $reservation->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-stone-600">{{ $reservation->service->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-stone-600">
                            {{ \Carbon\Carbon::parse($reservation->date)->translatedFormat('d M Y') }}
                            @if (! empty($reservation->time))
                                <span class="text-stone-400">· {{ $reservation->time }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {{ $badge[$reservation->status] ?? 'bg-stone-100 text-stone-700' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $statusLabel[$reservation->status] ?? ucfirst($reservation->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-stone-500">Aucune réservation pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
</div>
@endsection