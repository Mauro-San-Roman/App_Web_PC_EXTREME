<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id_usuario'];

$nombre = $_POST['nombre'] ?? "";
$correo = $_POST['correo'] ?? "";
$telefono = $_POST['telefono'] ?? "";
$actual = $_POST['actual'] ?? "";
$nueva = $_POST['nueva'] ?? "";

try {

    $update = $conn->prepare("
        UPDATE usuarios 
        SET nombre = ?, correo = ?, telefono = ?
        WHERE id = ?
    ");

    $update->execute([$nombre, $correo, $telefono, $id]);

} catch (Exception $e) {
    die("Error al actualizar datos: " . $e->getMessage());
}


if (!empty($actual) && !empty($nueva)) {

    $stmt = $conn->prepare("SELECT contraseña FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if (password_verify($actual, $user['contraseña'])) {

            $nuevaHash = password_hash($nueva, PASSWORD_DEFAULT);

            $updatePass = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE id = ?");
            $updatePass->execute([$nuevaHash, $id]);

        } else {
            header("Location: perfil.php?error=contrasena_incorrecta");
            exit;
        }

    } else {
        die("Usuario no encontrado.");
    }
}

header("Location: perfil.php?actualizado=1");
exit;

?>