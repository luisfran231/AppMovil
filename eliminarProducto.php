<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $sku = $_POST["Sku"];
    $borrar = "DELETE FROM productos WHERE Sku = '".$sku."'";
    $resul = $mysql->query($borrar);
    if($mysql->affected_rows > 0){
        if($resul == true){
            echo "Producto Eliminado";
        }
    }
    else{
        echo "Error al borrar, el producto no existe";
    }
    $mysql->close();
}
?>