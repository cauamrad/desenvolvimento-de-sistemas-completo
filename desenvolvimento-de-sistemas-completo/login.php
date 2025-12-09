<?php
session_start();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 400px;">
    
    <?php if(isset($_SESSION['mensagem'])): ?>
        <div class="alert alert-danger text-center">
            <?= $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow">
        <h3 class="text-center mb-3">Entrar</h3>

        <form action="validar-login.php" method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Login</button>

        </form>
    </div>
</div>

</body>
</html>
