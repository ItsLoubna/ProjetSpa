<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_user_can_send_a_contact_message(): void
    {
        $response = $this->from('/')->post('/contact', [
            'name' => 'Salma Benali',
            'email' => 'salma@example.com',
            'phone' => '+212600000000',
            'message' => 'Bonjour, je souhaite réserver un soin pour samedi.',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success', 'Merci, votre message a bien été envoyé. Nous reviendrons vers vous rapidement.');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'salma@example.com',
            'name' => 'Salma Benali',
        ]);
    }
}
