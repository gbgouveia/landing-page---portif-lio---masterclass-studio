<?php
/**
 * Configuração do Banco de Dados MySQL
 * MasterClass Studio
 */

// Habilitar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurações do Banco de Dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'masterclass_studio');
define('DB_PORT', 3306);

// Configurações de aplicação
define('APP_NAME', 'MasterClass Studio');
define('APP_URL', 'http://localhost');
define('JWT_SECRET', 'your_jwt_secret_key_change_in_production');
define('SESSION_TIMEOUT', 3600); // 1 hora

// Cores do tema
define('COLOR_PRIMARY', '#d4af37'); // Dourado
define('COLOR_DARK', '#121212');   // Grafite

// Variável global para conexão
$GLOBALS['db_connection'] = null;

/**
 * Obter conexão com o banco de dados
 * Usa singleton para evitar múltiplas conexões
 */
function getDBConnection() {
    // Se já existe conexão, retorna a existente
    if ($GLOBALS['db_connection'] !== null) {
        return $GLOBALS['db_connection'];
    }

    try {
        // Criar nova conexão
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        // Verificar erro de conexão
        if ($conn->connect_error) {
            throw new Exception("Erro de conexão: " . $conn->connect_error);
        }
        
        // Configurar charset
        $conn->set_charset("utf8mb4");
        
        // Armazenar conexão global
        $GLOBALS['db_connection'] = $conn;
        
        return $conn;
    } catch (Exception $e) {
        die("❌ Erro ao conectar ao banco de dados: " . $e->getMessage());
    }
}

/**
 * Executar query com prepared statement
 */
function executeQuery($query, $params = [], $types = '') {
    try {
        $conn = getDBConnection();
        
        // Preparar statement
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            throw new Exception("Erro ao preparar query: " . $conn->error);
        }
        
        // Bind parameters se houver
        if (!empty($params) && !empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        
        // Executar
        if (!$stmt->execute()) {
            throw new Exception("Erro ao executar query: " . $stmt->error);
        }
        
        return $stmt;
    } catch (Exception $e) {
        die("❌ Erro na query: " . $e->getMessage());
    }
}

/**
 * Buscar um resultado (uma linha)
 */
function fetchOne($query, $params = [], $types = '') {
    try {
        $stmt = executeQuery($query, $params, $types);
        $result = $stmt->get_result();
        
        if (!$result) {
            throw new Exception("Erro ao obter resultado: " . $stmt->error);
        }
        
        $row = $result->fetch_assoc();
        $stmt->close();
        
        return $row;
    } catch (Exception $e) {
        die("❌ Erro ao buscar um resultado: " . $e->getMessage());
    }
}

/**
 * Buscar múltiplos resultados
 */
function fetchAll($query, $params = [], $types = '') {
    try {
        $stmt = executeQuery($query, $params, $types);
        $result = $stmt->get_result();
        
        if (!$result) {
            throw new Exception("Erro ao obter resultado: " . $stmt->error);
        }
        
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        
        $stmt->close();
        
        return $rows;
    } catch (Exception $e) {
        die("❌ Erro ao buscar múltiplos resultados: " . $e->getMessage());
    }
}

/**
 * Executar query sem retorno (INSERT, UPDATE, DELETE)
 */
function executeUpdate($query, $params = [], $types = '') {
    try {
        $stmt = executeQuery($query, $params, $types);
        $affected_rows = $stmt->affected_rows;
        $stmt->close();
        
        return $affected_rows;
    } catch (Exception $e) {
        die("❌ Erro ao executar atualização: " . $e->getMessage());
    }
}

/**
 * Obter último ID inserido
 */
function getLastInsertId() {
    $conn = getDBConnection();
    return $conn->insert_id;
}

/**
 * Fechar conexão (opcional)
 */
function closeDBConnection() {
    if ($GLOBALS['db_connection'] !== null) {
        $GLOBALS['db_connection']->close();
        $GLOBALS['db_connection'] = null;
    }
}

// Fechar conexão ao finalizar o script
register_shutdown_function('closeDBConnection');
?>
