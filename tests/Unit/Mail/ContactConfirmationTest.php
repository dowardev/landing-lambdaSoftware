<?php

namespace Tests\Unit\Mail;

use App\Mail\ContactConfirmation;
use Tests\TestCase;

class ContactConfirmationTest extends TestCase
{
    public function test_confirmation_email_has_correct_envelope()
    {
        $mailable = new ContactConfirmation('Juan Pérez', 'es');

        $envelope = $mailable->envelope();

        $this->assertEquals('Hemos recibido tu mensaje - Vortinext Labs', $envelope->subject);
        $this->assertEquals(config('mail.from.address'), $envelope->from->address);
        $this->assertEquals(config('mail.from.name'), $envelope->from->name);
    }

    public function test_confirmation_email_uses_correct_view()
    {
        $mailable = new ContactConfirmation('Juan Pérez', 'es');

        $content = $mailable->content();

        $this->assertEquals('emails.contact-confirmation', $content->view);
        $this->assertEquals('es', $content->with['locale']);
    }
}
