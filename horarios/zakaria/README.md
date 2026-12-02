# Horas de Tutoría – Publicar horarios (versión final)

Proyecto en PHP donde el profesor publica sus horas libres de tutoría. Los horarios se guardan en memoria (sesión), por lo que no necesita base de datos.

## Cómo ejecutarlo (XAMPP)

1. Arranca **Apache** desde el panel de XAMPP.
2. Copia esta carpeta (`zakaria`) dentro de `C:\xampp\htdocs\`.
3. Abre `http://localhost/zakaria/index.php`.

## Estructura

| Carpeta / archivo | Contenido |
|---|---|
| `controlador/horarios.php` | Valida los datos y guarda los horarios en la sesión |
| `vista/horarios.php` | Formulario de horarios y lista de horarios publicados |
| `css/estilos.css` | Estilos |
| `index.php` | Redirige al controlador |

## Pruebas de publicación (tarea #16)

Marca la columna **Resultado** con ✅ o ❌ al probar cada caso y guarda una captura en la carpeta `capturas/`.

| Nº | Caso | Datos de prueba | Resultado esperado | Resultado |
|---|---|---|---|---|
| 1 | Lista vacía al entrar | Abrir la página por primera vez | "Todavía no has publicado ningún horario." | |
| 2 | Campos vacíos | Pulsar "Publicar horario" sin rellenar nada | El navegador avisa de que el campo es obligatorio | |
| 3 | Publicación correcta | Lunes, 10:00 – 11:00 | Mensaje verde "Horario publicado correctamente." y el horario aparece en la lista | |
| 4 | Hora de fin anterior | Martes, inicio 11:00, fin 10:00 | "La hora de fin debe ser posterior a la hora de inicio." | |
| 5 | Hora de fin igual a la de inicio | Martes, inicio 10:00, fin 10:00 | "La hora de fin debe ser posterior a la hora de inicio." | |
| 6 | Horario repetido | Publicar otra vez Lunes, 10:00 – 11:00 | "Ese horario ya está publicado." | |
| 7 | Orden de la lista | Publicar Miércoles 09:00 – 10:00 y Lunes 12:00 – 13:00 | La lista sale ordenada por día y hora: Lunes 10:00, Lunes 12:00, Miércoles 09:00 | |
| 8 | Recargar la página | Pulsar F5 tras publicar un horario | No se duplica el horario | |
| 9 | Persistencia en memoria | Cerrar el navegador y volver a abrir la página | La lista vuelve a estar vacía (se guarda solo en la sesión) | |

## Autores

- Dani: diseño del formulario de horarios (#13)
- Carlos: guardar horarios en memoria (#14)
- Yerai: mostrar la lista de horarios publicados (#15)
- Zakaria: pruebas de publicación y versión final (#16)
