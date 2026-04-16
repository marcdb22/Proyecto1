<?php
// 1. Conexión a la base de datos (esto es lo nuevo)
// Los parámetros son: servidor, usuario, contraseña, nombre de la base
$conexion = mysqli_connect("host.docker.internal,1433", "sa", "Asix1234", "reservasdeportivas");

// 2. Recibimos los datos del formulario
$usuario = $_POST['usuario'];
$contrasena = $_POST['contraseña'];
$email = $_POST['email'];

// 3. La orden para la base de datos (INSERT)
$instruccion = "INSERT INTO usuarios (nombre, clave, email) VALUES ('$usuario', '$contrasena', '$email')";

// 4. Ejecutar la orden
if (mysqli_query($conexion, $instruccion)) {
    echo "¡Usuario registrado con éxito!";
    echo "<br><a href='login.html'>Ahora puedes iniciar sesión</a>";
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}

// 5. Cerrar la conexión
mysqli_close($conexion);
?>