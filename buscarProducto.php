<?php
 if($_SERVER ["REQUEST_METHOD"]=="GET"){
    require_once 'conexion.php';
    $sku= $_GET["sku"];
    $buscar = "select * from productos where sku= '".$sku."'";
    $result =  $mysql -> query($buscar);
    if($mysql-> affected_rows > 0){
        while($row = $result->fetch_assoc()){
            $array = $row;
        }
        echo json_encode($array);
    }
    else{
        http_response_code(404);
        echo json_encode(array("error" => "Producto no encontrado"));
    }
    $result -> close();
    $mysql -> close();
}
?>