<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Gestion de Usuarios</title>
</head>
<body>
  <h1>Gestion de Usuarios</h1>
  
  <?php
  // Verificamos si alguien le dio clic a "Editar" para llenar los campos
  $id_edit = '';
  $nombre_edit = '';
  $email_edit = '';
  $texto_boton = 'Agregar Usuario';
  $accion_form = 'index.php';

  if(isset($_GET['editar_id'])){
      $id_edit = $_GET['editar_id'];
      $nombre_edit = $_GET['nom'];
      $email_edit = $_GET['ema'];
      $texto_boton = 'Actualizar Usuario';
      $accion_form = 'editar.php'; // Al editar, mandamos los datos a editar.php
  }
  ?>

  <form action="<?php echo $accion_form; ?>" method="POST">
    <input type="hidden" name="id" value="<?php echo $id_edit; ?>">
    
    <input type="text" name="nombre" placeholder="Nombre" value="<?php echo $nombre_edit; ?>" required>
    <input type="email" name="email" placeholder="Correo Electronico" value="<?php echo $email_edit; ?>" required>
    
    <button type="submit"><?php echo $texto_boton; ?></button>
    
    <?php if($id_edit): ?>
        <a href="index.php">Cancelar</a>
    <?php endif; ?>
  </form>

  <h2>Lista de Usuarios</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>

    <?php foreach($usuarios as $usuario){ ?>
    <tr>
      <td> <?php echo $usuario['id'] ?> </td>
      <td> <?php echo $usuario['nombre'] ?> </td>
      <td> <?php echo $usuario['email'] ?> </td>
      <td>
        <a href="index.php?editar_id=<?php echo $usuario['id'] ?>&nom=<?php echo $usuario['nombre'] ?>&ema=<?php echo $usuario['email'] ?>">Editar</a>
        
        <a href="eliminar.php?id=<?php echo $usuario['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>