# 📚 Guia Completo de Instalação e Configuração
## MasterClass Studio - Banco de Dados e Integração

---

## 🎯 Índice
1. [Pré-requisitos](#pré-requisitos)
2. [Instalação do XAMPP](#instalação-do-xampp)
3. [Configurar o Projeto](#configurar-o-projeto)
4. [Criar o Banco de Dados](#criar-o-banco-de-dados)
5. [Integração Completa](#integração-completa)
6. [Testar o Sistema](#testar-o-sistema)
7. [Troubleshooting](#troubleshooting)

---

## 🔧 Pré-requisitos

Você precisa ter instalado:
- **XAMPP** (Apache + MySQL + PHP) - [Download](https://www.apachefriends.org/)
- **Visual Studio Code** - [Download](https://code.visualstudio.com/)
- **Git** (opcional) - [Download](https://git-scm.com/)

---

## 📦 Instalação do XAMPP

### Passo 1: Baixar e Instalar XAMPP

1. Acesse [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Escolha a versão para seu sistema operacional (Windows, Mac ou Linux)
3. Baixe a versão mais recente (com PHP 7.4+)
4. Execute o instalador e siga as instruções padrão

### Passo 2: Iniciar os Serviços

**Windows:**
1. Abra o **XAMPP Control Panel**
2. Clique em **Start** para **Apache** e **MySQL**
3. Você deve ver:
   ```
   Apache: Running (Port 80)
   MySQL: Running (Port 3306)
   ```

**Mac/Linux:**
```bash
# Iniciar XAMPP
sudo /Applications/XAMPP/xamppfiles/bin/xampp start

# Ou se instalado em outro local
sudo /opt/lampp/lampp start
```

### Passo 3: Verificar Instalação

1. Abra seu navegador
2. Acesse: `http://localhost/`
3. Você deve ver a página inicial do XAMPP

---

## 📁 Configurar o Projeto

### Passo 1: Extrair o Projeto

1. Extraia o arquivo `masterclass-studio-clean.zip`
2. Copie a pasta `masterclass-studio` para:

**Windows:**
```
C:\xampp\htdocs\masterclass-studio
```

**Mac:**
```
/Applications/XAMPP/xamppfiles/htdocs/masterclass-studio
```

**Linux:**
```
/opt/lampp/htdocs/masterclass-studio
```

### Passo 2: Abrir no VS Code

1. Abra o **Visual Studio Code**
2. Clique em **File → Open Folder**
3. Navegue até a pasta `masterclass-studio`
4. Clique em **Select Folder**

Você deve ver a estrutura do projeto:
```
masterclass-studio/
├── index.php
├── login.php
├── register.php
├── dashboard/
├── admin/
├── api/
├── config/
├── includes/
├── assets/
└── README.md
```

### Passo 3: Verificar Permissões (Linux/Mac)

```bash
# Dar permissão de leitura/escrita
chmod -R 755 /opt/lampp/htdocs/masterclass-studio
chmod -R 777 /opt/lampp/htdocs/masterclass-studio/private
```

---

## 🗄️ Criar o Banco de Dados

### Método 1: Usando phpMyAdmin (Recomendado para Iniciantes)

#### Passo 1: Acessar phpMyAdmin

1. Abra seu navegador
2. Acesse: `http://localhost/phpmyadmin/`
3. Você deve ver a interface do phpMyAdmin

#### Passo 2: Criar Novo Banco de Dados

1. Clique em **Novo** (lado esquerdo)
2. Na seção **Criar banco de dados**:
   - **Nome do banco de dados:** `masterclass_studio`
   - **Agrupamento:** `utf8mb4_unicode_ci`
3. Clique em **Criar**

Você deve ver a mensagem: ✅ "Banco de dados 'masterclass_studio' foi criado com sucesso."

#### Passo 3: Importar Tabelas

1. Clique no banco de dados `masterclass_studio` (lado esquerdo)
2. Clique na aba **Importar**
3. Clique em **Escolher Arquivo**
4. Navegue até: `config/init_database.sql`
5. Clique em **Abrir**
6. Clique em **Executar**

Você deve ver: ✅ "Importação realizada com sucesso"

#### Passo 4: Verificar Tabelas

1. Clique em `masterclass_studio` (lado esquerdo)
2. Você deve ver as tabelas criadas:
   - ✅ `users`
   - ✅ `leads`
   - ✅ `courses`
   - ✅ `lessons`
   - ✅ `enrollments`
   - ✅ `lesson_progress`

---

### Método 2: Usando Linha de Comando (Avançado)

#### Passo 1: Abrir Terminal/CMD

**Windows:**
```bash
# Abra o CMD e navegue até:
cd C:\xampp\mysql\bin

# Ou use o terminal do VS Code (Ctrl + `)
```

**Mac/Linux:**
```bash
# Terminal já está disponível
```

#### Passo 2: Conectar ao MySQL

```bash
# Windows
mysql -u root -p

# Mac/Linux
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
# ou
/opt/lampp/bin/mysql -u root -p
```

Quando pedir senha, deixe em branco e pressione **Enter**

#### Passo 3: Criar Banco de Dados

```sql
CREATE DATABASE masterclass_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Você deve ver: ✅ "Query OK"

#### Passo 4: Importar Arquivo SQL

```bash
# Saia do MySQL primeiro
exit

# Depois execute:
# Windows
mysql -u root masterclass_studio < C:\xampp\htdocs\masterclass-studio\config\init_database.sql

# Mac/Linux
/opt/lampp/bin/mysql -u root masterclass_studio < /opt/lampp/htdocs/masterclass-studio/config/init_database.sql
```

---

## 🔌 Integração Completa

### Passo 1: Configurar Credenciais do Banco

1. Abra o arquivo: `config/database.php`
2. Localize as linhas:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'masterclass_user');
   define('DB_PASS', 'masterclass_secure_pass_2025');
   define('DB_NAME', 'masterclass_studio');
   ```

3. Se você não criou um usuário MySQL específico, altere para:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Deixe vazio se não tem senha
   define('DB_NAME', 'masterclass_studio');
   ```

4. Salve o arquivo (Ctrl + S)

### Passo 2: Criar Usuário MySQL (Opcional mas Recomendado)

No phpMyAdmin:

1. Clique em **Contas de usuário** (topo)
2. Clique em **Adicionar conta de usuário**
3. Preencha:
   - **Nome de usuário:** `masterclass_user`
   - **Host:** `localhost`
   - **Senha:** `masterclass_secure_pass_2025`
   - **Confirmar:** `masterclass_secure_pass_2025`
4. Em **Privilégios de banco de dados**, selecione:
   - ✅ Selecione `masterclass_studio`
   - ✅ Marque **Todos os privilégios**
5. Clique em **Executar**

### Passo 3: Testar Conexão

1. No VS Code, abra o terminal (Ctrl + `)
2. Navegue até a pasta do projeto:
   ```bash
   cd C:\xampp\htdocs\masterclass-studio
   # ou
   cd /opt/lampp/htdocs/masterclass-studio
   ```

3. Crie um arquivo de teste `test_connection.php`:
   ```php
   <?php
   require_once 'config/database.php';
   
   try {
       $conn = getDBConnection();
       echo "✅ Conexão com banco de dados estabelecida com sucesso!";
       
       // Testar query
       $result = fetchOne("SELECT COUNT(*) as count FROM users");
       echo "<br>Total de usuários: " . $result['count'];
   } catch (Exception $e) {
       echo "❌ Erro: " . $e->getMessage();
   }
   ?>
   ```

4. Acesse no navegador: `http://localhost/masterclass-studio/test_connection.php`
5. Você deve ver: ✅ "Conexão com banco de dados estabelecida com sucesso!"

---

## ✅ Testar o Sistema

### Passo 1: Acessar Landing Page

1. Abra seu navegador
2. Acesse: `http://localhost/masterclass-studio/`
3. Você deve ver a landing page com:
   - Hero section
   - Carrossel de cursos
   - Formulário de captura de leads

### Passo 2: Testar Registro

1. Clique em **Cadastro** (botão no header)
2. Preencha o formulário:
   - Nome: `João Silva`
   - Email: `joao@example.com`
   - Interesse: `Fotografia`
   - Senha: `senha123`
   - Confirmar: `senha123`
3. Clique em **Criar Conta**
4. Você deve ser redirecionado para o dashboard

### Passo 3: Testar Login

1. Clique em **Sair** (se estiver logado)
2. Clique em **Login**
3. Preencha:
   - Email: `joao@example.com`
   - Senha: `senha123`
4. Clique em **Entrar**
5. Você deve acessar o dashboard

### Passo 4: Testar Painel Admin

1. Acesse: `http://localhost/masterclass-studio/admin/`
2. Se não estiver logado como admin, faça login com:
   - Email: `admin@masterclass.com`
   - Senha: (você precisa alterar a senha no banco de dados)

**Para alterar senha do admin no phpMyAdmin:**

1. Clique em `masterclass_studio` → `users`
2. Clique em **Editar** na linha do admin
3. Mude o campo `password` para:
   ```
   $2y$10$YourHashedPasswordHere
   ```
   (Você precisa de uma senha hash bcrypt válida)

**Ou use este script PHP para gerar hash:**

Crie um arquivo `generate_hash.php`:
```php
<?php
$password = "admin123"; // Sua nova senha
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Hash: " . $hash;
?>
```

Acesse: `http://localhost/masterclass-studio/generate_hash.php`

Copie o hash gerado e cole no phpMyAdmin no campo password do admin.

### Passo 5: Testar Captura de Leads

1. Na landing page, role até **Comece Sua Jornada Hoje**
2. Preencha o formulário:
   - Nome: `Maria Santos`
   - Email: `maria@example.com`
   - Interesse: `Negócios`
3. Clique em **Acessar Aula Grátis**
4. Você deve ver: ✅ "Lead capturado com sucesso!"
5. Verifique no phpMyAdmin → `masterclass_studio` → `leads`

### Passo 6: Testar Página de Análise

1. Acesse: `http://localhost/masterclass-studio/results.html`
2. Você deve ver:
   - Gráficos interativos
   - Estatísticas
   - Tabela de dados
   - Botões para exportar

---

## 🐛 Troubleshooting

### Problema 1: "Erro ao conectar ao banco de dados"

**Solução:**
1. Verifique se MySQL está rodando (XAMPP Control Panel)
2. Verifique as credenciais em `config/database.php`
3. Verifique se o banco `masterclass_studio` existe no phpMyAdmin

### Problema 2: "Página em branco"

**Solução:**
1. Abra o console do navegador (F12)
2. Verifique se há erros
3. Ative o modo debug em `config/database.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

### Problema 3: "Arquivo não encontrado (404)"

**Solução:**
1. Verifique se a pasta está em `htdocs/masterclass-studio`
2. Acesse: `http://localhost/masterclass-studio/index.php`
3. Verifique se o `.htaccess` está presente

### Problema 4: "Erro ao fazer login"

**Solução:**
1. Verifique se a tabela `users` tem dados
2. Verifique se a senha está correta (use hash bcrypt)
3. Limpe os cookies do navegador (Ctrl + Shift + Delete)

### Problema 5: "Erro de permissão ao salvar arquivo"

**Solução (Linux/Mac):**
```bash
chmod -R 777 /opt/lampp/htdocs/masterclass-studio
```

---

## 📊 Estrutura do Banco de Dados

### Tabela: users
```
id (INT) - ID único do usuário
email (VARCHAR) - Email único
password (VARCHAR) - Senha hash
name (VARCHAR) - Nome completo
interest (VARCHAR) - Área de interesse
role (ENUM) - 'user' ou 'admin'
is_vip (BOOLEAN) - Status VIP
created_at (TIMESTAMP) - Data de criação
```

### Tabela: leads
```
id (INT) - ID único do lead
name (VARCHAR) - Nome do lead
email (VARCHAR) - Email do lead
interest (VARCHAR) - Área de interesse
converted (BOOLEAN) - Se foi convertido em usuário
created_at (TIMESTAMP) - Data de captura
```

### Tabela: courses
```
id (INT) - ID único do curso
title (VARCHAR) - Título do curso
description (TEXT) - Descrição
category (VARCHAR) - Categoria
instructor_name (VARCHAR) - Nome do instrutor
instructor_bio (TEXT) - Biografia do instrutor
thumbnail (VARCHAR) - URL da imagem
price (DECIMAL) - Preço do curso
is_free (BOOLEAN) - Se é grátis
created_at (TIMESTAMP) - Data de criação
```

### Tabela: lessons
```
id (INT) - ID único da aula
course_id (INT) - ID do curso
title (VARCHAR) - Título da aula
description (TEXT) - Descrição
video_url (VARCHAR) - URL do vídeo
duration (INT) - Duração em minutos
order_num (INT) - Ordem da aula
is_free (BOOLEAN) - Se é grátis
```

### Tabela: enrollments
```
id (INT) - ID único da inscrição
user_id (INT) - ID do usuário
course_id (INT) - ID do curso
enrolled_at (TIMESTAMP) - Data de inscrição
completed_at (TIMESTAMP) - Data de conclusão
```

---

## 🎯 Próximos Passos

Após configurar tudo:

1. ✅ Customize as cores em `assets/css/global.css`
2. ✅ Adicione seus cursos no painel admin
3. ✅ Configure o envio de emails
4. ✅ Integre com Stripe para pagamentos
5. ✅ Implante em um servidor de produção

---

## 📞 Suporte

Se encontrar problemas:

1. Verifique o arquivo `GUIA_INSTALACAO.md` (este arquivo)
2. Consulte o `README.md`
3. Verifique os logs do Apache/MySQL no XAMPP
4. Procure por erros no console do navegador (F12)

---

**Desenvolvido com ❤️ para MasterClass Studio**

Última atualização: Dezembro 2025
