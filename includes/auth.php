<?php
/**
 * Funções de Autenticação
 * MasterClass Studio
 */

session_start();

require_once __DIR__ . '/../config/database.php';

class Auth {
    
    /**
     * Registrar novo usuário
     */
    public static function register($email, $password, $name, $interest = '') {
        try {
            // Verificar se email já existe
            $existing = fetchOne(
                "SELECT id FROM users WHERE email = ?",
                [$email],
                's'
            );
            
            if ($existing) {
                return ['success' => false, 'message' => 'Email já cadastrado'];
            }
            
            // Hash da senha
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            // Inserir usuário
            $conn = getDBConnection();
            $stmt = $conn->prepare(
                "INSERT INTO users (email, password, name, interest, created_at) VALUES (?, ?, ?, ?, NOW())"
            );
            $stmt->bind_param('ssss', $email, $hashedPassword, $name, $interest);
            
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Usuário registrado com sucesso'];
            } else {
                return ['success' => false, 'message' => 'Erro ao registrar usuário'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Login do usuário
     */
    public static function login($email, $password) {
        try {
            $user = fetchOne(
                "SELECT id, email, password, name, role FROM users WHERE email = ?",
                [$email],
                's'
            );
            
            if (!$user) {
                return ['success' => false, 'message' => 'Email ou senha inválidos'];
            }
            
            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Email ou senha inválidos'];
            }
            
            // Definir sessão
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            return ['success' => true, 'message' => 'Login realizado com sucesso'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Logout do usuário
     */
    public static function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logout realizado'];
    }
    
    /**
     * Verificar se usuário está autenticado
     */
    public static function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Verificar se usuário é administrador
     */
    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    /**
     * Obter dados do usuário autenticado
     */
    public static function getCurrentUser() {
        if (!self::isAuthenticated()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role']
        ];
    }
    
    /**
     * Redirecionar se não autenticado
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            header('Location: /login.php');
            exit;
        }
    }
    
    /**
     * Redirecionar se não é admin
     */
    public static function requireAdmin() {
        if (!self::isAdmin()) {
            header('Location: /');
            exit;
        }
    }
    
    /**
     * Capturar lead
     */
    public static function captureLead($name, $email, $interest) {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare(
                "INSERT INTO leads (name, email, interest, created_at) VALUES (?, ?, ?, NOW())"
            );
            $stmt->bind_param('sss', $name, $email, $interest);
            
            if ($stmt->execute()) {
                // Enviar email de boas-vindas (simulado)
                self::sendWelcomeEmail($email, $name);
                return ['success' => true, 'message' => 'Lead capturado com sucesso'];
            } else {
                return ['success' => false, 'message' => 'Erro ao capturar lead'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Enviar email de boas-vindas (simulado)
     */
    private static function sendWelcomeEmail($email, $name) {
        $subject = "Bem-vindo ao MasterClass Studio!";
        $message = "Olá $name,\n\nObrigado por se interessar em nossos cursos premium.\n\nEm breve você receberá mais informações.\n\nAtenciosamente,\nMasterClass Studio";
        
        // Implementar envio real de email aqui
        // mail($email, $subject, $message);
    }
}
?>
