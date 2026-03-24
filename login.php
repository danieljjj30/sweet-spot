<?php
session_start();
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // Buscamos al usuario y traemos su Rol
        $stmt = $pdo->prepare("SELECT u.*, r.nombre_rol FROM usuario_sistema u 
                               JOIN rol r ON u.rol_id = r.rol_id 
                               WHERE u.nombre_usuario = ? AND u.activo = 1");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();

        // Verificamos la contraseña usando el hash SHA256 (como definiste en tu SQL)
        if ($user && hash('sha256', $password) === $user['password_hash']) {
            
            // Creamos las variables de sesión
            $_SESSION['user_id'] = $user['usuario_id'];
            $_SESSION['nombre']  = $user['nombre_usuario'];
            $_SESSION['rol']     = $user['rol_id'];
            $_SESSION['rol_name']= $user['nombre_rol'];

            // Redirección según el nivel de acceso
            if ($user['rol_id'] == 1 || $user['rol_id'] == 2) {
                // Admin (1) o Vendedor (2) van al Panel Interno
                header("Location: index.php");
            } else {
                // Clientes (3) o cualquier otro van a la Tienda Pública
                header("Location: tienda.php");
            }
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos, o cuenta desactivada.";
        }
    } catch (PDOException $e) {
        $error = "Error en el sistema: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fdf2e9; /* Color crema suave */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(230, 126, 34, 0.2);
            overflow: hidden;
        }
        .card-header-sweet {
            background-color: #e67e22;
            color: white;
            padding: 30px;
            text-align: center;
            border: none;
        }
        .btn-sweet {
            background-color: #e67e22;
            color: white;
            border: none;
            font-weight: 600;
            padding: 12px;
            transition: 0.3s;
        }
        .btn-sweet:hover {
            background-color: #d35400;
            color: white;
        }
        .form-control:focus {
            border-color: #e67e22;
            box-shadow: 0 0 0 0.25rem rgba(230, 126, 34, 0.25);
        }
        .logo-text {
            font-size: 2rem;
            letter-spacing: -1px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="card card-login">
            <div class="card-header-sweet">
                <div class="logo-text fw-bold">🍯 SWEET SPOT</div>
                <p class="mb-0 opacity-75">Acceso al Sistema</p>
            </div>
            <div class="card-body p-4 p-md-5">
                
                <?php if($error): ?>
                    <div class="alert alert-danger py-2 small text-center">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Nombre de Usuario</label>
                        <input type="text" name="username" class="form-control form-control-lg" 
                               placeholder="Ej: admin_root" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Contraseña</label>
                        <input type="password" name="password" class="form-control form-control-lg" 
                               placeholder="••••••••" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-sweet btn-lg rounded-pill shadow-sm">
                            Iniciar Sesión
                        </button>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <a href="tienda.php" class="text-decoration-none text-warning small fw-bold">
                        ¿Eres cliente? Ir a la tienda online
                    </a>
                </div>
            </div>
        </div>
        <p class="text-center text-muted mt-4 small">&copy; 2024 Sweet Spot E-commerce</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>