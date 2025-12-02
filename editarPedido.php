<?php
if($_SERVER ["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $id_pedido = $_POST["eTid_pedido"];
    $cantidad = $_POST["eTCan"];
    $direccion_envio = $_POST["eTdir"];
    $estado_pedido = $_POST["eTpedi"];
    $precio_unitario = $_POST["eTPrecio"];
    $total_pedido = $_POST["eTtotal"];
    $id_producto = $_POST["eTidproduc"];
    $idUsuario = $_POST["eTiId_Usuario"];

    $update = "UPDATE pedidos SET cantidad = '".$cantidad."', direccion_envio = '".$direccion_envio."',
    estado_pedido = '".$estado_pedido."', idUsuario = '".$idUsuario."', id_producto = '".$id_producto."',
    precio_unitario = '".$precio_unitario."', total_pedido = '".$total_pedido."'
    WHERE id_pedido = '".$id_pedido."'";

    $resul = $mysql->query($update);
    if($mysql-> affected_rows > 0 && $resul == true){
        echo "Pedido Actualizado";
    }
    else{
        echo "error al editar";
    }
    $mysql->close();
}
?>