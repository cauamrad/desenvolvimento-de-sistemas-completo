<?php

require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Alunos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
  <?php include 'mensagem.php'; ?>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Alunos</h4>
      <a href="alunos-create.php" class="btn btn-primary">Novo Aluno</a>
    </div>
    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr><th>ID</th><th>Nome</th><th>Email</th><th>Curso</th><th>Ações</th></tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT a.*, c.nome AS curso_nome FROM alunos a LEFT JOIN cursos c ON a.curso_id=c.id ORDER BY a.id DESC";
          $res = mysqli_query($conexao, $sql);
          if (mysqli_num_rows($res) > 0) {
            while ($r = mysqli_fetch_assoc($res)) {
              echo "<tr>
                <td>{$r['id']}</td>
                <td>".htmlspecialchars($r['nome'])."</td>
                <td>".htmlspecialchars($r['email'])."</td>
                <td>".htmlspecialchars($r['curso_nome'])."</td>
                <td>
                  <a class='btn btn-sm btn-secondary' href='alunos-view.php?id={$r['id']}'>Visualizar</a>
                  <a class='btn btn-sm btn-success' href='alunos-edit.php?id={$r['id']}'>Editar</a>
                  <form style='display:inline' method='POST' action='acoes.php'>
                    <button class='btn btn-sm btn-danger' onclick='return confirm(\"Excluir?\")' name='delete_aluno' value='{$r['id']}'>Excluir</button>
                  </form>
                </td></tr>";
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>Nenhum aluno encontrado</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
