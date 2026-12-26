# Tarea 4 · Análisis del cambio solicitado

## 1. ¿Qué pide el cliente?

> «Dos sesiones del mismo evento no pueden coincidir en la misma sala en horarios que se solapen.»

- Motivo: el cliente ha detectado salas reservadas dos veces al preparar el programa.
- Prioridad: obligatoria.
- Fecha en que se comunicó: 14/12/2026.
- Restricciones: la comprobación se hace en el servidor (Laravel); una sesión que empieza justo cuando termina otra no se solapa; la regla solo consulta sesiones de la propia cuenta; no se añaden servicios externos.
- Issue: #N

## 2. ¿Qué hace ahora la aplicación?

- Versión de partida: etiqueta `tarea-03-entrega`, commit `b853315`.
- Si creo dos sesiones en la misma sala a la misma hora, se guardan las dos sin ningún aviso.
- `php artisan test` con la plantilla incorporada y antes de programar: 24 pasan, 8 fallan y 3 incompletas. Las pruebas de la Tarea 3 pasan; los fallos corresponden a los TODO de la Tarea 4.
- Sesiones solapadas en mi base de datos: ninguna. La consulta no devuelve filas.

```sql
SELECT a.id, b.id, a.event_id, a.room
FROM event_sessions a
JOIN event_sessions b ON a.event_id = b.event_id AND a.room = b.room AND a.id < b.id
 AND a.starts_at < b.ends_at AND a.ends_at > b.starts_at;
```

## 3. ¿Qué archivos tengo que tocar y cuáles no?

| Archivo | Qué cambio |
|---|---|
| `app/Rules/NoRoomOverlap.php` | Consulta que detecta el solape y devuelve el error |
| `app/Http/Requests/StoreEventSessionRequest.php` | Aplicar la regla al campo `room` |
| `database/migrations/2026_12_01_000000_add_room_index_to_event_sessions_table.php` | Proporcionada: índice para la consulta (ya aplicada) |
| `tests/Feature/SessionOverlapTest.php` | Completar los dos casos que se aceptan |

**Lo que NO cambia:** Attendize y sus tablas, las columnas de `event_sessions`, el formulario de React (ya muestra los errores de cada campo) y el resto de validaciones.

## 4. ¿Cuánto tiempo me llevará?

| Tarea | Horas estimadas | Horas reales |
|---|---|---|
| Análisis y requisitos | 1,5 | |
| T4-1 Regla de solapes | 1,5 | |
| T4-2 Publicar y retirar | 2 | |
| T4-3 API REST | 2 | |
| T4-4 Programa público | 2 | |
| T4-5 Pruebas | 1,5 | |
| Documentación, evidencias y Pull Requests | 2,5 | |
| **Total** | **13** | |

La fecha de entrega recomendada es el 11/01/2027 y creo que llego. Orden: análisis, regla de solapes, publicación, API, programa público y pruebas. La API necesita que se pueda publicar y el programa público necesita la API.

## 5. ¿Qué puede salir mal?

| Qué puede fallar | Cómo lo evito | Qué hago si pasa |
|---|---|---|
| Rechazar sesiones seguidas (una acaba cuando empieza otra) | Comparación estricta (`<` y `>`) y prueba de ese caso | Corregir la consulta y repetir las pruebas |
| La regla mira sesiones de otra cuenta u otro evento | Filtrar por `account_id` y `event_id` | Corregir el filtro y probar con otro evento |
| Dos envíos simultáneos guardan las dos sesiones | Riesgo asumido: es poco probable en este uso | Detectarlas con la consulta SQL y corregirlas; en el futuro, transacción con bloqueo |
| La misma sala escrita de formas distintas («Aula 1» y «Aula1») no se detecta | Usar siempre el mismo nombre de sala | Corregir el nombre; en el futuro, lista cerrada de salas |
| La migración del índice da problemas al deshacerla | Probar `migrate:rollback --step=1` y `migrate` | Revisar el error sin usar órdenes que borren la base |

## 6. ¿Lo hago, lo adapto o lo dejo para más tarde? ¿Por qué?

**Decisión:** lo hago tal como se pide.

**Motivos:** evita reservas dobles de sala, cuesta poco (una regla y una línea en la validación), el riesgo es bajo porque no cambia los datos existentes y cabe en el plazo.

**¿Cómo compruebo que funciona?** Sesión existente: Aula 1 de 10:00 a 11:00.

| Caso | Resultado esperado | Prueba (`SessionOverlapTest`) |
|---|---|---|
| Aula 1, 10:30–11:30 | Se rechaza | `test_rechaza_una_sesion_que_se_solapa_en_la_misma_sala` |
| Aula 1, 09:00–12:00 | Se rechaza | `test_rechaza_una_sesion_que_contiene_a_otra` |
| Aula 1, 11:00–12:00 | Se guarda | `test_permite_una_sesion_que_empieza_cuando_termina_la_anterior` |
| Aula 2, 10:00–11:00 | Se guarda | `test_permite_el_mismo_horario_en_otra_sala` |
| Aula 1, 10:00–11:00 en otro evento | Se guarda | `test_permite_la_misma_sala_y_horario_en_otro_evento` |
