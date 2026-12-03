# Horas de Tutoría – Login y registro (versión final)

Proyecto en PHP (MVC sencillo) con login y registro de usuarios.

## Cómo ejecutarlo (XAMPP)

1. Arranca **Apache** y **MySQL** desde el panel de XAMPP.
2. Copia esta carpeta (`login`) dentro de `C:\xampp\htdocs\`.
3. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`) → **Importar** → elige `horastutoria.sql`.
4. Revisa los datos de conexión en `modelo/conexion.php` (usuario y contraseña de tu MySQL).
5. Abre `http://localhost/login/index.php`.

## Estructura

| Carpeta / archivo | Contenido |
|---|---|
| `controlador/` | Lógica de login y registro (con validación en PHP) |
| `modelo/` | Conexión a la base de datos y consultas de usuarios |
| `vista/` | Formularios de login y registro, con mensajes de error/éxito |
| `css/estilos.css` | Estilos |
| `horastutoria.sql` | Base de datos |

## Pruebas del flujo de login (tarea #12)

Marca la columna **Resultado** con ✅ o ❌ al probar cada caso y guarda una captura en la carpeta `capturas/`.

| Nº | Caso | Datos de prueba | Resultado esperado | Resultado |
|---|---|---|---|---|
| 1 | Campos vacíos en login | Email y contraseña vacíos | El navegador avisa de que el campo es obligatorio | |
| 2 | Correo con formato incorrecto | `a@b` y cualquier contraseña | "El correo electrónico no es válido." | |
| 3 | Correo no registrado | `noexiste@centro.com` y `123456` | "El email o la contraseña no son correctos." | |
| 4 | Contraseña incorrecta | Un correo registrado y una contraseña errónea | "El email o la contraseña no son correctos." | |
| 5 | Login correcto | Correo y contraseña de un usuario registrado | "¡Bienvenido, *nombre*!" y "Has iniciado sesión correctamente." | |
| 6 | Registro con DNI inválido | DNI `123` | "El DNI no es válido. Debe tener 8 números y una letra." | |
| 7 | Registro con contraseña corta | Contraseña `123` | "La contraseña debe tener al menos 6 caracteres." | |
| 8 | Registro con correo repetido | Un correo ya registrado | "Ese email ya está registrado." | |
| 9 | Registro correcto | Todos los datos válidos | Redirige al login con mensaje verde: "Cuenta creada correctamente. Ya puedes iniciar sesión." | |
| 10 | Base de datos apagada | Parar MySQL en XAMPP e intentar entrar | "No se ha podido conectar con la base de datos." | |

## Autores

- Zakaria: diseño HTML/CSS (#9)
- Dani: validación de campos con PHP (#22)
- Carlos: mensajes de error/éxito (#11)
- Yerai: pruebas del flujo de login y versión final (#12)
