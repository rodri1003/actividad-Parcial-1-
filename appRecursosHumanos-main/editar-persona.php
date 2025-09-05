<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }

include_once('./conf/conf.php');

$id  = intval($_GET['id'] ?? 0);
$err = $_GET['error'] ?? "";

$p = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM persona WHERE id=$id"));
if (!$p) { header('Location: personal.php'); exit; }

if ($err === "dui") {
  echo "<script>alert('Ese DUI ya pertenece a otra persona.');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Persona</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.contenido{margin:40px;max-width:900px}</style>
</head>
<body>
<?php include_once('nav.php'); ?>
<div class="contenido">
  <h3>Editar Persona</h3>

  <!-- IMPORTANTE: enctype para poder leer $_FILES -->
  <form action="crud-personas.php" method="POST" enctype="multipart/form-data" class="p-3 border rounded bg-light">
    <input type="hidden" name="bandera" value="2">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">

    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" required value="<?= htmlspecialchars($p['nombre']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Teléfono</label>
        <input name="telefono" class="form-control" value="<?= htmlspecialchars($p['telefono']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">DUI</label>
        <input name="dui" class="form-control" required value="<?= htmlspecialchars($p['dui']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Fecha de Nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($p['fecha_nacimiento']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Estado Civil</label>
        <select name="estado_civil" class="form-select">
          <?php foreach (['Soltero','Casado','Divorciado','Viudo'] as $o) {
            $sel = ($p['estado_civil'] === $o) ? 'selected' : '';
            echo "<option value=\"$o\" $sel>$o</option>";
          } ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Departamento</label>
        <input name="departamento" class="form-control" value="<?= htmlspecialchars($p['departamento']) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Distrito</label>
        <input name="distrito" class="form-control" value="<?= htmlspecialchars($p['distrito']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Colonia</label>
        <input name="colonia" class="form-control" value="<?= htmlspecialchars($p['colonia']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Calle</label>
        <input name="calle" class="form-control" value="<?= htmlspecialchars($p['calle']) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Casa</label>
        <input name="casa" class="form-control" value="<?= htmlspecialchars($p['casa']) ?>">
      </div>

      <div class="col-md-12">
        <label class="form-label">Fotografía</label>
        <input type="file" name="imagen" class="form-control">
        <small class="text-muted">
          Actualmente guardado: <?= htmlspecialchars($p['imagen_ruta'] ?: 'Ninguno') ?><br>
          Solo se guardará el nombre del archivo, no la imagen real.
        </small>
      </div>
    </div>

    <div class="mt-3">
      <button class="btn btn-primary">Guardar cambios</button>
      <a class="btn btn-secondary" href="personal.php">Volver</a>
    </div>
  </form>
</div>
</body>
</html>

