<?php
session_start();
require 'conexao.php';

/* CRIAR */
if (isset($_POST['create_curso'])) {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);

    $sql = "INSERT INTO cursos (nome, descricao) VALUES ('$nome', '$descricao')";

    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] = "Curso cadastrado!";
    header("Location: cursos-index.php");
    exit;
}

/* ATUALIZAR */
if (isset($_POST['update_curso'])) {
    $id = $_POST['id'];
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);

    $sql = "UPDATE cursos SET nome='$nome', descricao='$descricao' WHERE id=$id";

    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] = "Curso atualizado!";
    header("Location: cursos-index.php");
    exit;
}

/* EXCLUIR */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conexao, "DELETE FROM cursos WHERE id=$id LIMIT 1");

    $_SESSION['mensagem'] = "Curso excluído!";
    header("Location: cursos-index.php");
    exit;
}

header("Location: cursos-index.php");
exit;
