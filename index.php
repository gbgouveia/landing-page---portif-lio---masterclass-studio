<?php
/**
 * Landing Page Principal
 * MasterClass Studio
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// Obter cursos para exibição
$courses = fetchAll("SELECT * FROM courses LIMIT 5");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MasterClass Studio - Cursos Premium</title>
    <meta name="description" content="Aprenda com especialistas que vivem o que ensinam. Cursos premium de fotografia, negócios, culinária, moda e artes.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='75' font-size='75' fill='%23d4af37'>★</text></svg>">
    
    <!-- CSS Global -->
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/css/landing.css">
</head>
<body>
    <!-- Header e Navegação -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">MasterClass Studio</div>
                <ul class="nav-links">
                    <li><a href="#cursos">Cursos</a></li>
                    <li><a href="#beneficios">Benefícios</a></li>
                    <li><a href="#instrutor">Instrutor</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
                <div class="nav-buttons">
                    <?php if (Auth::isAuthenticated()): ?>
                        <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/dashboard/index.php" class="btn btn-secondary btn-sm">Dashboard</a>
                        <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/api/logout.php" class="btn btn-dark btn-sm">Sair</a>
                    <?php else: ?>
                        <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/login.php" class="btn btn-secondary btn-sm">Login</a>
                        <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/register.php" class="btn btn-primary btn-sm">Cadastro</a>
                    <?php endif; ?>
                </div>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Aprenda com Especialistas que Vivem o que Ensinam</h1>
            <p>Cursos premium de fotografia, negócios, culinária, moda e artes. Transforme suas habilidades com os melhores instrutores do mercado.</p>
            <div class="hero-buttons">
                <a href="#contato" class="btn btn-primary btn-lg">Acessar MasterClass</a>
                <a href="#cursos" class="btn btn-secondary btn-lg">Explorar Cursos</a>
            </div>
        </div>
    </section>

    <!-- Seção de Cursos Destaque -->
    <section class="courses-section" id="cursos">
        <div class="container">
            <div class="section-title">
                <h2>Cursos em Destaque</h2>
                <p>Escolha entre nossos cursos premium desenvolvidos por especialistas renomados</p>
            </div>

            <div class="carousel">
                <div class="carousel-container">
                    <?php foreach ($courses as $course): ?>
                        <div class="carousel-item">
                            <div class="course-card">
                                <div class="course-image">
                                    <div class="course-icon">★</div>
                                </div>
                                <div class="course-content">
                                    <div class="course-category"><?php echo htmlspecialchars($course['category']); ?></div>
                                    <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                    <p class="course-instructor">por <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                                    <p class="course-description"><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                                    <div class="course-footer">
                                        <div class="course-price <?php echo $course['is_free'] ? 'free' : ''; ?>">
                                            <?php echo $course['is_free'] ? 'Grátis' : 'R$ ' . number_format($course['price'], 2, ',', '.'); ?>
                                        </div>
                                        <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/login.php" class="btn btn-primary btn-sm">Acessar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="carousel-controls">
                <button class="carousel-btn" data-carousel-prev>←</button>
                <button class="carousel-btn" data-carousel-next>→</button>
            </div>
        </div>
    </section>

    <!-- Seção O Que Você Vai Aprender -->
    <section class="benefits-section" id="beneficios">
        <div class="container">
            <div class="section-title">
                <h2>O Que Você Vai Aprender</h2>
                <p>Habilidades práticas e conhecimento profundo com os melhores especialistas</p>
            </div>

            <div class="benefits-grid">
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Técnicas Avançadas</h3>
                    <p>Domine as técnicas mais modernas e eficazes da sua área de interesse</p>
                </div>
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Comunidade Exclusiva</h3>
                    <p>Conecte-se com profissionais e entusiastas da mesma área</p>
                </div>
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Conteúdo Atualizado</h3>
                    <p>Acesso a materiais sempre atualizados com as tendências do mercado</p>
                </div>
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Certificados</h3>
                    <p>Receba certificados reconhecidos ao completar seus cursos</p>
                </div>
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Aprenda no Seu Ritmo</h3>
                    <p>Acesso vitalício aos cursos com flexibilidade total</p>
                </div>
                <div class="benefit-card" data-animate="fade-in">
                    <div class="benefit-icon">▸</div>
                    <h3>Projetos Práticos</h3>
                    <p>Trabalhe em projetos reais e construa seu portfólio</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção Sobre o Instrutor -->
    <section class="instructor-section" id="instrutor">
        <div class="container">
            <div class="instructor-container">
                <div class="instructor-image">
                    <div class="image-placeholder">Foto do Instrutor</div>
                </div>
                <div class="instructor-content">
                    <h2>Aprenda com os Melhores</h2>
                    <p class="instructor-bio">
                        Nossos instrutores são profissionais renomados com anos de experiência no mercado. 
                        Cada um deles é apaixonado por compartilhar conhecimento e ajudar seus alunos a alcançarem 
                        seus objetivos. Com uma abordagem prática e didática, eles tornam o aprendizado acessível 
                        e envolvente para todos os níveis.
                    </p>
                    <p class="instructor-bio">
                        Além das aulas, você terá acesso a materiais complementares, exercícios práticos e 
                        suporte direto dos instrutores para tirar dúvidas e receber feedback personalizado.
                    </p>
                    <a href="#contato" class="btn btn-primary btn-lg">Acessar Aula Grátis</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de Captura de Lead -->
    <section class="lead-section" id="contato">
        <div class="container">
            <div class="lead-form-container">
                <h2>Comece Sua Jornada Hoje</h2>
                <p>Preencha o formulário abaixo e receba acesso a uma aula grátis + dicas exclusivas</p>
                
                <form id="leadForm" class="auth-form">
                    <div class="form-success"></div>
                    <div class="form-error"></div>
                    
                    <div class="form-group">
                        <label for="name">Nome Completo</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="interest">Área de Interesse</label>
                        <select id="interest" name="interest" required>
                            <option value="">Selecione uma opção</option>
                            <option value="Fotografia">Fotografia</option>
                            <option value="Negócios">Negócios</option>
                            <option value="Culinária">Culinária</option>
                            <option value="Moda">Moda</option>
                            <option value="Artes">Artes</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">Acessar Aula Grátis</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MasterClass Studio</h3>
                    <p>Cursos premium para transformar sua carreira e suas habilidades.</p>
                </div>
                <div class="footer-section">
                    <h3>Links Rápidos</h3>
                    <ul>
                        <li><a href="#cursos">Cursos</a></li>
                        <li><a href="#beneficios">Benefícios</a></li>
                        <li><a href="#instrutor">Instrutores</a></li>
                        <li><a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>/login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Suporte</h3>
                    <ul>
                        <li><a href="#">Contato</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Termos de Uso</a></li>
                        <li><a href="#">Privacidade</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Redes Sociais</h3>
                    <ul>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">LinkedIn</a></li>
                        <li><a href="#">YouTube</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 MasterClass Studio. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/js/utils.js"></script>
    <script src="<?php echo dirname($_SERVER['PHP_SELF']); ?>/assets/js/landing.js"></script>
</body>
</html>
