<?php

namespace App\Models;

use Database\Factories\EventSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sesión del programa de un evento (tabla nueva "event_sessions").
 * Es la entidad del núcleo modernizado de TechFest.
 */
class EventSession extends Model
{
    /** @use HasFactory<EventSessionFactory> */
    use HasFactory;

    protected $table = 'event_sessions';

    // TODO T3-2: indica qué campos se pueden asignar en masa.
    // Pista: solo los que escribe el organizador en el formulario.
    // ¿Debe estar account_id o event_id? Justifícalo en tu Pull Request.
    protected $fillable = ['title', 'description', 'starts_at', 'ends_at', 'room', 'capacity'];

    protected function casts(): array
{
    return [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'capacity' => 'integer',
        'is_published' => 'boolean',
    ];
}

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
