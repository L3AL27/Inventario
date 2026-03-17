<?php
require 'includes/database.php';
$db = conectarDB();
if($_SERVER['REQUEST_METHOD']=='POST'){
$query = "INSERT INTO productos(nombre,categoria,precio,stock,marca,codigo_barras,proveedor,fecha_ingreso,descripcion,estado)
VALUES('{$_POST['nombre']}','{$_POST['categoria']}','{$_POST['precio']}','{$_POST['stock']}','{$_POST['marca']}','{$_POST['codigo_barras']}','{$_POST['proveedor']}','{$_POST['fecha_ingreso']}','{$_POST['descripcion']}','{$_POST['estado']}')";
mysqli_query($db,$query);
header('Location:index.php');
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="build/js/validations.js"></script>
</head>
<body>
<h1>Crear Producto</h1>
<form method="POST" onsubmit="return validarFormulario()">

<input name="nombre" placeholder="Nombre" value="<?php echo $producto['nombre'] ?? ''; ?>">
<input name="categoria" placeholder="Categoria" value="<?php echo $producto['categoria'] ?? ''; ?>">
<input name="precio" type="number" placeholder="Precio" value="<?php echo $producto['precio'] ?? ''; ?>">
<input name="stock" type="number" placeholder="Stock" value="<?php echo $producto['stock'] ?? ''; ?>">
<input name="marca" placeholder="Marca" value="<?php echo $producto['marca'] ?? ''; ?>">
<input name="codigo_barras" placeholder="Codigo Barras" value="<?php echo $producto['codigo_barras'] ?? ''; ?>">
<input name="proveedor" placeholder="Proveedor" value="<?php echo $producto['proveedor'] ?? ''; ?>">
<input name="fecha_ingreso" type="date" value="<?php echo $producto['fecha_ingreso'] ?? ''; ?>">
<textarea name="descripcion" placeholder="Descripcion"><?php echo $producto['descripcion'] ?? ''; ?></textarea>
<input name="estado" placeholder="Estado" value="<?php echo $producto['estado'] ?? ''; ?>">

<input type="submit">
</form>
</body>
</html>
