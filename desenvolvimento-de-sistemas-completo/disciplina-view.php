<?php
session_start();
require 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: disciplina-index.php");
    exit;
}

$id = mysqli_real_escape_string($conexao, $_GET['id']);

$sql = "SELECT * FROM disciplinas WHERE id = '$id' LIMIT 1";
$res = mysqli_query($conexao, $sql);

if (mysqli_num_rows($res) == 0) {
    $_SESSION['mensagem'] = "Disciplina não encontrada.";
    header("Location: disciplina-index.php");
    exit;
}

$d = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Visualizar Disciplina</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Detalhes da Disciplina</h4>
            <a href="disciplina-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">
            <p><strong>ID:</strong> <?= $d['id'] ?></p>
            <p><strong>Nome:</strong> <?= htmlspecialchars($d['nome']) ?></p>
            <p><strong>Carga Horária:</strong> <?= $d['carga_horaria'] ?> horas</p>

            <a href="disciplina-edit.php?id=<?= $d['id'] ?>" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>

</body>
</html>
