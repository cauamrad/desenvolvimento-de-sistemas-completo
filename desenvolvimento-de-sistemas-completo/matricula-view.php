<?php

require 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: matricula-index.php");
    exit;
}

$id = mysqli_real_escape_string($conexao, $_GET['id']);

$sql = "
SELECT m.id, a.nome AS aluno, d.nome AS disciplina
FROM matriculas m
JOIN alunos a ON m.aluno_id = a.id
JOIN disciplinas d ON m.disciplina_id = d.id
WHERE m.id = '$id'
LIMIT 1
";

$res = mysqli_query($conexao, $sql);

if (mysqli_num_rows($res) == 0) {
    $_SESSION['mensagem'] = "Matrícula não encontrada.";
    header("Location: matricula-index.php");
    exit;
}

$m = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Visualizar Matrícula</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Detalhes da Matrícula</h4>
            <a href="matricula-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label>ID</label>
                <p class="form-control"><?= $m['id'] ?></p>
            </div>

            <div class="mb-3">
                <label>Aluno</label>
                <p class="form-control"><?= htmlspecialchars($m['aluno']) ?></p>
            </div>

            <div class="mb-3">
                <label>Disciplina</label>
                <p class="form-control"><?= htmlspecialchars($m['disciplina']) ?></p>
            </div>

            <a href="matricula-edit.php?id=<?= $m['id'] ?>" class="btn btn-warning">Editar</a>
            <a href="matricula-index.php" class="btn btn-secondary">Voltar</a>

        </div>
    </div>
</div>

</body>
</html>
