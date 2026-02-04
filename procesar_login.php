<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
    $stmt->execute([$user]);
    $usuario = $stmt->fetch();

    // CAMBIO AQUÍ: Usamos == para comparar texto plano
    if ($usuario && $pass == $usuario['password']) {
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['username']   = $usuario['username'];
    
        $_SESSION['rol']        = $usuario['rol'];

        header("Location: examenes.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}