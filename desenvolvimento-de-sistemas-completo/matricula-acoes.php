<?php
session_start();
require 'conexao.php';

/* CRIAR MATRÍCULA */
if (isset($_POST['create_matricula'])) {

    $aluno_id = mysqli_real_escape_string($conexao, $_POST['aluno_id']);
    $disciplina_id = mysqli_real_escape_string($conexao, $_POST['disciplina_id']);

    $check = mysqli_query($conexao,
        "SELECT * FROM matriculas 
         WHERE aluno_id='$aluno_id' AND disciplina_id='$disciplina_id'"
    );

    if (mysqli_num_rows($check) > 0) {
        $_SESSION['mensagem'] = "Este aluno já está matriculado nesta disciplina!";
        header("Location: matricula-create.php");
        exit;
    }

    mysqli_query($conexao, "
        INSERT INTO matriculas (aluno_id, disciplina_id)
        VALUES ('$aluno_id', '$disciplina_id')
    ");

    $_SESSION['mensagem'] = "Matrícula criada com sucesso!";
    header("Location: matricula-index.php");
    exit;
}


/* EDITAR MATRÍCULA */
if (isset($_POST['update_matricula'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['id']);
    $aluno_id = mysqli_real_escape_string($conexao, $_POST['aluno_id']);
    $disciplina_id = mysqli_real_escape_string($conexao, $_POST['disciplina_id']);

    mysqli_query($conexao, "
        UPDATE matriculas
        SET aluno_id='$aluno_id', disciplina_id='$disciplina_id'
        WHERE id='$id'
    ");

    $_SESSION['mensagem'] = "Matrícula atualizada!";
    header("Location: matricula-index.php");
    exit;
}


/* EXCLUIR MATRÍCULA */
if (isset($_POST['delete_matricula'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['delete_matricula']);

    mysqli_query($conexao, "DELETE FROM matriculas WHERE id='$id'");

    $_SESSION['mensagem'] = "Matrícula removida!";
    header("Location: matricula-index.php");
    exit;
}

?>
