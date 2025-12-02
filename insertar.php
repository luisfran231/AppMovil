<?php
if($_SERVER ["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $user = $_POST["eTuser"];
    $pass = $_POST["eTpas"];
    $nom = $_POST["eTnom"];
    $ape = $_POST["eTape"];
    $email = $_POST["eTemail"];
    $tel = $_POST["eTtel"];
    $insert = "insert into usuarios (username, password, Nombre, Apellidos, email, telefono)
               values ('".$user."', '".$pass."', '".$nom."', '".$ape."', '".$email."', '".$tel."')";
    $result = $mysql -> query($insert);
    if ($result == true) {
        echo "El registro de usuario se agregó correctamente";
    } 
    else {
        echo "Error en la inserción";
    }

}
?>