# 🗄️ Comandos para Criar o Banco de Dados
## MasterClass Studio

---

## 📋 Opção 1: Copiar e Colar Todos os Comandos

Se você quer criar tudo de uma vez, copie e cole TODOS esses comandos no terminal MySQL:

```sql
-- ==========================================
-- CRIAR BANCO DE DADOS
-- ==========================================

CREATE DATABASE IF NOT EXISTS masterclass_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE masterclass_studio;

-- ==========================================
-- CRIAR TABELA: users (Usuários)
-- ==========================================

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

-- ==========================================
-- CRIAR TABELA: leads (Leads Capturados)
-- ==========================================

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

-- ==========================================
-- CRIAR TABELA: courses (Cursos)
-- ==========================================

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

-- ==========================================
-- CRIAR TABELA: lessons (Aulas)
-- ==========================================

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

-- ==========================================
-- CRIAR TABELA: enrollments (Inscrições)
-- ==========================================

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

-- ==========================================
-- CRIAR TABELA: lesson_progress (Progresso)
-- ==========================================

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

-- ==========================================
-- INSERIR USUÁRIO ADMIN
-- ==========================================

INSERT INTO users (email, password, name, role) VALUES 
('admin@masterclass.com', '$2y$10$YourHashedPasswordHere', 'Administrador', 'admin');

-- ==========================================
-- INSERIR CURSOS DE EXEMPLO
-- ==========================================

INSERT INTO courses (title, description, category, instructor_name, instructor_bio, price, is_free) VALUES 
('Fotografia Profissional', 'Aprenda técnicas avançadas de fotografia com especialistas', 'Fotografia', 'João Silva', 'Fotógrafo premiado com 15 anos de experiência', 297.00, FALSE),
('Marketing Digital Estratégico', 'Domine as estratégias de marketing digital moderno', 'Negócios', 'Maria Santos', 'Especialista em marketing com cases de sucesso', 397.00, FALSE),
('Culinária Premium', 'Técnicas culinárias de chefs renomados', 'Culinária', 'Chef Carlos', 'Chef executivo com experiência internacional', 497.00, FALSE),
('Moda e Estilo', 'Crie seu próprio estilo com consultoria de moda', 'Moda', 'Ana Costa', 'Consultora de moda e personal stylist', 247.00, FALSE),
('Artes Visuais Contemporâneas', 'Explore técnicas de artes visuais modernas', 'Artes', 'Pedro Oliveira', 'Artista plástico e professor universitário', 347.00, FALSE);

-- ==========================================
-- INSERIR AULAS DE EXEMPLO
-- ==========================================

INSERT INTO lessons (course_id, title, description, duration, order_num, is_free) VALUES 
(1, 'Introdução à Fotografia', 'Conceitos básicos e equipamentos', 45, 1, TRUE),
(1, 'Composição e Enquadramento', 'Técnicas de composição profissional', 60, 2, FALSE),
(1, 'Iluminação Avançada', 'Dominar a iluminação em estúdio', 75, 3, FALSE);

-- ==========================================
-- VERIFICAR DADOS INSERIDOS
-- ==========================================

SELECT 'Usuários' as Tabela, COUNT(*) as Total FROM users
UNION ALL
SELECT 'Leads', COUNT(*) FROM leads
UNION ALL
SELECT 'Cursos', COUNT(*) FROM courses
UNION ALL
SELECT 'Aulas', COUNT(*) FROM lessons
UNION ALL
SELECT 'Inscrições', COUNT(*) FROM enrollments;
```

---

## 🖥️ Como Executar no Windows (CMD/PowerShell)

### Passo 1: Abrir CMD ou PowerShell

1. Pressione `Win + R`
2. Digite `cmd` ou `powershell`
3. Pressione **Enter**

### Passo 2: Navegar até a pasta MySQL

```bash
cd C:\xampp\mysql\bin
```

### Passo 3: Conectar ao MySQL

```bash
mysql -u root -p
```

Quando pedir senha, pressione **Enter** (deixe em branco)

### Passo 4: Copiar e Colar os Comandos

1. Copie TODOS os comandos SQL acima
2. Cole no terminal MySQL
3. Pressione **Enter**

Você deve ver: `Query OK` para cada comando

### Passo 5: Verificar Banco Criado

```sql
SHOW DATABASES;
```

Você deve ver `masterclass_studio` na lista

### Passo 6: Sair do MySQL

```sql
exit
```

---

## 🍎 Como Executar no Mac

### Passo 1: Abrir Terminal

1. Pressione `Cmd + Space`
2. Digite `terminal`
3. Pressione **Enter**

