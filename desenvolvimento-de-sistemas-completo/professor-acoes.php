<?php

require 'conexao.php';

# CREATE
if (isset($_POST['create_professor'])) {

    $nome  = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);

    $sql = "INSERT INTO professores (nome, email) VALUES ('$nome', '$email')";
    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] = "Professor cadastrado!";
    header("Location: professor-index.php");
    exit;
}

# UPDATE
if (isset($_POST['update_professor'])) {

    $id    = mysqli_real_escape_string($conexao, $_POST['id']);
    $nome  = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);

    $sql = "UPDATE professores SET nome='$nome', email='$email' WHERE id='$id'";
    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] = "Professor atualizado!";
    header("Location: professor-index.php");
    exit;
}

# DELETE
if (isset($_POST['delete_professor'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['delete_professor']);

    mysqli_query($conexao, "DELETE FROM professores WHERE id='$id'");

    $_SESSION['mensagem'] = "Professor removido!";
    header("Location: professor-index.php");
    exit;
}
