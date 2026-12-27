# Tarea 4 · Evidencias

## Enlaces

- Issue del cambio: https://github.com/juabaemun/Attendize/issues/4
- Pull Requests de la tarea: https://github.com/juabaemun/Attendize/pulls?q=is%3Apr+base%3Atarea-04-modernizacion
- Análisis: [01-analisis-cambio.md](01-analisis-cambio.md)
- Requisitos: [02-requisitos-actualizados.md](02-requisitos-actualizados.md)
- Pruebas: [03-pruebas-regresion.md](03-pruebas-regresion.md)
- API: [sesiones-publicadas.md](../api/sesiones-publicadas.md)

## Integraciones en `tarea-04-modernizacion`

| Bloque | Rama | Commit tras el merge |
|---|---|---|
| T4-1 Regla de solapes | `t4-solapes` | `86f231a` |
| T4-2 Publicar y retirar | `t4-publicacion` | `8f422b3` |
| T4-3 API REST | `t4-api` | `46e8a5b` |
| T4-4 y T4-5 Programa y pruebas | `t4-programa` | `8097a89` |

## Capturas

### Núcleo
![Publicar una sesión](img/01-publicar.png)
![Respuesta de la API](img/03-api.png)
![Programa público](img/04-programa.png)
![Programa sin sesiones](img/05-sin-sesiones.png)

### Cambio
![Error de sala ocupada](img/02-solape.png)

### Móvil (375 px)
![Programa en móvil](img/06-movil.png)

### Errores y permisos
![Error con Reintentar](img/07-error.png)
![404 al acceder a un evento de otra cuenta](img/08-permisos-404.png)

### Persistencia
![Sesiones tras docker compose stop y start](img/09-persistencia.png)
