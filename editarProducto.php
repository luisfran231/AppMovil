<?php
if($_SERVER ["REQUEST_METHOD"] == "POST"){
    require_once 'conexion.php';
    $Sku = $_POST["eTsku"];
    $Color = $_POST["eTcolor"];
    $Descripcion = $_POST["eTdescripcion"];
    $Fecha_Registro = $_POST["eTfechar"];
    $Genero = $_POST["eTgenero"];
    $ImagenUrl = $_POST["eTimagenurl"];
    $Marca = $_POST["eTmarca"];
    $Nombre_Modelo = $_POST["eTnombreModelo"];
    $Precio = $_POST["eTprecio"];

    $update = "UPDATE productos SET Color = '".$Color."', Descripcion = '".$Descripcion."',
    Fecha_Registro = '".$Fecha_Registro."', Genero = '".$Genero."', imagenUrl = '".$ImagenUrl."',
    Marca = '".$Marca."', Nombre_Modelo = '".$Nombre_Modelo."', PrecioU = '".$Precio."'
    WHERE Sku = '".$Sku."'";

    $resul = $mysql->query($update);
    if($mysql-> affected_rows > 0 && $resul == true){
        echo "Producto Actualizado";
    }
    else{
        echo "error al editar";
    }
    $mysql->close();
}
?>