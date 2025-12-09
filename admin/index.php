<?php
/**
 * Painel Administrativo
 * MasterClass Studio
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Verificar se é admin
Auth::requireAdmin();

$user = Auth::getCurrentUser();

// Obter estatísticas
$total_users = fetchOne("SELECT COUNT(*) as count FROM users");
$total_leads = fetchOne("SELECT COUNT(*) as count FROM leads");
$total_courses = fetchOne("SELECT COUNT(*) as count FROM courses");
$total_enrollments = fetchOne("SELECT COUNT(*) as count FROM enrollments");

// Obter cursos
$courses = fetchAll("SELECT * FROM courses ORDER BY created_at DESC LIMIT 10");

// Obter leads recentes
$recent_leads = fetchAll("SELECT * FROM leads ORDER BY created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - MasterClass Studio</title>
    
    <link rel="stylesheet" href="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Admin -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-sidebar-logo">MasterClass</div>
                <div class="admin-sidebar-subtitle">Painel Admin</div>
            </div>

            <nav class="admin-nav">
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="#cursos">Cursos</a></li>
                <li><a href="#aulas">Aulas</a></li>
                <li><a href="#usuarios">Usuários</a></li>
                <li><a href="#leads">Leads</a></li>
                <li><a href="#relatorios">Relatórios</a></li>
                <li><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/api/logout.php">Sair</a></li>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Painel Administrativo</h1>
                <div class="admin-actions">
                    <button class="btn btn-primary btn-sm">+ Novo Curso</button>
                    <button class="btn btn-secondary btn-sm">Exportar Dados</button>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="admin-stats">
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">■</div>
                    <div class="admin-stat-value"><?php echo $total_users['count']; ?></div>
                    <div class="admin-stat-label">Usuários</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">■</div>
                    <div class="admin-stat-value"><?php echo $total_leads['count']; ?></div>
                    <div class="admin-stat-label">Leads</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">■</div>
                    <div class="admin-stat-value"><?php echo $total_courses['count']; ?></div>
                    <div class="admin-stat-label">Cursos</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-icon">■</div>
                    <div class="admin-stat-value"><?php echo $total_enrollments['count']; ?></div>
                    <div class="admin-stat-label">Inscrições</div>
                </div>
            </div>

            <!-- Cursos -->
            <section id="cursos">
                <h2>Cursos Recentes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Instrutor</th>
                            <th>Preço</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($course['title']); ?></td>
                                <td><?php echo htmlspecialchars($course['category']); ?></td>
                                <td><?php echo htmlspecialchars($course['instructor_name']); ?></td>
                                <td>
                                    <?php echo $course['is_free'] ? 'Grátis' : 'R$ ' . number_format($course['price'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    <span class="badge badge-success">Ativo</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon edit" title="Editar">✏️</button>
                                        <button class="btn-icon delete" title="Deletar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <!-- Leads -->
            <section id="leads" style="margin-top: 3rem;">
                <h2>Leads Recentes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Interesse</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_leads as $lead): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($lead['name']); ?></td>
                                <td><?php echo htmlspecialchars($lead['email']); ?></td>
                                <td><?php echo htmlspecialchars($lead['interest']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($lead['created_at'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $lead['converted'] ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo $lead['converted'] ? 'Convertido' : 'Pendente'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-icon edit" title="Editar">✏️</button>
                                        <button class="btn-icon delete" title="Deletar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script src="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/js/utils.js"></script>
</body>
</html>
