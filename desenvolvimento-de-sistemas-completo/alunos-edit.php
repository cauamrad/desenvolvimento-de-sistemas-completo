<?php

require 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: alunos-index.php");
    exit;
}
$id = mysqli_real_escape_string($conexao, $_GET['id']);
$res = mysqli_query($conexao, "SELECT * FROM alunos WHERE id='$id' LIMIT 1");
if (mysqli_num_rows($res) == 0) {
    $_SESSION['mensagem'] = "Aluno não encontrado.";
    header("Location: alunos-index.php");
    exit;
}
$aluno = mysqli_fetch_assoc($res);
$cursos = mysqli_query($conexao, "SELECT id, nome FROM cursos ORDER BY nome");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Aluno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
  <?php include 'mensagem.php'; ?>
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4>Editar Aluno</h4>
      <a href="alunos-index.php" class="btn btn-danger">Voltar</a>
    </div>
    <div class="card-body">
      <form method="POST" action="acoes.php">
        <input type="hidden" name="aluno_id" value="<?= $aluno['id'] ?>">
        <div class="mb-3">
          <label>Nome</label>
          <input name="nome" class="form-control" value="<?= htmlspecialchars($aluno['nome']) ?>" required>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($aluno['email']) ?>">
        </div>
        <div class="mb-3">
          <label>Data de Nascimento</label>
          <input name="data_nascimento" type="date" class="form-control" value="<?= $aluno['data_nascimento'] ?>">
        </div>
        <div class="mb-3">
          <label>Curso</label>
          <select name="curso_id" class="form-control">
            <option value="">-- selecione --</option>
            <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
              <option value="<?= $c['id'] ?>" <?= $aluno['curso_id']==$c['id'] ? 'selected':'' ?>><?= htmlspecialchars($c['nome']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <button name="update_aluno" class="btn btn-primary w-100">Salvar</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
