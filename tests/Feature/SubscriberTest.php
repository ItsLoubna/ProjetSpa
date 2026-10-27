<?php

namespace Tests\Feature;

use Tests\TestCase;

class SubscriberTest extends TestCase
{
    public function test_user_can_subscribe_with_email(): void
    {
        $response = $this->from('/')->post('/subscribe', [
            'email' => 'client@example.com',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success', 'Merci ! Votre e-mail a bien été ajouté à notre liste de contact.');
        $this->assertDatabaseHas('subscribers', [
            'email' => 'client@example.com',
        ]);
    }

    public function test_same_email_cannot_be_submitted_more_than_once_every_five_minutes(): void
    {
        $this->post('/subscribe', [
            'email' => 'limited@example.com',
        ]);

        $response = $this->from('/')->post('/subscribe', [
            'email' => 'limited@example.com',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('error', 'Vous avez déjà soumis cet e-mail il y a moins de 5 minutes. Veuillez réessayer plus tard.');
        $this->assertDatabaseCount('subscribers', 1);
    }
}
