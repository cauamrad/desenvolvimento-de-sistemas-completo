<?php
require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Novo Professor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-4">
  <?php include 'mensagem.php'; ?>

  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4>Novo Professor</h4>
      <a href="professor-index.php" class="btn btn-danger">Voltar</a>
    </div>

    <div class="card-body">
      <form action="professor-acoes.php" method="POST">

        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control">
        </div>

        <button type="submit" name="create_professor" class="btn btn-primary w-100">Salvar</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
