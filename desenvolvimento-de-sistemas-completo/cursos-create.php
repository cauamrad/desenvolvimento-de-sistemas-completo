<?php
session_start();
require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Novo Curso</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Novo Curso</h4>
            <a href="cursos-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">
            <form action="cursos-acoes.php" method="POST">
                <input type="hidden" name="create_curso" value="1">

                <div class="mb-3">
                    <label class="form-label">Nome do Curso</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control"></textarea>
                </div>

                <button class="btn btn-success w-100">Salvar</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
