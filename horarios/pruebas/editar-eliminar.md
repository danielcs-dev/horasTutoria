# Pruebas de edición y borrado de horarios (tarea #20)

Entrar como **profesor**, publicar al menos un horario y probar cada caso. Marca la columna **Resultado** con ✅ o ❌ y guarda una captura de cada caso.

| Nº | Caso | Pasos | Resultado esperado | Resultado |
|---|---|---|---|---|
| 1 | Abrir la edición | Pulsar "Editar" en un horario | El formulario se rellena con los datos del horario y aparece "Editar horario" y "Guardar cambios" | |
| 2 | Guardar cambios | Cambiar el título y pulsar "Guardar cambios" | Mensaje "Horario actualizado correctamente." y la lista muestra el nuevo título | |
| 3 | Cancelar la edición | Pulsar "Editar" y después "Cancelar edición" | El formulario vuelve a estar vacío y el horario no cambia | |
| 4 | Aviso al borrar | Pulsar "Borrar" en un horario | Aparece el aviso "¿Seguro que quieres borrar este horario?" | |
| 5 | Cancelar el borrado | Pulsar "Borrar" y elegir "Cancelar" en el aviso | El horario sigue en la lista | |
| 6 | Confirmar el borrado | Pulsar "Borrar" y elegir "Aceptar" en el aviso | Mensaje "Horario eliminado." y el horario desaparece de la lista | |
| 7 | Editar un horario ajeno | Con otro profesor, abrir `horarios.php?editar=` con el id de un horario que no es suyo | El formulario no se rellena con los datos del otro profesor | |

## Autores

- Zakaria: botones editar/eliminar (#17)
- Dani: edición (#18)
- Carlos: borrado con confirmación (#19)
- Yerai: pruebas (#20)
