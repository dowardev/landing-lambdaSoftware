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

    public function test_store_returns_error_when_admin_email_fails()
    {
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \Exception('smtp down'));

        $response = $this->post('/contacto', [
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'message' => 'Hola, quiero información',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $response->assertSessionMissing('success');
    }

    public function test_store_returns_warning_when_confirmation_email_fails()
    {
        Mail::shouldReceive('to')
            ->andReturnUsing(function ($address) {
                if ($address === config('mail.from.address')) {
                    return new class
                    {
                        public function send($mailable): void {}
                    };
                }

                throw new \Exception('smtp down');
            });

        $response = $this->post('/contacto', [
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'message' => 'Hola, quiero información',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('warning');
        $response->assertSessionMissing('success');
        $response->assertSessionMissing('error');
    }
}
