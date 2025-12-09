<?php
session_start();

require 'conexao.php';

$sql = "SELECT * FROM disciplinas ORDER BY nome";
$result = mysqli_query($conexao, $sql);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Disciplinas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

  <?php include 'mensagem.php'; ?>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Disciplinas</h4>
      <a href="disciplina-create.php" class="btn btn-primary">Nova Disciplina</a>
    </div>

    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Carga Horária</th>
            <th>Ações</th>
          </tr>
        </thead>

        <tbody>
        <?php while($d = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $d['id'] ?></td>
            <td><?= htmlspecialchars($d['nome']) ?></td>
            <td><?= $d['carga_horaria'] ?> h</td>
            <td>
              
              <a href="disciplina-view.php?id=<?= $d['id'] ?>" class="btn btn-info btn-sm">Ver</a>
              <a href="disciplina-edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
              <a href="disciplina-acoes.php?delete=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir?');">Excluir</a>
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
