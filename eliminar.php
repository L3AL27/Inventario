<?php
require 'includes/database.php';
$db = conectarDB();
$id=$_GET['id'];
mysqli_query($db,"DELETE FROM productos WHERE id=$id");
header('Location:index.php');
?>
