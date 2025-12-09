<?php

require 'conexao.php';
$cursos = mysqli_query($conexao, "SELECT id, nome FROM cursos ORDER BY nome");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Novo Aluno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
  <?php include 'mensagem.php'; ?>
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4>Novo Aluno</h4>
      <a href="alunos-index.php" class="btn btn-danger">Voltar</a>
    </div>
    <div class="card-body">
      <form method="POST" action="acoes.php">
        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input name="nome" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Data de Nascimento</label>
          <input name="data_nascimento" type="date" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Curso</label>
          <select name="curso_id" class="form-control">
            <option value="">-- selecione --</option>
            <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
              <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <button name="create_aluno" class="btn btn-primary w-100">Salvar</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
