<h1 align="center">
  <img src="https://img.shields.io/badge/PodCast-Hub-8b5cf6?style=for-the-badge&logo=podcast&logoColor=white" alt="PodCast Hub"/>
</h1>
<p align="center">
  <em>Seu catálogo de podcasts organizado, bonito e funcional.</em><br>
  <strong>🎙️💜</strong>
</p>

<div align="center">

  <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/MySQL-5.7+/8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white"/>
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white"/>

</div>

<div align="center">

  <img src="https://img.shields.io/badge/Projeto_SENAI_SP_Técnico_-%20-%200A0F2E?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Fase_2_Backend_Phone_SQL-blue?style=for-the-badge"/>
  <img src="https://img.shields.io/badge/Licença_Acadêmica_educacional-gray?style=for-the-badge"/>

</div>

---

## 📌 Sobre o Projeto

O **PodCast Hub** é uma plataforma web para cadastro, organização, consulta, edição e exclusão de podcasts e seus respectivos episódios. O sistema centraliza as informações em um banco de dados relacional MySQL e conta com autenticação segura via sessões.

<div align="center">

  <img src="https://img.shields.io/badge/Disciplinas_HTML5_CSS3_PHP5_SQL5-Mysqli-blueviolet?style=for-the-badge"/>

</div>

---

## 🛠 Tecnologias Utilizadas

| Tecnologia | Versão / Detalhe |
|------------|-----------------|
| **PHP** | 8.0+, procedural, MySQLi |
| **MySQL** | 5.7+ / 8.0+ (InnoDB, utf8mb4) |
| **HTML5** | Semântico, acessível |
| **CSS3** | Puro — variáveis, Grid, Flexbox, animações |
| **GD** | Processamento e redimensionamento de imagens |
| **Servidor** | Apache (XAMPP / WAMP / LAMP) |

> Nenhum JavaScript, framework, CMS, biblioteca externa ou ORM foi utilizado. A aplicação é construída inteiramente com as tecnologias base do curso.

---

## ⚙️ Funcionalidades

### 🔐 Autenticação e Segurança

- Login com usuário e senha (hash bcrypt)
- Sessões seguras (`session_regenerate_id`, cookies HttpOnly, SameSite=Lax)
- Proteção de todas as páginas internas
- **CSRF tokens** em todos os formulários de escrita
- **Prepared statements** (MySQLi) — proteção contra SQL Injection
- **XSS protection** — `htmlspecialchars` em todas as saídas de dados do usuário
- Validação de upload: tipo real (MIME), tamanho (5 MB), dimensões, extensão GD
- Logout seguro com destruição completa da sessão e cookie

### 🎙️ Gerenciamento de Podcasts

- Cadastro com nome, podcaster, descrição, categoria, plataforma e imagem
- Listagem em tabela com capa, contagem de episódios
- Edição completa, incluindo troca de imagem
- Exclusão protegida: bloqueada se houver episódios vinculados
- Atalho para gerenciar episódios do podcast

### 🎧 Gerenciamento de Episódios

- Cadastro: podcast (obrigatório), título, número, temporada, descrição, data, duração, link externo, capa
- Validações: podcast obrigatório, número/temporada positivos, data válida, duração MM:SS ou HH:MM:SS
- Link externo validado: YouTube, Spotify, SoundCloud, Apple Podcasts, Anchor
- Listagem filtrada por podcast (dropdown) ou todos
- Edição permite trocar o podcast vinculado
- Exclusão remove imagem do disco

### 📚 Catálogo de Episódios

- Filtros combinados: busca geral, podcast e categoria
- Tabela com capa, título, podcast, podcaster, número/temporada, data, duração, link externo, ações
- Botão de filtrar e de limpar filtros
- Mensagem amigável quando não há resultados
- Exclusão preserva os filtros ativos

---

## 🗄️ Modelo do Banco de Dados

```
┌──────────────┐         ┌─────────────────┐
│  USUÁRIOS    │         │     PODCASTS     │
│──────────────│         │─────────────────│
│ id (PK)      │         │ id (PK)          │
│ usuario      │         │ nome             │
│ senha (hash) │         │ podcaster        │
└──────────────┘         │ descricao        │
                         │ categoria        │
                         │ plataforma       │
                         │ imagem           │
                         └────────┬──────────┘
                                  │ FK: podcast_id
                                  │ ON DELETE RESTRICT
                           ┌──────┴─────────┐
                           │   EPISÓDIOS    │
                           │────────────────│
                           │ id (PK)        │
                           │ podcast_id (FK) │
                           │ titulo         │
                           │ numero         │
                           │ temporada      │
                           │ descricao      │
                           │ data_publicação  │
                           │ duracao        │
                           │ link_externo   │
                           │ imagem_capa    │
                           └────────────────┘
```

