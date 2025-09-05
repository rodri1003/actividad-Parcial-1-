<?php 
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
include_once('./conf/conf.php');

$err = $_GET['error'] ?? "";
$nombre   = $_GET['nombre'] ?? "";
$telefono = $_GET['telefono'] ?? "";
$dui      = $_GET['dui'] ?? "";
$fnac     = $_GET['fecha_nacimiento'] ?? "";
$dep      = $_GET['departamento'] ?? "";
$dist     = $_GET['distrito'] ?? "";
$colonia  = $_GET['colonia'] ?? "";
$calle    = $_GET['calle'] ?? "";
$casa     = $_GET['casa'] ?? "";
$ecivil   = $_GET['estado_civil'] ?? "Soltero";

// Nota: por seguridad del navegador, el <input type="file"> NO puede repoblarse automáticamente.
// Por eso ya no usamos $_GET['imagen_ruta'] aquí.
if ($err === "dui") {
  echo "<script>alert('El DUI ya está registrado.');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Persona</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.contenido{margin:40px;max-width:900px}</style>
</head>
<body>
<?php include_once('nav.php'); ?>
<div class="contenido">
  <h3>Registrar Persona</h3>

  <!-- Importante: enctype para poder leer $_FILES en crud-personas.php -->
  <form action="crud-personas.php" method="POST" enctype="multipart/form-data" class="p-3 border rounded bg-light">
    <input type="hidden" name="bandera" value="1">

    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" required value="<?= htmlspecialchars($nombre) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Teléfono</label>
        <input name="telefono" class="form-control" value="<?= htmlspecialchars($telefono) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">DUI</label>
        <input name="dui" class="form-control" required placeholder="00000000-0" value="<?= htmlspecialchars($dui) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Fecha de Nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($fnac) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Estado Civil</label>
        <select name="estado_civil" class="form-select">
          <?php foreach(['Soltero','Casado','Divorciado','Viudo'] as $o){
            $sel = ($ecivil === $o) ? 'selected' : '';
            echo "<option value=\"$o\" $sel>$o</option>";
          } ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Departamento</label>
        <input name="departamento" class="form-control" value="<?= htmlspecialchars($dep) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Distrito</label>
        <input name="distrito" class="form-control" value="<?= htmlspecialchars($dist) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Colonia</label>
        <input name="colonia" class="form-control" value="<?= htmlspecialchars($colonia) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Calle</label>
        <input name="calle" class="form-control" value="<?= htmlspecialchars($calle) ?>">
      </div>

      <div class="col-md-4">
        <label class="form-label">Casa</label>
        <input name="casa" class="form-control" value="<?= htmlspecialchars($casa) ?>">
      </div>

      <div class="col-md-12">
        <label class="form-label">Fotografía</label>
        <input type="file" name="imagen" class="form-control">
        <small class="text-muted">Solo se guardará el <b>nombre del archivo</b>, no la imagen real.</small>
      </div>
    </div>

    <div class="mt-3">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="personal.php">Volver</a>
    </div>
  </form>
</div>
</body>
</html>
