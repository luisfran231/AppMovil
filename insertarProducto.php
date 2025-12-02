<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    require_once 'conexion.php';
    $Color = $_POST["eTcolor"];
    $Descripcion = $_POST["eTdescripcion"];
    $Fecha_Registro = $_POST["eTfechar"];
    $Genero = $_POST["eTgenero"];
    $ImagenUrl = $_POST["eTimagenurl"];
    $Marca = $_POST["eTmarca"];
    $Nombre_Modelo = $_POST["eTnombreModelo"];
    $Precio = $_POST["eTprecio"];
    $Sku = $_POST["eTsku"];

    $insert = "INSERT INTO productos(Color, Descripcion, Fecha_Registro, Genero, imagenUrl, Marca,
Nombre_Modelo, PrecioU, Sku)
               VALUES ('".$Color."', '".$Descripcion."', '".$Fecha_Registro."', '".$Genero."',
'".$ImagenUrl."', '".$Marca."', '".$Nombre_Modelo."', '".$Precio."', '".$Sku."')";

    $result = $mysql->query($insert);

    if($result === TRUE){
        echo "El registro de Producto se agrego correctamente";
    } else {
        echo "Error en la Insercion: " . $mysql->error;
    }
}
?>