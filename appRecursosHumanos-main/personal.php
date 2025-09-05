<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
include_once('./conf/conf.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Personal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.contenido{margin:40px}</style>
</head>
<body>
<?php include_once('nav.php'); ?>
<div class="contenido">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Listado de Personal</h3>
    <a href="agregar-persona.php" class="btn btn-success">Nueva Persona</a>
  </div>
  <table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>#</th><th>Avatar</th><th>Nombre</th><th>DUI</th><th>Teléfono</th><th>Fecha Registro</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
    <?php
      $i=1;
      $rs=mysqli_query($con,"SELECT id,nombre,dui,telefono,fecha_registro FROM persona ORDER BY id DESC");
      $avatar='data:image/svg+xml;utf8,'.urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"><circle cx="25" cy="25" r="25" fill="#e5e7eb"/><circle cx="25" cy="18" r="10" fill="#9ca3af"/><rect x="10" y="30" width="30" height="15" rx="8" fill="#9ca3af"/></svg>');
      while($row=mysqli_fetch_assoc($rs)){
        echo "<tr>";
        echo "<td>".($i++)."</td>";
        echo "<td><img src='$avatar' width='50' height='50' alt='avatar'></td>";
        echo "<td>".htmlspecialchars($row['nombre'])."</td>";
        echo "<td>".htmlspecialchars($row['dui'])."</td>";
        echo "<td>".htmlspecialchars($row['telefono'])."</td>";
        echo "<td>".htmlspecialchars($row['fecha_registro'])."</td>";
        echo "<td>
          <a class='btn btn-primary btn-sm' href='editar-persona.php?id=".$row['id']."'>Editar</a>
          <form action='crud-personas.php' method='POST' style='display:inline-block' onsubmit=\"return confirm('¿Eliminar registro?');\">
            <input type='hidden' name='bandera' value='3'>
            <input type='hidden' name='id' value='".$row['id']."'>
            <button class='btn btn-danger btn-sm' type='submit'>Eliminar</button>
          </form>
        </td>";
        echo "</tr>";
      }
    ?>
    </tbody>
  </table>
</div>
</body>
</html>
