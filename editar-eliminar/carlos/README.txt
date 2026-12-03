# Parte 3 — Carlos (#19): borrado con confirmación

Esta entrega añade el borrado de un horario guardado en la sesión y la confirmación previa con `confirm()` de JavaScript.

## Archivos

- `controlador/eliminar_horario.php`: recibe el ID por POST, busca el horario en `$_SESSION['horarios']`, lo elimina y vuelve a la vista.
- `vista/boton_eliminar.php`: formulario que debes colocar dentro del `foreach` que muestra cada horario.

## Importante: integrar con la parte de Dani

Esta entrega se ha preparado con estas suposiciones:
- La sesión contiene los horarios en `$_SESSION['horarios']`.
- Cada horario contiene un campo `id` (el controlador también reconoce `id_horario`).
- La vista de horarios está en `../vista/horarios.php` respecto al controlador.


