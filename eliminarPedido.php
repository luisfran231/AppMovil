<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $id_pedido = $_POST["id_pedido"];
    $borrar = "DELETE FROM pedidos WHERE id_pedido = '".$id_pedido."'";
    $resul = $mysql->query($borrar);
    if($mysql->affected_rows > 0){
        if($resul == true){
            echo "Pedido Eliminado";
        }
    }
    else{
        echo "Error al borrar, el pedido no existe";
    }
    $mysql->close();
}
?>