<?php
require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Matrículas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Matrículas</h4>
            <a href="matricula-create.php" class="btn btn-primary">Nova Matrícula</a>
        </div>

        <div class="card-body">
            <?php
            $sql = "
                SELECT m.id, 
                       a.nome AS aluno, 
                       d.nome AS disciplina
                FROM matriculas m
                JOIN alunos a ON m.aluno_id = a.id
                JOIN disciplinas d ON m.disciplina_id = d.id
                ORDER BY m.id DESC
            ";
            $res = mysqli_query($conexao, $sql);
            ?>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Aluno</th>
                        <th>Disciplina</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (mysqli_num_rows($res) > 0): ?>
                    <?php while($m = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?= $m['id'] ?></td>
                        <td><?= htmlspecialchars($m['aluno']) ?></td>
                        <td><?= htmlspecialchars($m['disciplina']) ?></td>
                        <td>
                            <a href="matricula-view.php?id=<?= $m['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                            <a href="matricula-edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">Editar</a>

                            <form method="POST" action="matricula-acoes.php" style="display:inline;">
                                <button 
                                    name="delete_matricula"
                                    value="<?= $m['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Excluir matrícula?');">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">Nenhuma matrícula encontrada.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
