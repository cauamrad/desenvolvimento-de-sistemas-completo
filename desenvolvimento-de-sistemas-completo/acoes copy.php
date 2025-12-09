<?php
session_start();
require 'conexao.php';

/* LOGIN */
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $senha = trim($_POST['senha']);

    $sql = "SELECT * FROM usuarios WHERE email='$email' LIMIT 1";
    $res = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);

        if (password_verify($senha, $user['senha'])) {
            $_SESSION['usuario_id']   = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];

            header("Location: home.php");
            exit;
        }
    }

    $_SESSION['mensagem'] = "E-mail ou senha incorretos!";
    header("Location: login.php");
    exit;
}

/* LOGOUT */
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}



/* DELETAR USUÁRIO */
if (isset($_POST['delete_usuario'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['delete_usuario']);
    mysqli_query($conexao, "DELETE FROM usuarios WHERE id='$id'");

    $_SESSION['mensagem'] = "Usuário deletado.";
    header("Location: index.php");
    exit;
}

/* ALUNOS */

/* CRIAR ALUNO */
if (isset($_POST['create_aluno'])) {

    $nome  = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $nasc  = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));

    $curso_id = !empty($_POST['curso_id']) ? (int)$_POST['curso_id'] : "NULL";
    $curso_sql = $curso_id === "NULL" ? "NULL" : "'$curso_id'";

    $sql = "INSERT INTO alunos (nome, email, data_nascimento, curso_id)
            VALUES ('$nome', '$email', '$nasc', $curso_sql)";

    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] =
        mysqli_affected_rows($conexao) > 0 ?
        "Aluno criado com sucesso!" :
        "Erro ao criar aluno.";

    header("Location: alunos/alunos-index.php");
    exit;
}

/* ATUALIZAR ALUNO */
if (isset($_POST['update_aluno'])) {

    $id    = mysqli_real_escape_string($conexao, $_POST['aluno_id']);
    $nome  = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $nasc  = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));

    $curso_id = !empty($_POST['curso_id']) ? (int)$_POST['curso_id'] : "NULL";
    $curso_sql = $curso_id === "NULL" ? "NULL" : "'$curso_id'";

    $sql = "UPDATE alunos
            SET nome='$nome',
                email='$email',
                data_nascimento='$nasc',
                curso_id=$curso_sql
            WHERE id='$id'";

    mysqli_query($conexao, $sql);

    $_SESSION['mensagem'] = "Aluno atualizado!";
    header("Location: alunos/alunos-index.php");
    exit;
}

/* DELETAR ALUNO */
if (isset($_POST['delete_aluno'])) {

    $id = mysqli_real_escape_string($conexao, $_POST['delete_aluno']);

    mysqli_query($conexao, "DELETE FROM alunos WHERE id='$id'");

    $_SESSION['mensagem'] = "Aluno deletado!";
    header("Location: alunos/alunos-index.php");
    exit;
}
?>
