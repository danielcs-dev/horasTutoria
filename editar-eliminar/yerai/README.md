# Historia #8 — Editar o eliminar un horario
## Parte 4 — Yerai (#20): pruebas y documentación

Este documento recoge las pruebas que debe realizarse al integrar las partes de Zakaria (#17), Dani (#18) y Carlos (#19).

> Importante: estas pruebas deben ejecutarse con el proyecto integrado en XAMPP. No se incluyen capturas ficticias ni resultados inventados. Añade las capturas reales en la carpeta `capturas/` y actualiza la columna **Resultado** después de probar.

## Requisitos previos

1. Tener integradas las carpetas `zakaria`, `dani` y `carlos`.
2. Revisar que los enlaces, formularios y rutas entre vista y controlador coinciden.
3. Iniciar Apache desde XAMPP.
4. Abrir el proyecto desde `http://localhost/` usando la ruta local correspondiente.

## Tabla de pruebas

| Nº | Caso de prueba | Pasos | Resultado esperado | Resultado real |
|---|---|---|---|---|
| 1 | Mostrar botones | Abrir la lista de horarios | Cada horario muestra Editar y Eliminar | Pendiente |
| 2 | Entrar en edición | Pulsar Editar en un horario | El formulario muestra los datos de ese horario | Pendiente |
| 3 | Cancelar edición | Entrar en edición y pulsar Cancelar | Se vuelve a la lista sin modificar el horario | Pendiente |
| 4 | Guardar edición válida | Cambiar día u horas y guardar | Se actualiza el horario y aparece el mensaje de éxito | Pendiente |
| 5 | Validación al editar | Intentar guardar datos vacíos o inválidos | Se muestra un error y no se actualiza el horario | Pendiente |
| 6 | Confirmar borrado | Pulsar Eliminar y aceptar el `confirm()` | El horario desaparece de la lista | Pendiente |
| 7 | Cancelar borrado | Pulsar Eliminar y cancelar el `confirm()` | El horario permanece en la lista | Pendiente |
| 8 | ID inexistente | Probar un enlace de edición con un ID que no exista | Se muestra el aviso correspondiente sin romper la página | Pendiente |

## Capturas que hay que añadir

Guarda las capturas reales dentro de `capturas/` y referencia sus nombres aquí:

- `01-lista-botones.png` — lista mostrando Editar y Eliminar.
- `02-formulario-edicion.png` — formulario rellenado al editar.
- `03-edicion-guardada.png` — mensaje de edición correcta.
- `04-confirmacion-borrado.png` — cuadro de confirmación del navegador.
- `05-horario-eliminado.png` — lista después de borrar.

## Incidencias

Anota aquí cualquier error encontrado durante las pruebas y cómo se resolvió:

- Pendiente de pruebas.

## Conclusión

Completa este apartado después de ejecutar todos los casos: indica cuáles han pasado, cuáles han fallado y si la historia #8 queda lista para entregar.

