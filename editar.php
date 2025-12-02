<?php
if($_SERVER ["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $user = $_POST["eTuser"];
    $pass = $_POST["eTpas"];
    $nom = $_POST["eTnom"];
    $ape = $_POST["eTape"];
    $email = $_POST["eTemail"];
    $tel = $_POST["eTtel"];
    
    $update = "update usuarios set password = '".$pass."', Nombre = '".$nom."', 
    Apellidos = '".$ape."', email = '".$email."', telefono = '".$tel."'
    WHERE username = '".$user."'";
    
    $resul = $mysql->query($update);
    if($mysql-> affected_rows > 0 && $resul == true){
        echo "Usuario Actualizado";
    }
    else{
        echo "error al editar";
    }
    $mysql->close();
}
?>