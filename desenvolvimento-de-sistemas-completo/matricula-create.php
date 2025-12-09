<?php
require 'conexao.php';

$alunos = mysqli_query($conexao, "SELECT * FROM alunos ORDER BY nome");
$disciplinas = mysqli_query($conexao, "SELECT * FROM disciplinas ORDER BY nome");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Nova Matrícula</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Nova Matrícula</h4>
            <a href="matricula-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">
            <form action="matricula-acoes.php" method="POST">

                <div class="mb-3">
                    <label>Aluno</label>
                    <select name="aluno_id" class="form-control" required>
                        <option value="">-- selecione --</option>
                        <?php while ($a = mysqli_fetch_assoc($alunos)): ?>
                            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nome']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Disciplina</label>
                    <select name="disciplina_id" class="form-control" required>
                        <option value="">-- selecione --</option>
                        <?php while ($d = mysqli_fetch_assoc($disciplinas)): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nome']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit" name="create_matricula" class="btn btn-primary w-100">
                    Salvar
                </button>

            </form>
        </div>
    </div>

</div>
</body>
</html>
