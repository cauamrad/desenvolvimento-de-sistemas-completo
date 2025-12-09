<?php
session_start();
require 'conexao.php';

$email = mysqli_real_escape_string($conexao, $_POST['email']);
$senha = mysqli_real_escape_string($conexao, $_POST['senha']);

$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha=MD5('$senha') LIMIT 1";
$result = mysqli_query($conexao, $sql);

if (mysqli_num_rows($result) == 1) {

    $usuario = mysqli_fetch_assoc($result);

    // Guardar dados na sessão
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("Location: index.php");
    exit;
} else {
    $_SESSION['mensagem'] = "Email ou senha incorretos!";
    header("Location: login.php");
    exit;
}
?>