> A foreign key `ON DELETE RESTRICT` garante que podcasts com episódios não sejam excluídos. A regra é duplicada na camada de aplicação.

---

## 🚀 Instalação e Execução

### Pré-requisitos

- **XAMPP** (Apache + MySQL + PHP 8.0+) instalado e em execução
- Extensões `mysqli` e `gd` habilitadas no `php.ini` (padrão no XAMPP)

### Passo a passo

1. Copie a pasta `PodCast-Hub` para o diretório do servidor:
   - Windows (XAMPP): `C:\xampp\htdocs\PodCast-Hub\`
   - Linux/macOS: `/var/www/html/PodCast-Hub/` ou `~/Sites/PodCast-Hub/`

2. Abra o **phpMyAdmin** (`http://localhost/phpmyadmin`) e importe o arquivo `bd.sql`

3. Verifique as credenciais no arquivo `conexao.php` (padrão: root, sem senha)

4. Acesse: `http://localhost/PodCast-Hub/login.php`

### Credenciais de Demonstração

| Usuário | Senha |
|---------|-------|
| `admin` | `123` |

> Para criar outros usuários, execute: `php geraSenha.php "sua_senha"` e insira o hash manualmente no phpMyAdmin.

---

## 🧪 Testes Realizados

| Funcionalidade | Status |
|----------------|--------|
| Login com credenciais corretas | ✅ |
| Login com credenciais incorretas | ✅ |
| Bloqueio de acesso sem autenticação | ✅ |
| Logout e destruição de sessão | ✅ |
| CRUD de Podcasts | ✅ |
| Upload de imagem do podcast | ✅ |
| Bloqueio de exclusão de podcast com episódios | ✅ |
| CRUD de Episódios | ✅ |
| Troca de podcast na edição | ✅ |
| Upload de capa do episódio | ✅ |
| Validação de link externo | ✅ |
| Catálogo: busca e filtros (podcast, categoria) | ✅ |
| Combinação de filtros | ✅ |
| Limpeza de filtros | ✅ |
| Persistência no MySQL | ✅ |
| Integridade referencial (FK) | ✅ |
| Responsividade | ✅ |
| Mensagens de sucesso e erro | ✅ |

> Os testes foram executados manualmente durante o desenvolvimento.

---

## 🔒 Segurança Implementada

| Ameaça | Proteção |
|--------|----------|
| **SQL Injection** | Prepared statements em todas as consultas |
| **XSS** | `htmlspecialchars` em toda saída de dados |
| **CSRF** | Token único por sessão em formulários de escrita |
| **Session Hijacking** | `session_regenerate_id(true)` no login |
| **Upload inseguro** | Validação de MIME real, extensão, tamanho, redimensionamento, nomes aleatórios |
| **Path Traversal** | `basename` + verificação de prefixo antes de apagar arquivos |
| **Senhas** | Hash bcrypt (cost 12), nunca em texto plano |

---

## 🎨 Identidade Visual

- **Tema:** Dark mode, fundo quase preto
- **Cores:** Roxo, violeta, com gradientes e efeito de brilho
- **Tipografia:** Segoe UI / system-ui
- **Logo:** SVG vetorial com microfone, fones de ouvido e ondas sonoras
- **Responsivo:** Mobile-first, com breakpoints em 900px, 768px, 600px e 480px

---

## 📝 Decisões Técnicas

1. **PHP Procedural** — Segue o padrão didático do projeto de referência Artistas e Músicas.
2. **MySQLi** — Requisito da disciplina; erros convertidos em exceptions.
3. **CSS Puro com Variáveis** — `:root` define toda a paleta para fácil manutenção.
4. **Sem JavaScript** — Filtros usam formulário GET; exclusão usa confirmação nativa do navegador.
5. **Upload com GD** — Redimensiona mantendo proporção (max 300x300), converte para JPG ou PNG, nomes aleatórios.
6. **FK ON DELETE RESTRICT** — Regra duplicada no banco e na aplicação.
7. **funcoes.php Centralizado** — Evita duplicação de código.
8. **Flash Messages via Sessão** — Padrão PRG, mensagens persistem no redirecionamento.

---

## 🐛 Limitações

- Sem paginação nas listagens (datasets acadêmicos são pequenos)
- Sem recuperação de senha ou "lembrar-me"
- Sem logs de auditoria
- Categorias são texto livre, sem tabela normalizada

---

## 📄 Licença

Projeto acadêmico para fins educacionais — **SENAI-SP, Técnico em Desenvolvimento de Sistemas**. Uso livre para estudo e demonstração.

---

<div align="center">

**Feito com 💜 por Denis dos Anjos Geres</a> — SENAI-SP</div>

</p>

</div>

</file>
