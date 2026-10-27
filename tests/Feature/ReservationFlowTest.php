<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    public function test_client_cannot_book_an_already_reserved_slot(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Massage relaxant',
            'description' => 'Massage détente',
            'price' => 120,
            'duration' => 60,
            'image' => 'https://example.com/image.jpg',
        ]);

        Reservation::create([
            'service_id' => $service->id,
            'name' => 'Client existant',
            'email' => 'existing@example.com',
            'phone' => '0600000000',
            'date' => '2026-11-10',
            'time' => '14:00:00',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post('/reservations', [
            'service_id' => $service->id,
            'phone' => '0700000000',
            'date' => '2026-11-10',
            'time' => '14:00:00',
            'message' => 'Test duplicate booking',
        ]);

        $response->assertRedirect('/services');
        $response->assertSessionHas('error', 'Ce créneau est déjà réservé pour ce service. Veuillez choisir un autre horaire.');
        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_logged_in_client_can_edit_name_and_email_for_the_booking(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'name' => 'Hassan Idrissi',
            'email' => 'hassan@example.com',
        ]);

        $service = Service::create([
            'name' => 'Massage royal',
            'description' => 'Massage profond',
            'price' => 150,
            'duration' => 75,
            'image' => 'https://example.com/massage.jpg',
        ]);

        $response = $this->actingAs($user)->post('/reservations', [
            'service_id' => $service->id,
            'name' => 'Hassan Idrissi - Famille',
            'email' => 'hassan.family@example.com',
            'phone' => '0711223344',
            'date' => '2026-11-20',
            'time' => '16:30:00',
            'message' => 'Je veux une réservation personnalisée.',
        ]);

        $response->assertRedirect('/services');
        $this->assertDatabaseHas('reservations', [
            'service_id' => $service->id,
            'name' => 'Hassan Idrissi - Famille',
            'email' => 'hassan.family@example.com',
            'phone' => '0711223344',
            'status' => 'pending',
        ]);
    }

    public function test_cancelled_booking_frees_the_slot(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Massage royal',
            'description' => 'Massage profond',
            'price' => 150,
            'duration' => 75,
            'image' => 'https://example.com/massage.jpg',
        ]);

        Reservation::create([
            'service_id' => $service->id,
            'name' => 'Ancienne réservation',
            'email' => 'old@example.com',
            'phone' => '0600000000',
            'date' => '2026-11-20',
            'time' => '16:30:00',
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($user)->post('/reservations', [
            'service_id' => $service->id,
            'name' => 'Nouvelle réservation',
            'email' => 'new@example.com',
            'phone' => '0700000000',
            'date' => '2026-11-20',
            'time' => '16:30:00',
            'message' => 'Réservation après annulation',
        ]);

        $response->assertRedirect('/services');
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_client_cannot_book_outside_the_allowed_service_hours(): void
    {
        $user = User::factory()->create();
        $service = Service::create([
            'name' => 'Massage relaxant',
            'description' => 'Massage détente',
            'price' => 120,
            'duration' => 60,
            'image' => 'https://example.com/image.jpg',
        ]);

        $response = $this->actingAs($user)->from('/services')->post('/reservations', [
            'service_id' => $service->id,
            'name' => 'Abdel',
            'email' => 'abdel@example.com',
            'phone' => '0700000000',
            'date' => '2026-11-20',
            'time' => '08:30:00',
            'message' => 'Heure hors plage autorisée',
        ]);

        $response->assertRedirect('/services');
        $response->assertSessionHas('error', 'Les réservations sont uniquement disponibles entre 09:00 et 20:00.');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_admin_confirmation_sends_email_to_client(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $service = Service::create([
            'name' => 'Soin visage',
            'description' => 'Soin visage complet',
            'price' => 90,
            'duration' => 45,
            'image' => 'https://example.com/face.jpg',
        ]);

        $reservation = Reservation::create([
            'service_id' => $service->id,
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'phone' => '0600000001',
            'date' => '2026-11-12',
            'time' => '10:30:00',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch("/admin/reservations/{$reservation->id}/status", [
            'status' => 'confirmed',
            'room' => 'Salle 3',
        ]);

        $response->assertRedirect('/admin/reservations');
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
            'room' => 'Salle 3',
        ]);
        Mail::assertSent(\App\Mail\ReservationConfirmed::class, function ($mail) use ($reservation) {
            return $mail->hasTo($reservation->email)
                && $mail->reservation->id === $reservation->id
                && $mail->reservation->room === 'Salle 3';
        });
    }
}
