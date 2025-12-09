<?php
/**
 * Script de Teste de Conexão com Banco de Dados
 * MasterClass Studio
 */

// Habilitar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definir header HTML
header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Conexão - MasterClass Studio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #121212 0%, #1e1e1e 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            max-width: 600px;
            width: 100%;
            background: #1e1e1e;
            border: 1px solid #333333;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        }

        h1 {
            color: #d4af37;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 1.75rem;
        }

        .test-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #121212;
            border-radius: 8px;
            border-left: 4px solid #d4af37;
        }

        .test-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #d4af37;
            font-size: 1.1rem;
        }

        .test-result {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 0.5rem;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }

        .success {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4caf50;
            color: #4caf50;
        }

        .error {
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            color: #f44336;
        }

        .warning {
            background: rgba(255, 152, 0, 0.1);
            border: 1px solid #ff9800;
            color: #ff9800;
        }

        .info {
            background: rgba(33, 150, 243, 0.1);
            border: 1px solid #2196f3;
            color: #2196f3;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .badge-success {
            background: #4caf50;
            color: white;
        }

        .badge-error {
            background: #f44336;
            color: white;
        }

        .badge-warning {
            background: #ff9800;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #333333;
        }

        th {
            background: #2a2a2a;
            color: #d4af37;
            font-weight: 600;
        }

        tr:hover {
            background: #2a2a2a;
        }

        .footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #333333;
            color: #b0b0b0;
            font-size: 0.9rem;
        }

        .icon {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Teste de Conexão</h1>

        <?php
        // Teste 1: Verificar se o arquivo de configuração existe
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">📁</span>Arquivo de Configuração</div>';

        $config_file = __DIR__ . '/config/database.php';
        if (file_exists($config_file)) {
            echo '<div class="test-result success">✅ Arquivo config/database.php encontrado</div>';
        } else {
            echo '<div class="test-result error">❌ Arquivo config/database.php não encontrado</div>';
        }
        echo '</div>';

        // Teste 2: Incluir arquivo de configuração
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">⚙️</span>Carregamento de Configuração</div>';

        try {
            require_once __DIR__ . '/config/database.php';
            echo '<div class="test-result success">✅ Arquivo de configuração carregado com sucesso</div>';
            echo '<div class="test-result info">Banco: ' . DB_NAME . ' | Host: ' . DB_HOST . ' | Usuário: ' . DB_USER . '</div>';
        } catch (Exception $e) {
            echo '<div class="test-result error">❌ Erro ao carregar configuração: ' . $e->getMessage() . '</div>';
            exit;
        }
        echo '</div>';

        // Teste 3: Conectar ao banco de dados
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">🗄️</span>Conexão com Banco de Dados</div>';

        try {
            $conn = getDBConnection();
            echo '<div class="test-result success">✅ Conexão com banco de dados estabelecida</div>';
            echo '<div class="test-result info">Versão MySQL: ' . $conn->server_info . '</div>';
        } catch (Exception $e) {
            echo '<div class="test-result error">❌ Erro ao conectar: ' . $e->getMessage() . '</div>';
            exit;
        }
        echo '</div>';

        // Teste 4: Verificar tabelas
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">📊</span>Tabelas do Banco</div>';

        $tables = ['users', 'leads', 'courses', 'lessons', 'enrollments', 'lesson_progress'];
        $result = $conn->query("SHOW TABLES FROM " . DB_NAME);
        $existing_tables = [];

        while ($row = $result->fetch_row()) {
            $existing_tables[] = $row[0];
        }

        echo '<table>';
        echo '<tr><th>Tabela</th><th>Status</th></tr>';

        foreach ($tables as $table) {
            $status = in_array($table, $existing_tables) ? '✅ Existe' : '❌ Não encontrada';
            $class = in_array($table, $existing_tables) ? 'success' : 'error';
            echo '<tr>';
            echo '<td>' . $table . '</td>';
            echo '<td><span class="status-badge badge-' . ($class === 'success' ? 'success' : 'error') . '">' . $status . '</span></td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';

        // Teste 5: Contar registros
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">📈</span>Dados nas Tabelas</div>';

        $tables_data = [
            'users' => 'Usuários',
            'leads' => 'Leads',
            'courses' => 'Cursos',
            'lessons' => 'Aulas',
            'enrollments' => 'Inscrições'
        ];

        echo '<table>';
        echo '<tr><th>Tabela</th><th>Quantidade</th></tr>';

        foreach ($tables_data as $table => $label) {
            try {
                $result = fetchOne("SELECT COUNT(*) as count FROM $table");
                $count = $result['count'] ?? 0;
                echo '<tr>';
                echo '<td>' . $label . '</td>';
                echo '<td><strong>' . $count . '</strong></td>';
                echo '</tr>';
            } catch (Exception $e) {
                echo '<tr>';
                echo '<td>' . $label . '</td>';
                echo '<td><span class="status-badge badge-error">Erro</span></td>';
                echo '</tr>';
            }
        }
        echo '</table>';
        echo '</div>';

        // Teste 6: Verificar usuário admin
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">👤</span>Usuário Administrador</div>';

        try {
            $admin = fetchOne("SELECT id, email, role FROM users WHERE role = 'admin' LIMIT 1");
            if ($admin) {
                echo '<div class="test-result success">✅ Usuário admin encontrado</div>';
                echo '<div class="test-result info">Email: ' . htmlspecialchars($admin['email']) . '</div>';
                echo '<div class="test-result warning">⚠️ Altere a senha do admin no painel de administração</div>';
            } else {
                echo '<div class="test-result error">❌ Nenhum usuário admin encontrado</div>';
                echo '<div class="test-result warning">Crie um usuário admin manualmente no phpMyAdmin</div>';
            }
        } catch (Exception $e) {
            echo '<div class="test-result error">❌ Erro ao verificar admin: ' . $e->getMessage() . '</div>';
        }
        echo '</div>';

        // Teste 7: Verificar cursos
        echo '<div class="test-section">';
        echo '<div class="test-title"><span class="icon">📚</span>Cursos Disponíveis</div>';

        try {
            $courses = fetchAll("SELECT id, title, category, price FROM courses LIMIT 5");
            if (!empty($courses)) {
                echo '<div class="test-result success">✅ ' . count($courses) . ' curso(s) encontrado(s)</div>';
                echo '<table>';
                echo '<tr><th>Título</th><th>Categoria</th><th>Preço</th></tr>';
                foreach ($courses as $course) {
                    $price = $course['price'] > 0 ? 'R$ ' . number_format($course['price'], 2, ',', '.') : 'Grátis';
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($course['title']) . '</td>';
                    echo '<td>' . htmlspecialchars($course['category']) . '</td>';
                    echo '<td>' . $price . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<div class="test-result warning">⚠️ Nenhum curso encontrado. Adicione cursos no painel admin.</div>';
            }
        } catch (Exception $e) {
            echo '<div class="test-result error">❌ Erro ao verificar cursos: ' . $e->getMessage() . '</div>';
        }
        echo '</div>';

        // Resumo Final
        echo '<div class="test-section" style="border-left-color: #4caf50;">';
        echo '<div class="test-title"><span class="icon">✅</span>Resumo</div>';
        echo '<div class="test-result success">🎉 Banco de dados configurado com sucesso!</div>';
        echo '<div class="test-result info">Você pode acessar:<br>';
        echo '• Landing page: <a href="/" style="color: #d4af37;">http://localhost/masterclass-studio/</a><br>';
        echo '• Login: <a href="/login.php" style="color: #d4af37;">http://localhost/masterclass-studio/login.php</a><br>';
        echo '• Admin: <a href="/admin/" style="color: #d4af37;">http://localhost/masterclass-studio/admin/</a><br>';
        echo '• Resultados: <a href="/results.html" style="color: #d4af37;">http://localhost/masterclass-studio/results.html</a>';
        echo '</div>';
        echo '</div>';

        // Footer
        echo '<div class="footer">';
        echo '<p>MasterClass Studio - Teste de Conexão</p>';
        echo '<p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>';
        echo '</div>';
        ?>
    </div>
</body>
</html>
