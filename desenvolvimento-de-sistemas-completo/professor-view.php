<?php

require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Professor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-4">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4>Detalhes do Professor</h4>
      <a href="professor-index.php" class="btn btn-danger">Voltar</a>
    </div>

    <div class="card-body">

      <?php
      if (isset($_GET['id'])) {

        $id = mysqli_real_escape_string($conexao, $_GET['id']);
        $q = mysqli_query($conexao, "SELECT * FROM professores WHERE id='$id' LIMIT 1");

        if (mysqli_num_rows($q) > 0) {
          $p = mysqli_fetch_assoc($q);
      ?>

      <div class="mb-3">
        <label>Nome</label>
        <p class="form-control"><?= htmlspecialchars($p['nome']); ?></p>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <p class="form-control"><?= htmlspecialchars($p['email']); ?></p>
      </div>

      <?php
        } else {
          echo "<h5>Professor não encontrado</h5>";
        }
      } else {
        echo "<h5>ID inválido</h5>";
      }
      ?>

    </div>
  </div>
</div>

</body>
</html>
