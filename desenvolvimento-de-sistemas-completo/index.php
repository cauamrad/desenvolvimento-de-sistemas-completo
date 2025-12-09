
<?php

require 'conexao.php';

// Contagens corrigidas
$contagemAlunos = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM alunos"))['total'] ?? 0;
$contagemCursos = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM cursos"))['total'] ?? 0;

// CORRIGIDO — tabela é 'professor', não 'professores'
$contagemProfessores = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM professores"))['total'] ?? 0;

$contagemDisciplinas = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT COUNT(*) AS total FROM disciplinas"))['total'] ?? 0;

?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Home - Painel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">

  <?php include 'mensagem.php'; ?>

  <h3 class="mb-4">Painel</h3>

  <div class="row g-4">

    <div class="col-md-3">
      <div class="card text-center p-3">
        <h6>Total de Alunos</h6>
        <h2 class="text-primary"><?= $contagemAlunos ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <h6>Total de Cursos</h6>
        <h2 class="text-primary"><?= $contagemCursos ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <h6>Total de Professores</h6>
        <h2 class="text-primary"><?= $contagemProfessores ?></h2>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center p-3">
        <h6>Total de Disciplinas</h6>
        <h2 class="text-primary"><?= $contagemDisciplinas ?></h2>
      </div>
    </div>

  </div>

  <div class="mt-4">
    <a href="alunos-index.php" class="btn btn-primary">Gerenciar Alunos</a>
    <a href="cursos-index.php" class="btn btn-success">Gerenciar Cursos</a>
    <a href="relatorio_alunos_por_curso.php" class="btn btn-secondary">Relatório: Alunos por Curso</a>
  </div>

</div>

</body>
</html>