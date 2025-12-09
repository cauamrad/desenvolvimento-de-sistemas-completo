<?php
session_start();
require 'conexao.php';

/* CRIAR */
if (isset($_POST['create_disciplina'])) {

    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $curso_id = mysqli_real_escape_string($conexao, $_POST['curso_id']);
    $carga = mysqli_real_escape_string($conexao, trim($_POST['carga_horaria']));

    $sql = "INSERT INTO disciplinas (nome, curso_id, carga_horaria)
            VALUES ('$nome', '$curso_id', '$carga')";

    if (mysqli_query($conexao, $sql)) {
        $_SESSION['mensagem'] = "Disciplina cadastrada!";
    } else {
        $_SESSION['mensagem'] = "Erro ao cadastrar: " . mysqli_error($conexao);
    }

    header("Location: disciplina-index.php");
    exit;
}

/* ATUALIZAR  */
if (isset($_POST['update_disciplina'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $curso_id = mysqli_real_escape_string($conexao, $_POST['curso_id']);
    $carga = mysqli_real_escape_string($conexao, trim($_POST['carga_horaria']));

    $sql = "UPDATE disciplinas
            SET nome='$nome', curso_id='$curso_id', carga_horaria='$carga'
            WHERE id='$id'";

    if (mysqli_query($conexao, $sql)) {
        $_SESSION['mensagem'] = "Disciplina atualizada!";
    } else {
        $_SESSION['mensagem'] = "Erro ao atualizar: " . mysqli_error($conexao);
    }

    header("Location: disciplina-index.php");
    exit;
}

/*  EXCLUIR  */
if (isset($_GET['delete'])) {

    $id = mysqli_real_escape_string($conexao, $_GET['delete']);

    $sql = "DELETE FROM disciplinas WHERE id='$id' LIMIT 1";

    if (mysqli_query($conexao, $sql)) {
        $_SESSION['mensagem'] = "Disciplina excluída!";
    } else {
        $_SESSION['mensagem'] = "Erro ao excluir: " . mysqli_error($conexao);
    }

    header("Location: disciplina-index.php");
    exit;
}

/* fallback */
header("Location: disciplina-index.php");
exit;
