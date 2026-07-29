<?php

namespace Tests\Feature\Mail;

use App\Mail\ContactConfirmation;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactConfirmationTemplateTest extends TestCase
{
    public function test_confirmation_email_renders_with_name_and_locale()
    {
        Mail::fake();

        $mailable = new ContactConfirmation('Juan Pérez', 'es');
        $rendered = $mailable->render();

        $this->assertStringContainsString('Juan Pérez', $rendered);
        $this->assertStringContainsString('Hemos recibido tu mensaje', $rendered);
        $this->assertStringContainsString('24 horas', $rendered);
    }
}
