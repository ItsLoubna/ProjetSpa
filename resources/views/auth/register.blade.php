@extends('layouts.app')

@section('title', 'Créer un compte | Amara Wellness Spa')

@section('content')
    <div class="relative min-h-screen overflow-hidden bg-[#e9e0d4]">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'); filter: brightness(0.45);"></div>
        <div class="absolute inset-0 bg-[#1f1a17]/40"></div>

        <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
            <div class="w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/20 bg-white/10 shadow-[0_30px_80px_rgba(0,0,0,0.35)] backdrop-blur-sm">
                <div class="grid md:grid-cols-[1.08fr_0.92fr]">
                    <div class="relative hidden min-h-[680px] md:block">
                        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://i.pinimg.com/736x/cc/3b/80/cc3b80ad7b5fe18bd8bfd708cc80720e.jpg');"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-10 left-10 right-10 text-white">
                            <p class="text-xs font-medium uppercase tracking-[0.3em] text-white/80">A ritual for your day</p>
                            <h2 class="mt-4 font-display text-5xl leading-none">A calmer way to live</h2>
                        </div>
                    </div>

                    <div class="bg-[#f7f3ee]/95 p-6 sm:p-8 lg:p-10">
                        <div class="mx-auto max-w-md">
                            <div class="mb-8 text-right">
                                 <a href="{{ url('/') }}"
                                    class="inline-flex items-center gap-2 text-sm text-stone-600 transition hover:text-stone-900">
                                        <span>&larr;</span>
                                        Retour à l’accueil
                                    </a>
                            </div>
                            <div class="mb-8 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-stone-300 bg-white text-2xl font-light text-stone-700 shadow-sm">
                                    A
                                </div>
                                <div class="mt-5 leading-none">
                                    <div class="font-display text-3xl tracking-[0.2em] text-stone-900">AMARA</div>
                                    <div class="mt-2 text-[0.58rem] tracking-[0.4em] uppercase text-stone-500">Wellness Spa</div>
                                </div>
                            </div>

                            <div class="mb-8 text-center">
                                <p class="text-sm font-medium uppercase tracking-[0.28em] text-stone-500">Create account</p>
                                <h1 class="mt-3 font-display text-4xl text-stone-900">Inscription</h1>
                            </div>

                            @if ($errors->any())
                                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                                @csrf

                                <div>
                                    <label for="name" class="mb-2 block text-sm font-medium uppercase tracking-[0.18em] text-stone-600">Nom</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-stone-900 shadow-[0_8px_24px_rgba(41,30,20,0.05)] outline-none transition focus:border-stone-500 focus:ring-2 focus:ring-stone-200">
                                </div>

                                <div>
                                    <label for="email" class="mb-2 block text-sm font-medium uppercase tracking-[0.18em] text-stone-600">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-stone-900 shadow-[0_8px_24px_rgba(41,30,20,0.05)] outline-none transition focus:border-stone-500 focus:ring-2 focus:ring-stone-200">
                                </div>

                                <div>
                                    <label for="password" class="mb-2 block text-sm font-medium uppercase tracking-[0.18em] text-stone-600">Mot de passe</label>
                                    <input type="password" id="password" name="password" required class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-stone-900 shadow-[0_8px_24px_rgba(41,30,20,0.05)] outline-none transition focus:border-stone-500 focus:ring-2 focus:ring-stone-200">
                                </div>

                                <button type="submit" class="w-full rounded-xl border border-stone-800 bg-stone-900 px-5 py-3 text-sm font-medium uppercase tracking-[0.18em] text-white shadow-[0_12px_30px_rgba(31,24,20,0.18)] transition hover:bg-stone-700">
                                    Créer le compte
                                </button>
                            </form>

                            <p class="mt-8 text-center text-sm text-stone-600">
                                Vous avez déjà un compte ?
                                <a href="{{ route('login') }}" class="ml-1 font-medium text-stone-900 underline decoration-stone-400 underline-offset-4">Connexion</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
