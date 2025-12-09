<?php

require 'conexao.php';

if (!isset($_GET['id'])) {
    $_SESSION['mensagem'] = "ID inválido.";
    header("Location: professor-index.php");
    exit;
}

$id = mysqli_real_escape_string($conexao, $_GET['id']);
$q = mysqli_query($conexao, "SELECT * FROM professores WHERE id='$id' LIMIT 1");

if (mysqli_num_rows($q) == 0) {
    $_SESSION['mensagem'] = "Professor não encontrado.";
    header("Location: professor-index.php");
    exit;
}

$p = mysqli_fetch_assoc($q);
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <?php include 'mensagem.php'; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Editar Professor</h4>
            <a href="professor-index.php" class="btn btn-danger">Voltar</a>
        </div>

        <div class="card-body">

            <form action="professor-acoes.php" method="POST">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input 
                        type="text" 
                        name="nome" 
                        value="<?= htmlspecialchars($p['nome']) ?>" 
                        class="form-control" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="<?= htmlspecialchars($p['email']) ?>" 
                        class="form-control"
                    >
                </div>

                <button type="submit" name="update_professor" class="btn btn-primary w-100">
                    Atualizar
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
