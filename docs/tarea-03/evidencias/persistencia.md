# Evidencia de persistencia

Comprobación de que la sesión creada con el formulario sigue en MySQL después
de reiniciar los servicios.

- Fecha: 07/12/2026
- Rama: `t3-crear-sesion` (commit `863ca0a` al hacer la prueba)
- Orden de reinicio: `docker compose stop` y `docker compose start`
  (nunca `down -v`, que borraría los datos de Attendize).

## 1. Antes de reiniciar

```bash
docker compose exec db mysql -uattendize -pattendize attendize -e "SELECT id, account_id, event_id, title, room, capacity FROM event_sessions;"
```

```
+----+------------+----------+-----------------------------+--------+----------+
| id | account_id | event_id | title                       | room   | capacity |
+----+------------+----------+----------------------------+--------+----------+
|  1 |          1 |        1 | Actividad web en la práctica | Aula 3 |      25 |
+----+------------+----------+-----------------------------+--------+----------+
```

## 2. Reinicio

```bash
docker compose stop
docker compose start
```

Los siete contenedores se detuvieron y se volvieron a arrancar sin errores.

## 3. Después de reiniciar

La misma consulta devuelve exactamente la misma fila:

```
+----+------------+----------+-----------------------------+--------+----------+
| id | account_id | event_id | title                       | room   | capacity |
+----+------------+----------+----------------------------+--------+----------+
|  1 |          1 |        1 | Actividad web en la práctica | Aula 3 |      25 |
+----+------------+----------+-----------------------------+--------+----------+
```

## Resultado

La sesión se conserva tras el reinicio. `account_id` (1) y `event_id` (1) los
asignó el servidor a partir del usuario autenticado y de la ruta, no el
navegador.

## Nota

Después de esta prueba se cambiaron a mano, con un `UPDATE` sobre la fila 1,
el título y la sala por datos más legibles para las capturas de pantalla. Ese
cambio no forma parte de esta evidencia ni sustituye a la captura del caso
correcto, que se obtiene creando la sesión desde el formulario.