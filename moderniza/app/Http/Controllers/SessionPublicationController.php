<?php

namespace App\Http\Controllers;

use App\Models\EventSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Tarea 4 · Publicar o retirar una sesión del programa público.
 *
 * Se envía el estado deseado (true/false) en lugar de "alternar":
 * así repetir la misma petición no cambia el resultado (operación idempotente, AC3).
 */
class SessionPublicationController extends Controller
{
    public function update(Request $request, int $eventId, int $sessionId): RedirectResponse
    {
        $data = $request->validate(
            ['is_published' => ['required', 'boolean']],
            ['is_published.required' => 'Indica si la sesión se publica o se retira.'],
        );

        $session = EventSession::query()
            ->where('account_id', $request->user()->account_id)
            ->where('event_id', $eventId)
            ->findOrFail($sessionId);

        $session->is_published = $data['is_published'];
        $session->save();

        return back()->with('success', $session->is_published
            ? "La sesión \"{$session->title}\" está publicada en el programa."
            : "La sesión \"{$session->title}\" se ha retirado del programa.");
    }
}
