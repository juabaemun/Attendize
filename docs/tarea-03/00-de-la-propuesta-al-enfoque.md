# De la propuesta al enfoque de la Tarea 3

## 1. Qué habría modificado en Attendize según la Tarea 2

En la Tarea 2 se propuso modernizar el recorrido «el organizador crea un evento
con entrada gratuita y cupo, el asistente se inscribe y el organizador
consulta la lista» (RF-01 a RF-10). Se reemplazarían las vistas Blade de Attendize
v2.8.0 por pantallas React con TypeScript e Inertia.js sobre Laravel y MySQL,
conservando el esquema de datos (events, tickets, attendees, orders y
ticket_order). Se justificaba con dos suposiciones aún sin comprobar: que el
formulario de inscripción resulta largo en móvil y que una interfaz React con
validación reducirá los errores.

## 2. Qué cambia con el enfoque de esta tarea

- Ventaja: Attendize no se toca. No se arrieagan sus datos ni sus dependencias
  antiguas (mis riesgos R1 y R2). El propio R1 preveía «limitar el alcance a
  módulos nuevos desacoplados», que es lo que hace Moderniza.
- Inconveniente: hay dos aplicaciones sobre una misma base de datos y cada una
  tiene su inicio de sesión. Una persona debe identificarse dos veces y
  cualquier cambio de esquema hay que coordinarlo.

## 3. Relación con mis requisitos y alcance pendiente

«Crear sesión» no figura como requisito en la Tarea 2: es una ampliación del
programa del evento. Sigue el patrón de RF-01 (formulario validado en
servidor, CA-01.1 a CA-01.3) y de RF-10 (solo usuarios autenticados y solo su
cuenta, CA-10.1 y CA-10.2).

Queda para más adelante: crear y editar eventos (RF-01, RF-03), la entrada
con cupo (RF-02), el listado y el detalle públicos (RF-04, RF-05), la
inscripción con control de cupo y duplicados y su confirmación (RF-06 a
RF-08), la lista paginada de asistentes (RF-09) y, si hay tiempo, RF-11 y
RF-12.

## 4. Un problema real para TechFest: reglas ocultas en el sistema antiguo

En la Tarea 2 se indicaba que las credenciales «no se migran; las gestiona
Laravel tal como están». Al probar el acceso con los usuarios de Attendize,
Laravel 13 lanzó «This password does not use the Bcrypt algorithm»: Attendize
guardó los hashes con el prefijo `$2a$` y Laravel 13 solo acepta `$2y$`.
En el entorno de pruebas se resolvió restableciendo la contraseña de dos
cuentas ficticias.

En TechFest, con organizadores reales, no sería viable: no es viable pedir a
todos que cambien su contraseña ni forzar un fallo de acceso. Habría que
planificar cómo aceptar los hashes antiguos y actualizarlos de forma
transparente, y probarlo antes con una copia de los datos. Es un ejemplo de
una regla que solo estaba en el comportamiento del código antiguo y que mi
documentación no recogía.