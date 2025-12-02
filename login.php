<?php
error_reporting(0);
$mysql =  mysqli_connect("sql100.infinityfree.com","if0_40568285","KzzYjWSzFbo8","if0_40568285_crudAndroid");
$username = isset($_POST["username"]) ? trim($_POST["username"]) : null;
$password = isset($_POST["password"]) ? trim($_POST["password"]) : null;

if (!$username || !$password) {
    echo json_encode(["status" => "error", "message" => "Faltan datos"]);
    exit();
}
$stmt = $conexion->prepare("SELECT id, username, password FROM usuarios WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$resultado = $stmt->get_result();
if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();
    if ($password=== $row["password"]) {

        echo json_encode([
            "status" => "success",
            "message" => "Login correcto",
            "user" => [
                "id" => $row["id"],
                "username" => $row["username"]
            ]
        ]);

    } else {

        echo json_encode(["status" => "fail", "message" => "Contraseña incorrecta"]);
    }
} else {
    echo json_encode(["status" => "fail", "message" => "Usuario no encontrado"]);
}
$stmt->close();
$conexion->close();
?>