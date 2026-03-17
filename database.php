<?php
function conectarDB() {
    $db = new mysqli('localhost', 'root', '', 'inventario_tienda');
    if($db->connect_error){
        echo "Error de conexión";
        exit;
    }
    return $db;
}
?>
