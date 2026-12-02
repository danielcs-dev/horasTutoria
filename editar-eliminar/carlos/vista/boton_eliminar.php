<!-- Parte 3 - Carlos (#19): botón de eliminar para cada horario.
     Coloca este formulario dentro del foreach que muestra cada horario.
     Si tu controlador usa otra ruta, cambia el valor de action. -->
<form action="../controlador/eliminar_horario.php"
      method="POST"
      onsubmit="return confirm('¿Seguro que quieres eliminar este horario?');"
      class="form-eliminar">
    <input type="hidden" name="id"
           value="<?= htmlspecialchars((string) $horario['id'], ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit" class="btn-eliminar">Eliminar</button>
</form>
