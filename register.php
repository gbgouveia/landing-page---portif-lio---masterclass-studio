<?php
/**
 * Página de Registro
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

// Processar registro via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $interest = $_POST['interest'] ?? '';
    
    // Validações
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Nome, email e senha são obrigatórios';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email inválido';
    } elseif (strlen($password) < 6) {
        $error = 'Senha deve ter no mínimo 6 caracteres';
    } elseif ($password !== $confirm_password) {
        $error = 'As senhas não conferem';
    } else {
        $result = Auth::register($email, $password, $name, $interest);
        if ($result['success']) {
            $success = 'Conta criada com sucesso! Redirecionando...';
            // Fazer login automático
            Auth::login($email, $password);
            header('Refresh: 2; url=' . dirname($_SERVER['PHP_SELF']) . '/dashboard/index.php');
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
    <title>Registro - MasterClass Studio</title>
    
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/auth.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>Criar Conta</h1>
                <p>Junte-se à comunidade MasterClass Studio</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error show"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success show"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="name">Nome Completo</label>
                    <input type="text" id="name" name="name" placeholder="João Silva" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>

                <div class="form-group">
                    <label for="interest">Área de Interesse</label>
                    <select id="interest" name="interest">
                        <option value="">Selecione uma opção</option>
                        <option value="Fotografia">Fotografia</option>
                        <option value="Negócios">Negócios</option>
                        <option value="Culinária">Culinária</option>
                        <option value="Moda">Moda</option>
                        <option value="Artes">Artes</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmar Senha</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">Concordo com os termos de uso</label>
                </div>

                <button type="submit" class="btn-submit">Criar Conta</button>
            </form>

            <div class="auth-divider">
                <span>Já tem conta?</span>
            </div>

            <div class="auth-footer">
                <p><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/login.php">Fazer login</a></p>
                <p><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/index.php">Voltar para Home</a></p>
            </div>
        </div>
    </div>

    <script src="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/js/utils.js"></script>
</body>
</html>
