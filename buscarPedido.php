<?php
if($_SERVER ["REQUEST_METHOD"]=="GET"){                                
    require_once 'conexion.php';                                        
    $id_pedido= $_GET["id_pedido"];                                     
                                                                        
    $buscar = "select * from pedidos where id_pedido= '".$id_pedido."'";
    $result =  $mysql -> query($buscar);                                
                                                                        
    if($mysql-> affected_rows > 0){                                     
        while($row = $result->fetch_assoc()){                           
            $array = $row;                                              
        }                                                               
        echo json_encode($array);                                       
    }                                                                   
    else{                                                               
        http_response_code(404);                                        
        echo json_encode(array("error" => "Pedido no encontrado"));     
    }                                                                   
    $result -> close();                                                 
    $mysql -> close();                                                  
}                                                                       
?>