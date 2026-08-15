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
