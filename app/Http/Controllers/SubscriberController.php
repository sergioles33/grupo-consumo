<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    // Guardar nueva suscripción desde la portada (queda como 'pending')
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ], [
            'email.required' => 'Por favor, introduce tu correo electrónico.',
            'email.email'    => 'El formato del correo no es válido.',
            'email.unique'   => 'Este correo ya está registrado o pendiente de aprobación.',
        ]);

        Subscriber::create([
            'email'  => $request->email,
            'status' => 'pending',
        ]);

        return back()->with('newsletter_success', '¡Gracias! Tu solicitud ha sido enviada y está pendiente de aprobación por el grupo.');
    }

    // El administrador da el visto bueno
    public function approve(Subscriber $subscriber)
    {
        $subscriber->update(['status' => 'approved']);

        return back()->with('success', 'Suscriptor aprobado correctamente.');
    }

    // El administrador rechaza o elimina el correo
    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Suscriptor eliminado.');
    }
}
