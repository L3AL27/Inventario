<?php
require 'includes/database.php';
$db = conectarDB();
$query = "SELECT * FROM productos";
$resultado = mysqli_query($db,$query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Inventario</title>
<link rel="stylesheet" href="build/css/style.css">
</head>
<body>
<h1>Inventario</h1>
<a href="crear.php">Nuevo Producto</a>
<table>
<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
<?php while($p = mysqli_fetch_assoc($resultado)): ?>
<tr>
<td><?php echo $p['id']; ?></td>
<td><?php echo $p['nombre']; ?></td>
<td><?php echo $p['precio']; ?></td>
<td><?php echo $p['stock']; ?></td>
<td>
<a href="editar.php?id=<?php echo $p['id']; ?>">Editar</a>
<a href="eliminar.php?id=<?php echo $p['id']; ?>">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
