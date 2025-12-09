# MasterClass Studio

**Landing page premium com sistema VIP completo em PHP puro**

Um projeto completo de plataforma de cursos online com design dark premium, sistema de autenticação, captura de leads, área VIP para alunos e painel administrativo.

## 🎯 Características

### Frontend
- ✅ **Landing page premium** com hero section, carrossel de cursos e captura de leads
- ✅ **Design dark premium** (grafite #121212 + dourado #d4af37)
- ✅ **CSS modular** separado por página (landing, auth, dashboard, admin)
- ✅ **Animações diferenciadas** (parallax, carrossel, scroll animations)
- ✅ **Design responsivo** mobile-first
- ✅ **Página de análise de resultados** com gráficos interativos

### Backend
- ✅ **PHP puro** sem frameworks
- ✅ **Autenticação com sessões** e hash de senha (bcrypt)
- ✅ **Captura de leads** com formulário
- ✅ **Área VIP do aluno** com dashboard
- ✅ **Painel administrativo** para gestão de cursos e leads
- ✅ **API RESTful** para operações

### Banco de Dados
- ✅ **MySQL** com tabelas para usuários, cursos, aulas, leads e inscrições
- ✅ **Prepared statements** para segurança
- ✅ **Índices otimizados** para performance

## 📁 Estrutura do Projeto

```
masterclass-studio/
├── index.php                 # Landing page principal
├── login.php                 # Página de login
├── register.php              # Página de registro
├── results.html              # Página de análise de resultados
├── .htaccess                 # Configuração Apache
│
├── config/
│   ├── database.php          # Configuração do banco de dados
│   └── init_database.sql     # Script SQL para criar tabelas
│
├── includes/
│   └── auth.php              # Classe de autenticação
│
├── api/
│   ├── capture-lead.php      # API para captura de leads
│   └── logout.php            # API para logout
│
├── dashboard/
│   └── index.php             # Dashboard do aluno VIP
│
├── admin/
│   └── index.php             # Painel administrativo
│
└── assets/
    ├── css/
    │   ├── global.css        # Estilos globais
    │   ├── landing.css       # Estilos da landing page
    │   ├── auth.css          # Estilos de autenticação
    │   ├── dashboard.css     # Estilos do dashboard
    │   └── admin.css         # Estilos do painel admin
    │
    └── js/
        ├── utils.js          # Funções utilitárias
        └── landing.js        # Scripts da landing page
```

## 🚀 Como Instalar

### Pré-requisitos
- PHP 7.4+
- MySQL 5.7+
- Apache com mod_rewrite habilitado
- XAMPP, WAMP ou similar

### Passos de Instalação

1. **Extrair o projeto**
   ```bash
   unzip masterclass-studio-clean.zip
   cd masterclass-studio
   ```

2. **Configurar o banco de dados**
   - Abra o phpMyAdmin
   - Crie um novo banco de dados: `masterclass_studio`
   - Importe o arquivo `config/init_database.sql`

3. **Configurar credenciais do banco**
   - Edite `config/database.php`
   - Atualize as credenciais MySQL:
   ```php
   define('DB_USER', 'seu_usuario');
   define('DB_PASS', 'sua_senha');
   ```

4. **Iniciar o servidor**
   - Se usar XAMPP: Coloque a pasta em `htdocs/`
   - Acesse: `http://localhost/masterclass-studio/`

## 📝 Páginas Principais

### 1. Landing Page (`index.php`)
- Hero section com chamada principal
- Carrossel de cursos com parallax
- Seção de benefícios
- Sobre o instrutor
- Formulário de captura de leads

### 2. Autenticação
- **Login** (`login.php`) - Acesso à conta
- **Registro** (`register.php`) - Criar nova conta

### 3. Dashboard VIP (`dashboard/index.php`)
- Estatísticas do aluno
- Cursos inscritos com progresso
- Lista de aulas disponíveis
- Modal para assistir vídeos

### 4. Painel Admin (`admin/index.php`)
- Dashboard com estatísticas
- Gestão de cursos
- Gestão de leads
- Tabelas de dados

### 5. Análise de Resultados (`results.html`)
- Gráficos interativos (Chart.js)
- Distribuição de cursos
- Crescimento de usuários
- Tabela de dados detalhados
- Exportar dados (CSV)
- Compartilhar resultados

## 🎨 Design e Cores

### Paleta de Cores
- **Primária**: #d4af37 (Dourado)
- **Dark**: #121212 (Grafite)
- **Dark Light**: #1e1e1e
- **Text**: #ffffff (Branco)
- **Text Secondary**: #b0b0b0 (Cinza)

### Tipografia
- **Serif**: Georgia, Garamond (títulos)
- **Sans-serif**: Segoe UI, Roboto (corpo)

## 🔐 Segurança

- ✅ Prepared statements para prevenir SQL injection
- ✅ Hash bcrypt para senhas
- ✅ Proteção de arquivos sensíveis (.htaccess)
- ✅ Validação de entrada
- ✅ Sessões seguras

## 📊 Dados de Exemplo

O banco de dados vem com dados de exemplo:
- 5 cursos premium
- 3 aulas de exemplo
- Usuário admin padrão

**Credenciais Admin:**
- Email: `admin@masterclass.com`
- Senha: (alterar após primeiro acesso)

## 🔧 Customização

### Adicionar Novo Curso
1. Acesse o painel admin
2. Clique em "Novo Curso"
3. Preencha os dados (título, descrição, preço, etc)
4. Salve

### Modificar Cores do Tema
Edite as variáveis CSS em `assets/css/global.css`:
```css
:root {
    --color-primary: #d4af37;
    --color-dark: #121212;
    /* ... */
}
```

### Adicionar Novas Páginas
1. Crie um novo arquivo `.php`
2. Inclua os arquivos necessários:
   ```php
   require_once __DIR__ . '/config/database.php';
   require_once __DIR__ . '/includes/auth.php';
   ```
3. Crie o CSS correspondente em `assets/css/`

## 📱 Responsividade

O projeto é totalmente responsivo para:
- 📱 Mobile (320px+)
- 📱 Tablet (768px+)
- 💻 Desktop (1024px+)
- 🖥️ Large screens (1400px+)

## 🚀 Funcionalidades Futuras

- [ ] Integração com Stripe para pagamentos
- [ ] Sistema de avaliações e comentários
- [ ] Certificados digitais
- [ ] Chat ao vivo com instrutores
- [ ] Notificações por email
- [ ] Integração com WhatsApp API
- [ ] Análise de dados avançada
- [ ] Sistema de recomendações

## 📧 Suporte

Para dúvidas ou sugestões, entre em contato através do formulário na landing page.

## 📄 Licença

Este projeto é fornecido como está para fins educacionais e comerciais.

---

**Desenvolvido com ❤️ para MasterClass Studio**

Última atualização: Dezembro 2025
