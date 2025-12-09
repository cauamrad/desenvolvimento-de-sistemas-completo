<?php

require 'conexao.php';
if (!isset($_GET['id'])) { header("Location: alunos-index.php"); exit; }
$id = mysqli_real_escape_string($conexao, $_GET['id']);
$res = mysqli_query($conexao, "SELECT a.*, c.nome AS curso_nome FROM alunos a LEFT JOIN cursos c ON a.curso_id=c.id WHERE a.id='$id' LIMIT 1");
if (mysqli_num_rows($res) == 0) { $_SESSION['mensagem']="Aluno não encontrado"; header("Location: alunos-index.php"); exit; }
$u = mysqli_fetch_assoc($res);
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Visualizar Aluno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container mt-4">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4>Visualizar Aluno</h4>
      <a href="alunos-index.php" class="btn btn-danger">Voltar</a>
    </div>
    <div class="card-body">
      <div class="mb-3"><label>Nome</label><p class="form-control"><?= htmlspecialchars($u['nome']) ?></p></div>
      <div class="mb-3"><label>Email</label><p class="form-control"><?= htmlspecialchars($u['email']) ?></p></div>
      <div class="mb-3"><label>Data Nascimento</label><p class="form-control"><?= $u['data_nascimento'] ?></p></div>
      <div class="mb-3"><label>Curso</label><p class="form-control"><?= htmlspecialchars($u['curso_nome']) ?></p></div>
    </div>
  </div>
</div>
</body>
</html>
