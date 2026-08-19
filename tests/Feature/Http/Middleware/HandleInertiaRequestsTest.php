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

namespace Tests\Feature\Http\Middleware;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HandleInertiaRequestsTest extends TestCase
{
    public function test_shared_props_include_flash()
    {
        session()->flash('error', 'Error de prueba');
        session()->flash('warning', 'Aviso de prueba');
        session()->flash('success', 'Éxito de prueba');

        $response = $this->get('/');

        $response->assertInertia(fn (Assert $page) => $page
            ->where('flash.error', 'Error de prueba')
            ->where('flash.warning', 'Aviso de prueba')
            ->where('flash.success', 'Éxito de prueba')
        );
    }
}
