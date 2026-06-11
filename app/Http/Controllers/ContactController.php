<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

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

        try {
            Mail::to(config('mail.from.address'))->send(
                new ContactMessage(
                    $request->name,
                    $request->email,
                    $request->message
                )
            );
        } catch (\Throwable $e) {
            \Log::error('Error sending contact email: '.$e->getMessage());

            return back()->with('error', 'Error al enviar el mensaje. Inténtalo más tarde.')->withInput();
        }

        return back()->with('success', 'Mensaje enviado correctamente. Nos pondremos en contacto pronto.');
    }
}
