-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS masterclass_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE masterclass_studio;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    interest VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    is_vip BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- Tabela de leads
CREATE TABLE IF NOT EXISTS leads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    interest VARCHAR(255),
    converted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created (created_at)
);

-- Tabela de cursos
CREATE TABLE IF NOT EXISTS courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    instructor_name VARCHAR(255),
    instructor_bio TEXT,
    instructor_image VARCHAR(255),
    thumbnail VARCHAR(255),
    price DECIMAL(10, 2),
    is_free BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category)
);

-- Tabela de aulas
CREATE TABLE IF NOT EXISTS lessons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    video_url VARCHAR(255),
    duration INT,
    order_num INT,
    is_free BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
);

-- Tabela de inscrições do usuário em cursos
CREATE TABLE IF NOT EXISTS enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    INDEX idx_user (user_id),
    INDEX idx_course (course_id)
);

-- Tabela de progresso do usuário nas aulas
CREATE TABLE IF NOT EXISTS lesson_progress (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    watched_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    INDEX idx_user (user_id)
);

-- Inserir usuário admin padrão
INSERT INTO users (email, password, name, role) VALUES 
('admin@masterclass.com', '$2y$10$YourHashedPasswordHere', 'Administrador', 'admin');

-- Inserir cursos de exemplo
INSERT INTO courses (title, description, category, instructor_name, instructor_bio, price, is_free) VALUES 
('Fotografia Profissional', 'Aprenda técnicas avançadas de fotografia com especialistas', 'Fotografia', 'João Silva', 'Fotógrafo premiado com 15 anos de experiência', 297.00, FALSE),
('Marketing Digital Estratégico', 'Domine as estratégias de marketing digital moderno', 'Negócios', 'Maria Santos', 'Especialista em marketing com cases de sucesso', 397.00, FALSE),
('Culinária Premium', 'Técnicas culinárias de chefs renomados', 'Culinária', 'Chef Carlos', 'Chef executivo com experiência internacional', 497.00, FALSE),
('Moda e Estilo', 'Crie seu próprio estilo com consultoria de moda', 'Moda', 'Ana Costa', 'Consultora de moda e personal stylist', 247.00, FALSE),
('Artes Visuais Contemporâneas', 'Explore técnicas de artes visuais modernas', 'Artes', 'Pedro Oliveira', 'Artista plástico e professor universitário', 347.00, FALSE);

-- Inserir aulas de exemplo para o primeiro curso
INSERT INTO lessons (course_id, title, description, duration, order_num, is_free) VALUES 
(1, 'Introdução à Fotografia', 'Conceitos básicos e equipamentos', 45, 1, TRUE),
(1, 'Composição e Enquadramento', 'Técnicas de composição profissional', 60, 2, FALSE),
(1, 'Iluminação Avançada', 'Dominar a iluminação em estúdio', 75, 3, FALSE);
