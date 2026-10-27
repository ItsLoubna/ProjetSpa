<?php

namespace App\Http\Controllers;

use App\Mail\ReservationConfirmed;
use App\Mail\ReservationRejected;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        return view('admin.reservations', [
            'reservations' => Reservation::with('service')->latest()->get(),
        ]);
    }

    protected function hasTimeOverlap(string $date, string $time, int $durationMinutes, ?int $excludeReservationId = null, ?string $room = null): bool
    {
        $start = Carbon::parse("$date $time");
        $end = $start->copy()->addMinutes($durationMinutes);

        $candidateStart = $start->copy()->timestamp;
        $candidateEnd = $end->copy()->timestamp;

        $query = Reservation::query()
            ->whereDate('date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->where(function ($q) use ($candidateStart, $candidateEnd) {
                $q->where(function ($inner) use ($candidateStart, $candidateEnd) {
                    $inner->whereRaw('UNIX_TIMESTAMP(CONCAT(date, " ", time)) < ?', [$candidateEnd])
                        ->whereRaw('UNIX_TIMESTAMP(CONCAT(date, " ", time)) + (SELECT duration * 60 FROM services WHERE services.id = reservations.service_id) > ?', [$candidateStart]);
                });
            });

        if (!empty($room)) {
            $query->where('room', $room);
        }

        return $query->exists();
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour réserver un service.');
        }

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i', function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                $start = Carbon::parse($value);
                $opening = Carbon::parse('09:00');
                $closing = Carbon::parse('20:00');

                if ($start->lt($opening) || $start->gt($closing)) {
                    $fail('Les réservations sont uniquement disponibles entre 09:00 et 20:00.');
                    return;
                }

                $serviceId = $request->input('service_id');
                if (!$serviceId) {
                    return;
                }

                $service = Service::find($serviceId);
                if (!$service) {
                    return;
                }

                $end = $start->copy()->addMinutes((int) $service->duration);
                if ($end->gt($closing)) {
                    $fail('La durée du service dépasse la plage horaire autorisée. Veuillez choisir un créneau plus tôt.');
                }
            }],
            'message' => ['nullable', 'string'],
        ]);
        $selectedDateTime = Carbon::parse(
                $validated['date'] . ' ' . $validated['time']
            );

            if ($selectedDateTime->lte(now())) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Veuillez choisir une date et une heure dans le futur.');
            }

        $validated['name'] = trim($validated['name']);
        $validated['email'] = strtolower(trim($validated['email']));

        $service = Service::findOrFail($validated['service_id']);

        $opening = Carbon::parse('09:00');
        $closing = Carbon::parse('20:00');
        $selectedTime = Carbon::parse($validated['time']);

        if ($selectedTime->lt($opening) || $selectedTime->gt($closing)) {
            return redirect()->back()->withInput()->with('error', 'Les réservations sont uniquement disponibles entre 09:00 et 20:00.');
        }

        if ($selectedTime->copy()->addMinutes((int) $service->duration)->gt($closing)) {
            return redirect()->back()->withInput()->with('error', 'La durée du service dépasse la plage horaire autorisée. Merci de choisir un créneau avant 20:00.');
        }

        try {
            return DB::transaction(function () use ($validated, $service) {
                Reservation::query()->whereIn('status', ['pending', 'confirmed', 'completed'])
                    ->lockForUpdate()
                    ->get();

                if ($this->hasTimeOverlap($validated['date'], $validated['time'], (int) $service->duration)) {
                    return redirect()->route('services.index')
                        ->with('error', 'Désolé, ce créneau est indisponible pour ce service. Veuillez choisir un autre horaire.');
                }

                Reservation::create([
                    ...$validated,
                    'status' => 'pending',
                ]);

                return redirect()->route('services.index')
                    ->with('success', 'Votre réservation a bien été enregistrée.');
            });
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('services.index')
                ->with('error', 'Une erreur technique est survenue lors de la réservation. Merci de réessayer.');
        }
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validated['status'] === 'cancelled') {
            $reservation->update([
                'status' => 'cancelled',
                'room' => $validated['room'] ?? $reservation->room,
            ]);

            if ($reservation->email) {
                Mail::to($reservation->email)->send(new ReservationRejected($reservation));
            }

            return redirect()->route('admin.reservations.index')
                ->with('success', 'Réservation annulée.');
        }

        $service = $reservation->service()->first();

        if (! $service) {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Le service associé à cette réservation n’existe plus.');
        }

        $room = $request->input('room');

        try {
            return DB::transaction(function () use ($reservation, $validated, $service, $room) {
                Reservation::query()
                    ->whereIn('status', ['pending', 'confirmed', 'completed'])
                    ->lockForUpdate()
                    ->get();

                if ($this->hasTimeOverlap(
                    $reservation->date,
                    $reservation->time,
                    (int) $service->duration,
                    $reservation->id,
                    $room ?? $reservation->room,
                )) {
                    return redirect()->route('admin.reservations.index')
                        ->with('error', 'Ce créneau est déjà indisponible. Veuillez choisir un autre horaire ou une autre salle.');
                }

                $reservation->status = $validated['status'];
                if (!empty($room)) {
                    $reservation->room = $room;
                }
                $reservation->save();

                if ($validated['status'] === 'confirmed' && $reservation->email) {
                    Mail::to($reservation->email)->send(new ReservationConfirmed($reservation));
                }

                return redirect()->route('admin.reservations.index')
                    ->with('success', 'Statut de la réservation mis à jour.');
            });
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('admin.reservations.index')
                ->with('error', 'Une erreur technique est survenue lors de la confirmation de la réservation.');
        }
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation annulée.');
    }
}
