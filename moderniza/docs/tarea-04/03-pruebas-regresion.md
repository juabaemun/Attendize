# Tarea 4 · Pruebas y regresión

Orden: `docker compose exec moderniza php artisan test`

## Antes y después

| Momento | Pasan | Fallan | Incompletas |
|---|---|---|---|
| Plantilla incorporada, antes de programar | 24 | 8 | 3 |
| Versión final (26/12/2026) | 35 (132 aserciones) | 0 | 0 |

Los 8 fallos iniciales correspondían a los TODO sin hacer. Las pruebas de la Tarea 3 pasaban antes y siguen pasando.

## Resultado final por archivo

| Archivo | Pruebas | Qué comprueba |
|---|---|---|
| `CreateEventSessionTest` | 6 | Crear sesión, datos inválidos, otra cuenta, visitante (Tarea 3) |
| `ExampleEventsTest` | 3 | Login y eventos de la propia cuenta |
| `PasoAPasoTest` | 12 | Tabla, modelo, validación y rutas (Tarea 3) |
| `PublicSessionsApiTest` | 5 | Campos públicos, solo publicadas y ordenadas, 404, programa sin login |
| `SessionOverlapTest` | 5 | Solapes, sesión contigua, otra sala y otro evento |
| `SessionPublicationTest` | 4 | Publicar y retirar, otra cuenta, otro evento, dato inválido |

## Migración del índice

`php artisan migrate:rollback --step=1` y `php artisan migrate` sobre `2026_12_01_000000_add_room_index_to_event_sessions_table`: las dos terminan correctamente (DONE).

## Comprobación de la salida

![Batería completa](img/10-pruebas.png)
