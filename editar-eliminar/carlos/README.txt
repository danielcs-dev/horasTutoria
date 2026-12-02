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

Como no se han proporcionado los archivos reales de Dani, comprueba esos nombres antes de subirlo:

1. Copia `controlador/eliminar_horario.php` a la carpeta `controlador/` de la parte integrada.
2. Abre la vista de Dani y coloca el contenido de `vista/boton_eliminar.php` dentro del bucle que muestra cada horario.
3. Si el identificador de cada horario no se llama `id`, cambia `$horario['id']` por el nombre correcto.
4. Si la ruta de la vista o del controlador es distinta, ajusta el `action` y la redirección.
5. Comprueba en XAMPP que al pulsar Eliminar aparece la confirmación; al aceptar se elimina el horario y al cancelar no se modifica nada.

El mensaje de resultado se guarda en `$_SESSION['mensaje']` y el tipo en `$_SESSION['tipo_mensaje']`. Si la vista de Dani todavía no los muestra, puedes añadir allí la visualización de esos mensajes.
