<?php
/**
 * Dashboard do Aluno VIP
 * MasterClass Studio
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Verificar autenticação
Auth::requireAuth();

$user = Auth::getCurrentUser();

// Obter estatísticas
$enrollments = fetchAll(
    "SELECT COUNT(*) as count FROM enrollments WHERE user_id = ?",
    [$user['id']],
    'i'
);
$total_courses = $enrollments[0]['count'] ?? 0;

$completed = fetchAll(
    "SELECT COUNT(*) as count FROM enrollments WHERE user_id = ? AND completed_at IS NOT NULL",
    [$user['id']],
    'i'
);
$completed_courses = $completed[0]['count'] ?? 0;

// Obter cursos inscritos
$my_courses = fetchAll(
    "SELECT c.*, e.enrolled_at, e.completed_at FROM courses c 
     INNER JOIN enrollments e ON c.id = e.course_id 
     WHERE e.user_id = ? 
     ORDER BY e.enrolled_at DESC",
    [$user['id']],
    'i'
);

// Obter aulas disponíveis
$lessons = fetchAll(
    "SELECT l.*, c.title as course_title FROM lessons l 
     INNER JOIN courses c ON l.course_id = c.id 
     INNER JOIN enrollments e ON c.id = e.course_id 
     WHERE e.user_id = ? 
     ORDER BY l.course_id, l.order_num",
    [$user['id']],
    'i'
);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MasterClass Studio</title>
    
    <link rel="stylesheet" href="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">MasterClass</div>
            </div>

            <nav class="sidebar-nav">
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="#cursos">Meus Cursos</a></li>
                <li><a href="#aulas">Aulas</a></li>
                <li><a href="#perfil">Perfil</a></li>
                <li><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/api/logout.php">Sair</a></li>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                </div>
                <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/api/logout.php" class="btn btn-dark" style="width: 100%; text-align: center;">Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard-header">
                <h1>Bem-vindo, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <div>
                    <span class="text-muted">Última atualização: <?php echo date('d/m/Y H:i'); ?></span>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">■</div>
                    <div class="stat-value"><?php echo $total_courses; ?></div>
                    <div class="stat-label">Cursos Inscritos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">■</div>
                    <div class="stat-value"><?php echo $completed_courses; ?></div>
                    <div class="stat-label">Cursos Completos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">■</div>
                    <div class="stat-value"><?php echo count($lessons); ?></div>
                    <div class="stat-label">Aulas Disponíveis</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">■</div>
                    <div class="stat-value">VIP</div>
                    <div class="stat-label">Status</div>
                </div>
            </div>

            <!-- Cursos Inscritos -->
            <section class="enrolled-courses" id="cursos">
                <h2>Meus Cursos</h2>
                
                <?php if (empty($my_courses)): ?>
                    <div class="card">
                        <p class="text-center text-muted">Você ainda não está inscrito em nenhum curso.</p>
                        <div class="text-center mt-3">
                            <a href="/" class="btn btn-primary">Explorar Cursos</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="courses-list">
                        <?php foreach ($my_courses as $course): ?>
                            <div class="course-item">
                                <div class="course-item-image">
                                    <?php
                                    $emojis = [
                                        'Fotografia' => '📷',
                                        'Negócios' => '💼',
                                        'Culinária' => '👨‍🍳',
                                        'Moda' => '👗',
                                        'Artes' => '🎨'
                                    ];
                                    echo $emojis[$course['category']] ?? '⭐';
                                    ?>
                                </div>
                                <div class="course-item-content">
                                    <h3 class="course-item-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                    <p class="course-item-instructor"><?php echo htmlspecialchars($course['instructor_name']); ?></p>
                                    
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 45%"></div>
                                    </div>
                                    <p class="progress-text">45% completo</p>
                                    
                                    <div class="course-item-footer">
                                        <a href="#" class="btn btn-primary btn-sm">Continuar</a>
                                        <a href="#" class="btn btn-secondary btn-sm">Detalhes</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Aulas -->
            <section class="enrolled-courses" id="aulas">
                <h2>Aulas Disponíveis</h2>
                
                <?php if (empty($lessons)): ?>
                    <div class="card">
                        <p class="text-center text-muted">Nenhuma aula disponível no momento.</p>
                    </div>
                <?php else: ?>
                    <table class="lessons-table">
                        <thead>
                            <tr>
                                <th>Aula</th>
                                <th>Curso</th>
                                <th>Duração</th>
                                <th>Status</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lessons as $lesson): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lesson['title']); ?></td>
                                    <td><?php echo htmlspecialchars($lesson['course_title']); ?></td>
                                    <td><?php echo $lesson['duration']; ?> min</td>
                                    <td>
                                        <span class="lesson-status pending">
                                            ⏳ Pendente
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-primary btn-sm">Assistir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <!-- Modal de Vídeo -->
    <div class="video-modal" id="videoModal">
        <div class="video-modal-content">
            <button class="modal-close" onclick="document.getElementById('videoModal').classList.remove('active')">✕</button>
            <div class="video-container">
                <iframe src="" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <script src="<?php echo dirname(dirname($_SERVER['PHP_SELF'])); ?>/assets/js/utils.js"></script>
    <script>
        // Abrir modal de vídeo
        document.querySelectorAll('[data-video]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const videoUrl = this.getAttribute('data-video');
                const modal = document.getElementById('videoModal');
                modal.querySelector('iframe').src = videoUrl;
                modal.classList.add('active');
            });
        });
    </script>
</body>
</html>
