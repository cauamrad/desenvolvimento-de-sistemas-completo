<?php
session_start();
require 'conexao.php';

// buscar cursos
$cursos = mysqli_query($conexao, "SELECT id, nome FROM cursos ORDER BY nome");
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Nova Disciplina</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Nova Disciplina</h4>
            <a href="disciplina-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">

            <form method="POST" action="disciplina-acoes.php">
                <input type="hidden" name="create_disciplina" value="1">

                <div class="mb-3">
                    <label class="form-label">Nome da Disciplina</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>

                <!-- SELECT DO CURSO (OBRIGATÓRIO) -->
                <div class="mb-3">
                    <label class="form-label">Curso</label>
                    <select name="curso_id" class="form-control" required>
                        <option value="">-- selecione --</option>

                        <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= htmlspecialchars($c['nome']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Carga Horária (horas)</label>
                    <input type="number" name="carga_horaria" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100">Salvar</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
