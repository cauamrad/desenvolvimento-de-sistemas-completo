<?php
session_start();
require 'conexao.php';

// valida ID
if (!isset($_GET['id'])) {
    header("Location: disciplina-index.php");
    exit;
}

$id = mysqli_real_escape_string($conexao, $_GET['id']);

// busca disciplina
$sql = "SELECT * FROM disciplinas WHERE id='$id' LIMIT 1";
$res = mysqli_query($conexao, $sql);

if (mysqli_num_rows($res) == 0) {
    $_SESSION['mensagem'] = "Disciplina não encontrada!";
    header("Location: disciplina-index.php");
    exit;
}

$d = mysqli_fetch_assoc($res);

// busca cursos para o select
$cursos = mysqli_query($conexao, "SELECT id, nome FROM cursos ORDER BY nome");

?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Disciplina</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Editar Disciplina</h4>
        </div>

        <div class="card-body">
            <form action="disciplina-acoes.php" method="POST">

                <input type="hidden" name="update_disciplina" value="1">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">

                <div class="mb-3">
                    <label>Nome</label>
                    <input type="text" name="nome" class="form-control" 
                           value="<?= htmlspecialchars($d['nome']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Curso</label>
                    <select name="curso_id" class="form-control" required>
                        <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= ($c['id'] == $d['curso_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nome']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Carga Horária</label>
                    <input type="number" name="carga_horaria" class="form-control" 
                           value="<?= $d['carga_horaria'] ?>" required>
                </div>

                <button class="btn btn-success">Atualizar</button>
                <a href="disciplina-index.php" class="btn btn-secondary">Cancelar</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
