<?php

require 'conexao.php';

?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Professores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-4">
  <?php include('mensagem.php'); ?>

  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4 class="mb-0">Professores</h4>
      <a href="professor-create.php" class="btn btn-primary">Novo Professor</a>
    </div>

    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th style="width: 220px;">Ações</th>
          </tr>
        </thead>
        <tbody>

        <?php
        $sql = "SELECT * FROM professores ORDER BY id DESC";
        $query = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($query) > 0) {
          while ($prof = mysqli_fetch_assoc($query)) {
        ?>
          <tr>
            <td><?= $prof['id']; ?></td>
            <td><?= htmlspecialchars($prof['nome']); ?></td>
            <td><?= htmlspecialchars($prof['email']); ?></td>
            <td>
              <a href="professor-view.php?id=<?= $prof['id']; ?>" class="btn btn-secondary btn-sm">Ver</a>
              <a href="professor-edit.php?id=<?= $prof['id']; ?>" class="btn btn-warning btn-sm">Editar</a>

              <form action="professor-acoes.php" method="POST" class="d-inline">
                <button name="delete_professor"
                        value="<?= $prof['id']; ?>"
                        onclick="return confirm('Excluir professor?')"
                        class="btn btn-danger btn-sm">
                  Excluir
                </button>
              </form>
            </td>
          </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='4' class='text-center'>Nenhum professor encontrado</td></tr>";
        }
        ?>

        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
