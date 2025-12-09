<?php

require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<title>Usuários</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
  <?php include('mensagem.php'); ?>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Lista de Usuários</h4>
      <a href="usuario-create.php" class="btn btn-primary">Adicionar Usuário</a>
    </div>

    <div class="card-body">
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th width="260">Ações</th>
          </tr>
        </thead>

        <tbody>
        <?php
        $usuarios = mysqli_query($conexao, "SELECT * FROM usuarios ORDER BY id DESC");

        if (mysqli_num_rows($usuarios) > 0):
          foreach ($usuarios as $u):
        ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>

            <td>
              <a href="usuario-view.php?id=<?= $u['id'] ?>" class="btn btn-secondary btn-sm">Visualizar</a>
              <a href="usuario-edit.php?id=<?= $u['id'] ?>" class="btn btn-success btn-sm">Editar</a>

              <form action="acoes.php" method="POST" class="d-inline">
                <button type="submit" name="delete_usuario" value="<?= $u['id'] ?>" 
                        onclick="return confirm('Tem certeza que deseja excluir?')"
                        class="btn btn-danger btn-sm">
                  Excluir
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; else: ?>
          <tr><td colspan="4" class="text-center">Nenhum usuário encontrado</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
