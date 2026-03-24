<?php
session_start();

// Si no hay sesión, al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Función para restringir acceso solo a Administradores (Rol 1)
function soloAdmin() {
    if ($_SESSION['rol'] != 1) {
        echo "<script>alert('Acceso denegado: Solo el Administrador puede entrar aquí.'); window.location.href='index.php';</script>";
        exit();
    }
}

// Función para personal (Admin 1 y Vendedor 2)
function soloStaff() {
    if ($_SESSION['rol'] != 1 && $_SESSION['rol'] != 2) {
        header("Location: tienda.php"); // Clientes van a la tienda
        exit();
    }
}
?>