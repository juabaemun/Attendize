<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventSessionRequest;
use App\Models\Event;
use App\Models\EventSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Programa de sesiones de un evento (núcleo de la Tarea 3).
 *
 * Recorrido de ESCRITURA: React (formulario) -> Inertia -> Laravel
 * (validación + autorización + regla de negocio) -> MySQL -> respuesta.
 */
class EventSessionController extends Controller
{
    /** Listado de sesiones de un evento propio (proporcionado). */
    public function index(Request $request, int $eventId): Response
    {
        $event = $this->findOwnEvent($request, $eventId);

        return Inertia::render('Sessions/Index', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'is_live' => (bool) $event->is_live, // nueva
            ],
            'sessions' => $event->sessions()->get()->map(fn (EventSession $session) => [
                'id' => $session->id,
                'title' => $session->title,
                'starts_at' => $session->starts_at->format('d/m/Y H:i'),
                'ends_at' => $session->ends_at->format('H:i'),
                'room' => $session->room,
                'capacity' => $session->capacity,
                'is_published' => $session->is_published, // nueva
            ]),
        ]);
    }

    /** Formulario de nueva sesión (proporcionado). */
    public function create(Request $request, int $eventId): Response
    {
        $event = $this->findOwnEvent($request, $eventId);

        return Inertia::render('Sessions/Create', [
            'event' => ['id' => $event->id, 'title' => $event->title],
        ]);
    }

    /** Guarda una sesión nueva (criterios A2, A3 y A4). */
    public function store(StoreEventSessionRequest $request, int $eventId): RedirectResponse
    {
        $event = $this->findOwnEvent($request, $eventId);

        $session = new EventSession($request->validated());
        $session->account_id = $request->user()->account_id;
        $session->event_id = $event->id;
        $session->save();

        return redirect()
            ->route('events.sessions.index', $event->id)
            ->with('success', 'La sesión se ha creado correctamente.');
    }

    /**
     * Regla de autorización: el evento debe pertenecer a la cuenta
     * del usuario autenticado. Si no, se responde 404 (no se revela
     * que el evento existe en otra cuenta).
     */
    private function findOwnEvent(Request $request, int $eventId): Event
    {
        return Event::query()
        ->ofAccount($request->user()->account_id)
        ->whereKey($eventId)
        ->firstOrFail();
    }
}
