<?php
$conexion = new mysqli("localhost", "root", "", "listaDB", 2025);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if (isset($_POST['apellidos'], $_POST['nombres'], $_POST['matricula'], $_POST['correo'])) {
    $apellidos = $_POST['apellidos'];
    $nombres = $_POST['nombres'];
    $matricula = $_POST['matricula'];
    $correo = $_POST['correo'];

    $sql = "INSERT INTO registros (apellidos, nombres, matricula, correo) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssss", $apellidos, $nombres, $matricula, $correo);

    if ($stmt->execute()) {
        header("Location: ver_registros.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conexion->close();
?>
