<?php
session_start();
require 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: cursos-index.php");
    exit;
}

$id = $_GET['id'];
$curso = mysqli_query($conexao, "SELECT * FROM cursos WHERE id = $id LIMIT 1");
$curso = mysqli_fetch_assoc($curso);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Curso</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Editar Curso</h4>
            <a href="cursos-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">
            <form action="cursos-acoes.php" method="POST">
                <input type="hidden" name="update_curso" value="1">
                <input type="hidden" name="id" value="<?= $curso['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nome do Curso</label>
                    <input type="text" name="nome" value="<?= $curso['nome'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control"><?= $curso['descricao'] ?></textarea>
                </div>

                <button class="btn btn-primary w-100">Atualizar</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
