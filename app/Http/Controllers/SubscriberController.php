<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        Subscriber::firstOrCreate([
            'email' => $email,
        ]);

        return redirect()->back()->with('success', 'Merci ! Votre e-mail a bien été ajouté à notre liste de contact.');
    }
}
