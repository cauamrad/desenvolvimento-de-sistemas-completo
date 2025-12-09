<?php
session_start();
require 'conexao.php';
$cursos = mysqli_query($conexao, "SELECT * FROM cursos ORDER BY id DESC");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Cursos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="container mt-4">

    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Cursos</h4>
            <a href="cursos-create.php" class="btn btn-success">Novo Curso</a>
        </div>

        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = mysqli_fetch_assoc($cursos)) : ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= $c['nome'] ?></td>
                            <td><?= $c['descricao'] ?></td>
                            <td>
                                <a href="cursos-edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="cursos-acoes.php?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Deseja excluir este curso?')">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
