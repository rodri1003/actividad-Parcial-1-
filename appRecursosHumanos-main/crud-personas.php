<?php
include_once('./conf/conf.php');

function esc($con, $v){ return mysqli_real_escape_string($con, $v ?? ''); }
// Devuelve solo el nombre seguro del archivo (sin ruta)
function nombreArchivoSeguro($filesField){
  if (!isset($_FILES[$filesField]) || empty($_FILES[$filesField]['name'])) return '';
  return basename($_FILES[$filesField]['name']);
}

$bandera = intval($_POST['bandera'] ?? 0);

if ($bandera === 1) {
  // INSERT
  $nombre   = esc($con, $_POST['nombre']);
  $telefono = esc($con, $_POST['telefono']);
  $dui      = esc($con, $_POST['dui']);
  $fnac     = esc($con, $_POST['fecha_nacimiento']);
  $dep      = esc($con, $_POST['departamento']);
  $dist     = esc($con, $_POST['distrito']);
  $colonia  = esc($con, $_POST['colonia']);
  $calle    = esc($con, $_POST['calle']);
  $casa     = esc($con, $_POST['casa']);
  $ecivil   = esc($con, $_POST['estado_civil']);

  // Solo guardamos el NOMBRE del archivo seleccionado (no se sube)
  $img = nombreArchivoSeguro('imagen');

  // DUI único
  $q = mysqli_query($con, "SELECT id FROM persona WHERE dui='$dui' LIMIT 1");
  if (mysqli_num_rows($q) >= 1) {
    // No incluimos la imagen en el repoblar (los <input type="file"> no se pueden repoblar)
    $params = http_build_query([
      'error' => 'dui',
      'nombre' => $nombre,
      'telefono' => $telefono,
      'dui' => $dui,
      'fecha_nacimiento' => $fnac,
      'departamento' => $dep,
      'distrito' => $dist,
      'colonia' => $colonia,
      'calle' => $calle,
      'casa' => $casa,
      'estado_civil' => $ecivil
    ]);
    header("Location: agregar-persona.php?$params"); exit;
  }

  $sql = "INSERT INTO persona
          (nombre, telefono, dui, fecha_nacimiento, departamento, distrito, colonia, calle, casa, estado_civil, imagen_ruta)
          VALUES
          ('$nombre', '$telefono', '$dui', ".($fnac ? "'$fnac'" : "NULL").",
           '$dep', '$dist', '$colonia', '$calle', '$casa', '$ecivil', '$img')";
  mysqli_query($con, $sql);
  header('Location: personal.php'); exit;

} elseif ($bandera === 2) {
  // UPDATE
  $id       = intval($_POST['id']);
  $nombre   = esc($con, $_POST['nombre']);
  $telefono = esc($con, $_POST['telefono']);
  $dui      = esc($con, $_POST['dui']);
  $fnac     = esc($con, $_POST['fecha_nacimiento']);
  $dep      = esc($con, $_POST['departamento']);
  $dist     = esc($con, $_POST['distrito']);
  $colonia  = esc($con, $_POST['colonia']);
  $calle    = esc($con, $_POST['calle']);
  $casa     = esc($con, $_POST['casa']);
  $ecivil   = esc($con, $_POST['estado_civil']);

  // Traer DUI e imagen actual
  $cur = mysqli_query($con, "SELECT dui, imagen_ruta FROM persona WHERE id=$id");
  $row = mysqli_fetch_assoc($cur);
  if (!$row) { header('Location: personal.php'); exit; }

  // Si cambió DUI, validar duplicado
  if ($row['dui'] !== $dui) {
    $q = mysqli_query($con, "SELECT id FROM persona WHERE dui='$dui' AND id<>$id LIMIT 1");
    if (mysqli_num_rows($q) >= 1) {
      header("Location: editar-persona.php?error=dui&id=".$id); exit;
    }
  }

  // Imagen: conservar anterior si no se elige nueva
  $prevImg = $row['imagen_ruta'] ?? '';
  $imgNew  = nombreArchivoSeguro('imagen');
  $img     = $imgNew !== '' ? $imgNew : $prevImg;

  $sql = "UPDATE persona SET
          nombre='$nombre',
          telefono='$telefono',
          dui='$dui',
          fecha_nacimiento=".($fnac ? "'$fnac'" : "NULL").",
          departamento='$dep',
          distrito='$dist',
          colonia='$colonia',
          calle='$calle',
          casa='$casa',
          estado_civil='$ecivil',
          imagen_ruta='$img'
          WHERE id=$id";
  mysqli_query($con, $sql);
  header('Location: personal.php'); exit;

} elseif ($bandera === 3) {
  // DELETE
  $id = intval($_POST['id']);
  mysqli_query($con, "DELETE FROM persona WHERE id=$id");
  header('Location: personal.php'); exit;
}
