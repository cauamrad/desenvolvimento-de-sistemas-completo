<?php
require 'conexao.php';

if (!isset($_GET['id'])) {
    $_SESSION['mensagem'] = "Matrícula inválida.";
    header("Location: matricula-index.php");
    exit;
}

$id = mysqli_real_escape_string($conexao, $_GET['id']);

$sql = "SELECT * FROM matriculas WHERE id='$id' LIMIT 1";
$res = mysqli_query($conexao, $sql);

if (mysqli_num_rows($res) == 0) {
    $_SESSION['mensagem'] = "Matrícula não encontrada.";
    header("Location: matricula-index.php");
    exit;
}

$m = mysqli_fetch_assoc($res);

$alunos = mysqli_query($conexao, "SELECT id, nome FROM alunos ORDER BY nome");
$disciplinas = mysqli_query($conexao, "SELECT id, nome FROM disciplinas ORDER BY nome");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Matrícula</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Editar Matrícula</h4>
            <a href="matricula-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">
            <form action="matricula-acoes.php" method="POST">

                <input type="hidden" name="id" value="<?= $m['id'] ?>">

                <div class="mb-3">
                    <label>Aluno</label>
                    <select name="aluno_id" class="form-control" required>
                        <?php while ($a = mysqli_fetch_assoc($alunos)): ?>
                        <option value="<?= $a['id'] ?>" <?= ($a['id'] == $m['aluno_id']) ? "selected" : "" ?>>
                            <?= htmlspecialchars($a['nome']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Disciplina</label>
                    <select name="disciplina_id" class="form-control" required>
                        <?php while ($d = mysqli_fetch_assoc($disciplinas)): ?>
                        <option value="<?= $d['id'] ?>" <?= ($d['id'] == $m['disciplina_id']) ? "selected" : "" ?>>
                            <?= htmlspecialchars($d['nome']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" name="update_matricula" class="btn btn-primary w-100">
                    Atualizar
                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
