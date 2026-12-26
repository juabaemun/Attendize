# Tarea 4 · Requisitos actualizados

## RF03 · Crear una sesión del programa

- Issue original: #1 (resuelta en la PR #3)
- Cambio: #4
- Usuario: organizador autenticado con su usuario de Attendize.

El organizador crea una sesión (título, descripción opcional, inicio, fin, sala y aforo) en un evento de su cuenta. **Desde la Tarea 4, la sala no puede estar ocupada por otra sesión del mismo evento en un horario que se solape.**

## Criterios que se mantienen (Tarea 3)

- **Caso correcto (CA-01.1):** con datos válidos la sesión se crea y se conserva tras parar y arrancar los contenedores.
- **Datos inválidos (CA-01.2):** con campos obligatorios vacíos, fin no posterior al inicio o aforo fuera de 1 a 5000, no se crea ninguna fila y se muestra el mensaje junto a cada campo sin perder lo escrito.
- **Sin sesión iniciada (CA-01.3, CA-10.2, CA-09.3):** el visitante es redirigido a `/login` y no se crea nada.
- **Otra cuenta (CA-10.1, CA-03.2):** se responde 404 y no se crea nada.
- **Cuenta y evento desde el servidor:** `account_id` y `event_id` enviados por el navegador se ignoran.
- **Interfaz:** el formulario se usa solo con teclado, con foco visible, y en móvil (320 px) sin desplazamiento horizontal.
- **Calidad:** `php artisan test` en verde sin pruebas incompletas y `npm run types` sin errores.

## Criterios nuevos (Tarea 4)

Sesión existente: Aula 1 de 10:00 a 11:00.

| Criterio | Caso | Resultado esperado |
|---|---|---|
| CA-T4.1 | Aula 1, 10:30–11:30 | Se rechaza |
| CA-T4.2 | Aula 1, 09:00–12:00 | Se rechaza |
| CA-T4.3 | Aula 1, 11:00–12:00 | Se guarda |
| CA-T4.4 | Aula 2, 10:00–11:00 | Se guarda |
| CA-T4.5 | Aula 1, 10:00–11:00 en otro evento | Se guarda |

- **CA-T4.6:** al rechazar, el error aparece junto al campo *Sala*, no se guarda nada y se conserva lo escrito.
- **CA-T4.7:** la comprobación se hace en el servidor y solo consulta sesiones de la propia cuenta.
