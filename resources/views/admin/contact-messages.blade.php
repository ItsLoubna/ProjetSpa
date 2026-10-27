@extends('layouts.app')

@section('title', 'Messages | Admin Amara')
@section('eyebrow', 'Administration')
@section('page-title', 'Messages')

@php
    $list = $messages ?? $contactMessages ?? collect();
    $items = method_exists($list, 'getCollection') ? $list->getCollection() : collect($list);
@endphp

@section('content')

<section class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-[0_10px_40px_rgba(23,17,13,0.04)]">

    <div class="flex items-center justify-between border-b border-stone-100 px-6 py-5">
        <div>
            <h2 class="font-display text-2xl text-stone-800">Boîte de réception</h2>
            <p class="text-sm text-stone-500">Demandes envoyées depuis le formulaire de contact.</p>
        </div>
        <span class="rounded-full bg-[#f2e8dd] px-4 py-1.5 text-sm font-medium text-stone-700">
            {{ $items->count() }} message{{ $items->count() > 1 ? 's' : '' }}
        </span>
    </div>

    <ul class="divide-y divide-stone-100">
        @forelse ($items as $message)
            <li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center gap-4 px-6 py-5 transition hover:bg-[#fcfaf6]">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-[#efe9e2] font-medium text-stone-700">
                            {{ strtoupper(mb_substr($message->name ?? '?', 0, 1)) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="truncate font-medium text-stone-800">{{ $message->name }}</p>
                                <time class="shrink-0 text-xs text-stone-400">{{ $message->created_at->translatedFormat('d M Y · H:i') }}</time>
                            </div>
                            <p class="truncate text-sm text-stone-500 group-open:hidden">{{ $message->message }}</p>
                            <p class="hidden text-sm text-stone-500 group-open:block">{{ $message->email }}</p>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-stone-400 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                    </summary>

                    <div class="border-t border-stone-100 bg-[#faf7f2] px-6 py-6 sm:pl-[5.5rem]">
                        <dl class="mb-5 grid gap-4 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-[0.65rem] font-medium uppercase tracking-[0.22em] text-stone-500">Email</dt>
                                <dd class="mt-1 break-all text-stone-800">{{ $message->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.65rem] font-medium uppercase tracking-[0.22em] text-stone-500">Téléphone</dt>
                                <dd class="mt-1 text-stone-800">{{ $message->phone ?: 'Non renseigné' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[0.65rem] font-medium uppercase tracking-[0.22em] text-stone-500">Reçu le</dt>
                                <dd class="mt-1 text-stone-800">{{ $message->created_at->format('d/m/Y à H:i') }}</dd>
                            </div>
                        </dl>

                        <p class="max-w-3xl whitespace-pre-line rounded-2xl bg-white p-5 leading-7 text-stone-700">{{ $message->message }}</p>

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: votre message — Amara Wellness Spa') }}"
                               class="inline-flex items-center gap-2 rounded-full bg-[#2d2019] px-5 py-2.5 text-sm font-medium text-[#f7f2ec] transition hover:bg-[#443126]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18v12H3V6Zm0 0 9 7 9-7" /></svg>
                                Répondre
                            </a>

                            @if (! empty($message->phone))
                                <a href="tel:{{ $message->phone }}"
                                   class="inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" /></svg>
                                    {{ $message->phone }}
                                </a>
                            @endif

                            @if (Route::has('admin.contact-messages.destroy'))
                                <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}"
                                      onsubmit="return confirm('Supprimer ce message ?');" class="sm:ml-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-full border border-stone-200 px-4 py-2.5 text-sm text-stone-500 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5" /></svg>
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </details>
            </li>
        @empty
            <li class="px-6 py-20 text-center">
                <p class="font-display text-3xl text-stone-700">Boîte vide</p>
                <p class="mt-2 text-stone-500">Aucun message pour le moment.</p>
            </li>
        @endforelse
    </ul>

    @if (method_exists($list, 'links'))
        <div class="border-t border-stone-100 px-6 py-4">{{ $list->links() }}</div>
    @endif
</section>
@endsection