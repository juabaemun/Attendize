# Prueba de navegador: crear una sesión

Recorrido manual reproducible de Mis eventos → Programa de sesiones →
Nueva sesión → resultado.

## Requisitos

- Servicios arrancados (`docker compose up -d db moderniza moderniza-vite`).
- Moderniza en `http://localhost:8000`.
- Usuario de la cuenta 1 (`jjbaeza@gmail.com`) con el evento 1.
- Existen eventos de la cuenta 2 (ids 2 y 3) para la prueba de permiso.

## Pasos y resultado esperado

| N.º | Acción | Resultado esperado | Evidencia |
|---|---|---|---|
| 1 | Abrir `/events` con sesión iniciada | Aparece «Mis eventos» solo con los eventos de la cuenta 1 | `01-mis-eventos.png` |
| 2 | Pulsar «Programa de sesiones» del evento 1 | Se abre `/events/1/sessions` con el botón «Nueva sesión» | `02-programa-evento1.png` |
| 3 | Pulsar «Nueva sesión» y luego «Guardar sesión» sin escribir nada | Error junto a título, inicio, fin, sala y aforo; la descripción no da error | `04-formulario-vacio-errores.png` |
| 4 | Poner fin anterior al inicio y aforo 0 | Errores en fin y aforo; lo escrito se conserva | `05-datos-incorrectos.png` |
| 5 | Rellenar datos válidos y pulsar «Guardar sesión» | El botón pone «Guardando…», vuelve al programa con «La sesión se ha creado correctamente.» y la sesión sale en la tabla | `06-sesion-creada.png` |
| 6 | Escribir a mano `/events/2/sessions` (evento de la cuenta 2) | Página 404 | `03-404-evento-ajeno.png` |
| 7 | Cerrar sesión y abrir `/events/1/sessions` | Redirige a `/login` | (sin captura) |

## Teclado

- [ ] Con `Tab` se recorre todo el formulario con foco visible y orden lógico.
- [ ] Al primer `Tab` aparece «Saltar al contenido».
- [ ] El formulario se envía con `Enter`.

Resultado: Correcto

## Móvil

- [ ] A 375 px no hay desplazamiento horizontal.
- [ ] A 320 px no hay desplazamiento horizontal.

Resultado: Correcto

## Resultado global

8/12/2026 - Navegador firefox - Todos los resultados fueron correctos
