<?php
require 'includes/database.php';
$db = conectarDB();
$id = $_GET['id'];
$res = mysqli_query($db,"SELECT * FROM productos WHERE id=$id");
$producto = mysqli_fetch_assoc($res);
if($_SERVER['REQUEST_METHOD']=='POST'){
$query = "UPDATE productos SET
nombre='{$_POST['nombre']}',
categoria='{$_POST['categoria']}',
precio='{$_POST['precio']}',
stock='{$_POST['stock']}',
marca='{$_POST['marca']}',
codigo_barras='{$_POST['codigo_barras']}',
proveedor='{$_POST['proveedor']}',
fecha_ingreso='{$_POST['fecha_ingreso']}',
descripcion='{$_POST['descripcion']}',
estado='{$_POST['estado']}'
WHERE id=$id";
mysqli_query($db,$query);
header('Location:index.php');
}
?>
<form method="POST">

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
