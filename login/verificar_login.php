<?php
// 1. Esto le dice a PHP: "prepárate para usar la memoria" (el sello)
session_start();

$usuario = $_POST['usuario'];
$contrasena = $_POST['contraseña'];

// 2. Tu misma validación
if ($usuario == "admin" && $contrasena == "1234") {
    
    // ¡Correcto! Le ponemos el "sello" al usuario para recordarlo
    $_SESSION['acceso_permitido'] = true;
    
    // IMPORTANTE: Cambiamos index.html a index.php
    header("Location: ../index/index.php");
    exit();
    
} else {
    // Falla la contraseña, lo regresamos
    header("Location: login.html?error=1");
    exit();
}
?>