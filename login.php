<?php
// 1. Definimos que la respuesta será un objeto JSON para el API
header("Content-Type: application/json; charset=UTF-8");

// 2. Configuración de conexión (Ajustado a tu puerto 3307)
$servidor   = "127.0.0.1";
$usuario_db = "root";
$pass_db    = ""; 
$nombre_bd  = "sistema_sena";
$puerto     = 3307; 

// 3. Crear el objeto de conexión
$conexion = new mysqli($servidor, $usuario_db, $pass_db, $nombre_bd, $puerto);

// 4. Validar si la conexión falló
if ($conexion->connect_error) {
    die(json_encode(array("mensaje" => "Error de conexion")));
}

// 5. Captura de variables enviadas por el método POST
$user   = isset($_POST["usuario"])  ? $_POST["usuario"]  : "";
$pass   = isset($_POST["password"]) ? $_POST["password"] : "";
$accion = isset($_POST["accion"])   ? $_POST["accion"]   : "";

// 6. Lógica para registrar usuarios nuevos
if ($accion === "registro") {
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT); // Encriptación de seguridad
    $query = "INSERT INTO usuarios (nombre_usuario, password) VALUES ('$user', '$pass_hash')";
    if ($conexion->query($query)) {
        echo json_encode(array("mensaje" => "Usuario registrado satisfactoriamente"));
    } else {
        echo json_encode(array("mensaje" => "Error al registrar"));
    }

// 7. Lógica para el inicio de sesión
} elseif ($accion === "login") {
    $res = $conexion->query("SELECT * FROM usuarios WHERE nombre_usuario = '$user'");
    if ($res && $res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        // Verificación de contraseña comparando con el Hash de la BD
        if (password_verify($pass, $fila["password"])) {
            echo json_encode(array("mensaje" => "Autenticacion satisfactoria"));
        } else {
            echo json_encode(array("mensaje" => "Error en la autenticacion"));
        }
    } else {
        echo json_encode(array("mensaje" => "Usuario no encontrado"));
    }
} else {
    echo json_encode(array("mensaje" => "Accion no recibida"));
}

// 8. Cerrar conexión para liberar memoria
$conexion->close();
?>