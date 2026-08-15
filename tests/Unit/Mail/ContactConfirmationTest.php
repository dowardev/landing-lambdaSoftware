<?php

/*
 * Vortinext Labs — Landing website
 * Copyright (C) 2026 Vortinext Labs
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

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
