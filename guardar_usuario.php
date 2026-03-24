<?php
require 'auth.php';
soloAdmin(); 
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nombre_usuario = $_POST['nombre_usuario'];
    $password_plana = $_POST['contrasena']; // Este es el nombre que viene del <input> del formulario
    $rol_id = $_POST['rol_id'];

    // Encriptamos la clave
    $password_encriptada = password_hash($password_plana, PASSWORD_BCRYPT);

    try {
        // CORRECCIÓN: Usamos 'password_hash' que es el nombre real de tu columna
        $sql = "INSERT INTO usuario_sistema (nombre_usuario, password_hash, rol_id, activo, fecha_creacion) 
                VALUES (?, ?, ?, 1, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nombre_usuario, 
            $password_encriptada, 
            $rol_id
        ]);

        header("Location: usuarios.php?msj=UsuarioRegistrado");
        exit();

    } catch (PDOException $e) {
        // Si el nombre de usuario ya existe o hay otro error de SQL
        die("<h3>❌ Error al registrar en la DB:</h3> " . $e->getMessage());
    }

} else {
    header("Location: usuarios.php");
    exit();
}
?>