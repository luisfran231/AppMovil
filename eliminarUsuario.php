<?php
if($_SERVER ["REQUEST_METHOD"]=="POST"){
    require_once 'conexion.php';
    $user= $_POST["username"];
    $borrar = "delete from usuarios where username='".$user."'";
    $resul = $mysql ->query($borrar);
    if($mysql-> affected_rows > 0){
        if($resul==true){
            echo "Usuario Eliminado";
        }
    }
    else{
        echo "error al borrar, el usuario no existe";
    }

    $mysql -> close();
}
?>