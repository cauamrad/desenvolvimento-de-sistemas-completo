<?php

require 'conexao.php';
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Relatório - Alunos por Curso</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <h4>Relatório - Alunos por Curso</h4>

    <div class="card mt-3 p-3">

        <?php
        $sql = "
            SELECT 
                c.nome AS curso,
                COUNT(a.id) AS total
            FROM cursos c
            LEFT JOIN alunos a ON a.curso_id = c.id
            GROUP BY c.id
            ORDER BY total DESC
        ";

        $res = mysqli_query($conexao, $sql);

        if (!$res) {
            echo '<div class="alert alert-danger">Erro ao gerar relatório.</div>';
            exit;
        }
        ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Curso</th>
                    <th>Total de Alunos</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= htmlspecialchars($r['curso']) ?></td>
                    <td><?= $r['total'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
