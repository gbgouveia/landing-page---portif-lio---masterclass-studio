<?php
/**
 * Página de Login
 * MasterClass Studio
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// Se já está logado, redirecionar
if (Auth::isAuthenticated()) {
    header('Location: ' . dirname($_SERVER['PHP_SELF']) . '/dashboard/index.php');
    exit;
}

$error = '';
$success = '';

// Processar login via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email e senha são obrigatórios';
    } else {
        $result = Auth::login($email, $password);
        if ($result['success']) {
            header('Location: ' . dirname($_SERVER['PHP_SELF']) . '/dashboard/index.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MasterClass Studio</title>
    
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>Login</h1>
                <p>Acesse sua conta MasterClass Studio</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error show"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Lembrar-me</label>
                </div>

                <button type="submit" class="btn-submit">Entrar</button>
            </form>

            <div class="auth-divider">
                <span>Não tem conta?</span>
            </div>

            <div class="auth-footer">
                <p><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/register.php">Criar nova conta</a></p>
                <p><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/index.php">Voltar para Home</a></p>
            </div>
        </div>
    </div>

    <script src="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/js/utils.js"></script>
</body>
</html>
