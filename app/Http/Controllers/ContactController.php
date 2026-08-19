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

namespace App\Http\Controllers;

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $locale = $request->session()->get('locale')
            ?? $this->detectLocaleFromBrowser($request->header('Accept-Language'))
            ?? app()->getLocale();

        try {
            Mail::to(config('mail.from.address'))->send(
                new ContactMessage($request->name, $request->email, $request->message)
            );
        } catch (\Throwable $e) {
            Log::error('Error enviando email a empresa: '.$e->getMessage());

            return back()->with('error', 'Error al enviar el mensaje. Inténtalo más tarde.')->withInput();
        }

        try {
            Mail::to($request->email)->send(
                new ContactConfirmation($request->name, $locale)
            );
        } catch (\Throwable $e) {
            Log::warning('Error enviando confirmación a usuario: '.$e->getMessage());

            return back()->with('warning', 'Recibimos tu mensaje, pero no pudimos enviarte el correo de confirmación.');
        }

        return back()->with('success', 'Mensaje enviado correctamente. Nos pondremos en contacto pronto.');
    }

    private function detectLocaleFromBrowser(?string $acceptLanguage): ?string
    {
        if (! $acceptLanguage) {
            return null;
        }

        $supported = ['es', 'en', 'pt-BR'];

        $locales = [];
        foreach (explode(',', $acceptLanguage) as $part) {
            $part = trim($part);
            if (preg_match('/^([a-z]{2}(?:-[a-zA-Z]{2})?)(?:;q=([0-9.]+))?$/i', $part, $m)) {
                $quality = isset($m[2]) ? (float) $m[2] : 1.0;
                $locales[$m[1]] = $quality;
            }
        }

        arsort($locales);

        foreach ($locales as $locale => $quality) {
            if (in_array($locale, $supported)) {
                return $locale;
            }

            $primary = Str::before($locale, '-');
            if (in_array($primary, $supported)) {
                return $primary;
            }
        }

        return null;
    }
}