### Passo 2: Conectar ao MySQL

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
```

Quando pedir senha, pressione **Enter** (deixe em branco)

### Passo 3: Copiar e Colar os Comandos

1. Copie TODOS os comandos SQL acima
2. Cole no terminal
3. Pressione **Enter**

### Passo 4: Verificar Banco Criado

```sql
SHOW DATABASES;
```

### Passo 5: Sair

```sql
exit
```

---

## 🐧 Como Executar no Linux

### Passo 1: Abrir Terminal

Pressione `Ctrl + Alt + T`

### Passo 2: Conectar ao MySQL

```bash
/opt/lampp/bin/mysql -u root -p
```

Quando pedir senha, pressione **Enter** (deixe em branco)

### Passo 3: Copiar e Colar os Comandos

1. Copie TODOS os comandos SQL acima
2. Cole no terminal (Ctrl + Shift + V)
3. Pressione **Enter**

### Passo 4: Verificar Banco Criado

```sql
SHOW DATABASES;
```

### Passo 5: Sair

```sql
exit
```

---

## 📝 Comandos Individuais (Passo a Passo)

Se preferir executar um comando por vez:

### 1️⃣ Criar Banco de Dados

```sql
CREATE DATABASE IF NOT EXISTS masterclass_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2️⃣ Selecionar Banco

```sql
USE masterclass_studio;
```

### 3️⃣ Criar Tabela de Usuários

```sql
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
```

### 4️⃣ Criar Tabela de Leads

```sql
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
```

### 5️⃣ Criar Tabela de Cursos

```sql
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
```

### 6️⃣ Criar Tabela de Aulas

```sql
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
```

### 7️⃣ Criar Tabela de Inscrições

```sql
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
```

### 8️⃣ Criar Tabela de Progresso

```sql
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
```

### 9️⃣ Inserir Admin

```sql
INSERT INTO users (email, password, name, role) VALUES 
('admin@masterclass.com', '$2y$10$YourHashedPasswordHere', 'Administrador', 'admin');
```

### 🔟 Inserir Cursos

```sql
INSERT INTO courses (title, description, category, instructor_name, instructor_bio, price, is_free) VALUES 
('Fotografia Profissional', 'Aprenda técnicas avançadas de fotografia com especialistas', 'Fotografia', 'João Silva', 'Fotógrafo premiado com 15 anos de experiência', 297.00, FALSE),
('Marketing Digital Estratégico', 'Domine as estratégias de marketing digital moderno', 'Negócios', 'Maria Santos', 'Especialista em marketing com cases de sucesso', 397.00, FALSE),
('Culinária Premium', 'Técnicas culinárias de chefs renomados', 'Culinária', 'Chef Carlos', 'Chef executivo com experiência internacional', 497.00, FALSE),
('Moda e Estilo', 'Crie seu próprio estilo com consultoria de moda', 'Moda', 'Ana Costa', 'Consultora de moda e personal stylist', 247.00, FALSE),
('Artes Visuais Contemporâneas', 'Explore técnicas de artes visuais modernas', 'Artes', 'Pedro Oliveira', 'Artista plástico e professor universitário', 347.00, FALSE);
```

### 1️⃣1️⃣ Inserir Aulas

```sql
INSERT INTO lessons (course_id, title, description, duration, order_num, is_free) VALUES 
(1, 'Introdução à Fotografia', 'Conceitos básicos e equipamentos', 45, 1, TRUE),
(1, 'Composição e Enquadramento', 'Técnicas de composição profissional', 60, 2, FALSE),
(1, 'Iluminação Avançada', 'Dominar a iluminação em estúdio', 75, 3, FALSE);
```

### 1️⃣2️⃣ Verificar Dados

```sql
SELECT 'Usuários' as Tabela, COUNT(*) as Total FROM users
UNION ALL
SELECT 'Leads', COUNT(*) FROM leads
UNION ALL
SELECT 'Cursos', COUNT(*) FROM courses
UNION ALL
SELECT 'Aulas', COUNT(*) FROM lessons
UNION ALL
SELECT 'Inscrições', COUNT(*) FROM enrollments;
```

---

## ✅ Resultado Esperado

Após executar todos os comandos, você deve ver:

```
Tabela          Total
Usuários        1
Leads           0
Cursos          5
Aulas           3
Inscrições      0
```

---

## 🔧 Troubleshooting

### Erro: "Access denied for user 'root'@'localhost'"

**Solução:** Você digitou a senha errada. Tente novamente sem senha (deixe em branco).

### Erro: "Database 'masterclass_studio' already exists"

**Solução:** O banco já existe. Execute:
```sql
DROP DATABASE masterclass_studio;
```

Depois execute os comandos novamente.

### Erro: "Syntax error"

**Solução:** Você pode ter copiado errado. Copie os comandos novamente com cuidado.

### Erro: "Foreign key constraint fails"

**Solução:** Certifique-se de que as tabelas foram criadas na ordem correta (users, courses, lessons, enrollments, lesson_progress).

---

## 📞 Próximos Passos

Após criar o banco de dados:

1. ✅ Configure as credenciais em `config/database.php`
2. ✅ Acesse `http://localhost/masterclass-studio/test_connection.php`
3. ✅ Verifique se tudo está funcionando
4. ✅ Acesse a landing page em `http://localhost/masterclass-studio/`

---

**MasterClass Studio - Banco de Dados Pronto! 🎉**
