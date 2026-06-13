<?php

namespace Tests\Feature\Http\Controllers;

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    public function test_store_sends_both_emails()
    {
        Mail::fake();

        $response = $this->post('/contacto', [
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'message' => 'Hola, quiero información',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(ContactMessage::class);
        Mail::assertSent(ContactConfirmation::class);
    }

    public function test_store_validates_required_fields()
    {
        $response = $this->post('/contacto', []);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }
}
