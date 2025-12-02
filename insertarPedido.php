<?php
 if($_SERVER["REQUEST_METHOD"]=="POST"){
     require_once 'conexion.php';
     $cantidad = $_POST["eTCan"];
     $direccion_envio = $_POST["eTdir"];
     $estado_pedido = $_POST["eTpedi"];
     $precio_unitario = $_POST["eTPrecio"];
     $total_pedido = $_POST["eTtotal"];
     $id_producto = $_POST["eTidproduc"];
     $idUsuario = $_POST["eTiId_Usuario"];
 
     $insert = "INSERT INTO pedidos(cantidad, direccion_envio, estado_pedido, idUsuario, id_producto,
 precio_unitario, total_pedido)
                VALUES ('".$cantidad."', '".$direccion_envio."', '".$estado_pedido."', '".$idUsuario."',
 '".$id_producto."', '".$precio_unitario."', '".$total_pedido."')";
 
     $result = $mysql->query($insert);
 
     if($result === TRUE){
         echo "El registro del pedido se agrego correctamente";
     } else {
         echo "Error en la Insercion: " . $mysql->error;
     }
 }
 ?>