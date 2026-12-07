# PodCast Hub

Sistema de gerenciamento de podcasts e episódios desenvolvido como projeto acadêmico para o curso Técnico em Desenvolvimento de Sistemas do SENAI-SP (Fase 2 — Backend com PHP e MySQL).

---

## 🎯 Objetivo do Sistema

O PodCast Hub é uma plataforma web para cadastro, organização, consulta, edição e exclusão de podcasts/programas e seus respectivos episódios. O sistema centraliza as informações em um banco de dados relacional MySQL e possui autenticação de usuários com sessões seguras.

---

## 🛠 Tecnologias Utilizadas

| Tecnologia | Versão/Detalhes |
|------------|-----------------|
| **PHP** | 8.0+ (procedural, MySQLi) |
| **MySQL** | 5.7+ / 8.0+ (InnoDB, utf8mb4) |
| **HTML5** | Semântico, acessível |
| **CSS3** | Puro (variáveis CSS, Grid, Flexbox, animações) |
| **Extensão GD** | Para processamento e redimensionamento de imagens |
| **Servidor** | Apache (XAMPP/WAMP/LAMP) |

> **Não utiliza:** JavaScript, Bootstrap, Tailwind, React, Vue, Laravel, PDO, Composer, APIs externas ou frameworks.

---

## 📁 Estrutura dos Arquivos

```
PodCast-Hub/
│
├── assets/
│   └── logo.svg              # Logo vetorial do PodCast Hub
│
├── img/                      # Pasta de uploads (criada automaticamente)
│   └── (imagens enviadas pelo sistema)
│
├── bd.sql                    # Script completo do banco de dados
├── conexao.php               # Conexão MySQLi centralizada
├── funcoes.php               # Funções compartilhadas (sessão, CSRF, upload, validação)
├── valida_sessao.php         # Proteção de páginas internas
├── login.php                 # Tela de autenticação
├── logout.php                # Encerramento de sessão
├── index.php                 # Menu principal / Dashboard
├── cadastro_podcast.php      # CRUD de podcasts/programas
├── cadastro_episodio.php     # CRUD de episódios
├── listagem_episodios.php    # Catálogo com filtros de pesquisa
├── styles.css                # Estilos completos (tema escuro roxo/violeta)
├── geraSenha.php             # Gerador de hash bcrypt (CLI)
└── README.md                 # Esta documentação
```

---

## ⚙️ Funcionalidades Implementadas

### 🔐 Autenticação e Segurança
- Login com usuário e senha (hash bcrypt via `password_hash`/`password_verify`)
- Sessões seguras (`session_regenerate_id`, cookies HttpOnly, SameSite=Lax)
- Proteção de todas as páginas internas (redireciona para login se não autenticado)
- **CSRF tokens** em todos os formulários de escrita (cadastro, edição, exclusão)
- **Prepared statements** (MySQLi `prepare`/`bind_param`) — proteção contra SQL Injection
- **XSS protection** — `htmlspecialchars` em todas as saídas de dados do usuário
- Validação de upload: tipo real (MIME), tamanho (5 MB), dimensões, extensão GD
- Logout seguro com destruição completa da sessão e cookie

### 🎙️ Gerenciamento de Podcasts (`cadastro_podcast.php`)
- **Cadastro**: nome, podcaster, descrição, categoria, plataforma, imagem/capa
- **Listagem** em tabela com capa, nome, podcaster, categoria, plataforma, qtd. episódios
- **Edição** de todos os campos + troca de imagem (mantém a antiga se não enviar nova)
- **Exclusão** com regra de negócio: **bloqueia se houver episódios vinculados** (tabela + FK `ON DELETE RESTRICT`)
- **Atalho** para gerenciar episódios do podcast (botão 🎧 Episódios)

### 🎧 Gerenciamento de Episódios (`cadastro_episodio.php`)
- **Cadastro**: podcast (select obrigatório), título, número, temporada, descrição, data, duração, link externo, capa
- **Validações**: podcast obrigatório, número/temporada > 0, data AAAA-MM-DD, duração MM:SS ou HH:MM:SS
- **Link externo** validado no servidor: YouTube, Spotify, SoundCloud, Apple Podcasts, Anchor, etc.
- **Listagem** filtrada por podcast (dropdown com auto-submit) ou todos
- **Edição** permite trocar o podcast vinculado
- **Exclusão** remove imagem do disco

### 📚 Catálogo de Episódios (`listagem_episodios.php`)
- **Filtros combinados** (funcionam individualmente ou juntos):
  - 🔍 Busca geral: título, descrição, nome do podcast, nome do podcaster
  - 🎙️ Filtro por podcast (select)
  - 🏷️ Filtro por categoria (select, categorias vindas dos podcasts cadastrados)
- Botão **Filtrar** (submit GET) e **Limpar** (link para URL limpa)
- Tabela com: capa, título, podcast, podcaster, nº/temporada, data, duração, link externo, ações
- Mensagem amigável quando sem resultados
- Exclusão preserva filtros ativos (via hidden `filtros`)

---

## 🗄️ Estrutura do Banco de Dados

### Tabelas

```sql
-- Usuários (autenticação)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Podcasts/Programas
CREATE TABLE podcasts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    podcaster VARCHAR(100) NOT NULL,
    descricao TEXT DEFAULT NULL,
    categoria VARCHAR(50) DEFAULT NULL,
    plataforma VARCHAR(50) DEFAULT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Episódios
CREATE TABLE episodios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    podcast_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    numero INT DEFAULT NULL,
    temporada INT DEFAULT NULL,
    descricao TEXT DEFAULT NULL,
    data_publicacao DATE DEFAULT NULL,
    duracao VARCHAR(20) DEFAULT NULL,
    link_externo VARCHAR(255) DEFAULT NULL,
    imagem_capa VARCHAR(255) DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_episodios_podcasts
        FOREIGN KEY (podcast_id) REFERENCES podcasts(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_episodios_podcast (podcast_id),
    INDEX idx_episodios_titulo (titulo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Relacionamento

```
PODCASTS (1) ──────< (N) EPISODIOS
   │
   └── podcast_id (FK) → podcasts.id
   └── ON DELETE RESTRICT impede exclusão de podcast com episódios
```

### Índices
- `idx_episodios_podcast` — acelera buscas por podcast
- `idx_episodios_titulo` — acelera buscas textuais

---

## 🚀 Como Instalar e Executar

### 1. Pré-requisitos
- **XAMPP** (Apache + MySQL + PHP 8.0+) instalado e rodando
- Extensão **mysqli** e **gd** habilitadas no `php.ini` (padrão no XAMPP)

### 2. Clonar/Copiar o Projeto
Copie a pasta `PodCast-Hub` para o diretório do servidor web:
- **Windows (XAMPP):** `C:\xampp\htdocs\PodCast-Hub\`
- **Linux/macOS:** `/var/www/html/PodCast-Hub/` ou `~/Sites/PodCast-Hub/`

### 3. Criar o Banco de Dados
1. Abra o **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Clique em **SQL** ou **Importar**
3. Execute o arquivo `bd.sql` (ou importe o arquivo)
   - Isso cria o banco `podcast_hub`, as 3 tabelas e o usuário `admin` / `123`

### 4. Configurar Conexão (se necessário)
Edite `conexao.php` se seu MySQL usar credenciais diferentes:
```php
$servername = 'localhost';
$username   = 'root';
$password   = 'Senai@118';  // Altere se sua senha for diferente
$dbname     = 'podcast_hub';
```
> O script já lê variáveis de ambiente (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) se existirem.

### 5. Permissões da Pasta de Imagens
A pasta `img/` é criada automaticamente na primeira execução. Certifique-se de que o usuário do Apache tem permissão de escrita nela.

### 6. Acessar o Sistema
Abra no navegador:
```
http://localhost/PodCast-Hub/login.php
```

---

## 🔑 Credenciais de Demonstração

| Usuário | Senha |
|---------|-------|
| `admin` | `123` |

> O hash bcrypt já está no `bd.sql`. Para criar outros usuários, use `php geraSenha.php "nova_senha"` e insira manualmente no phpMyAdmin.

---

## 📖 Como Utilizar as Funcionalidades

### Fluxo Básico
1. **Login** → entra no **Menu Principal** (`index.php`)
2. **Gerenciar Podcasts** → cadastre pelo menos um podcast
3. **Gerenciar Episódios** → selecione o podcast e cadastre episódios
4. **Catálogo de Episódios** → pesquise e filtre todos os episódios cadastrados

### Cadastro de Podcast
1. Menu → **Gerenciar Podcasts**
2. Preencha: Nome*, Podcaster*, Descrição, Categoria, Plataforma, Imagem
3. Clique **Cadastrar Podcast**
4. O podcast aparece na tabela abaixo com contagem de episódios (inicialmente 0)

### Cadastro de Episódio
1. Menu → **Gerenciar Episódios**
2. Se não houver podcasts: cadastre um primeiro (link no aviso)
3. Selecione o **Podcast** (obrigatório)
4. Preencha: Título*, Número, Temporada, Descrição, Data, Duração (MM:SS), Link Externo, Capa
5. Clique **Cadastrar Episódio**
6. Use o filtro "Exibir episódios de" para ver só de um podcast

### Catálogo com Filtros
1. Menu → **Catálogo de Episódios**
2. Use um ou mais filtros:
   - **Busca geral**: digita termo e enter/botão
   - **Podcast**: seleciona na lista
   - **Categoria**: seleciona na lista
3. Clique **🔍 Filtrar** — resultados atualizados
4. Clique **✖ Limpar** — remove todos os filtros
5. Ações: ▶ Acessar (link externo), ✏️ Editar, 🗑️ Excluir (com confirmação)

### Edição e Exclusão
- **Editar**: clique ✏️ na linha → formulário pré-preenchido → **Salvar Alterações**
- **Excluir**: clique 🗑️ → confirmação no navegador → remove do BD e apaga imagem do disco
- **Regra**: podcast com episódios não pode ser excluído (aviso na tela + FK no banco)

---

## 🔒 Principais Cuidados de Segurança

| Ameaça | Proteção Implementada |
|--------|----------------------|
| **SQL Injection** | 100% prepared statements (`prepare`/`bind_param`) |
| **XSS (Cross-Site Scripting)** | `htmlspecialchars` (função `e()`) em toda saída |
| **CSRF** | Token único por sessão validado em todo POST de escrita |
| **Session Hijacking** | `session_regenerate_id(true)` no login; cookies HttpOnly, Secure, SameSite=Lax |
| **Brute Force** | Não implementado (escopo acadêmico) — recomenda-se rate limit em produção |
| **File Upload** | Valida MIME real, extensão, tamanho (5 MB), dimensões; renomeia para hash aleatório; pasta `img/` sem execução PHP |
| **Path Traversal** | `basename` + verificação `str_starts_with('img/')` antes de apagar |
| **Senhas** | Armazenadas apenas como hash bcrypt (`PASSWORD_BCRYPT`, cost 12) |

---

## 🎨 Identidade Visual

- **Tema**: Dark mode (fundo `#0a0a0f` quase preto)
- **Cores principais**: Roxo (`#8b5cf6`), Violeta (`#a855f7`), Roxo escuro (`#7c3aed`)
- **Acentos**: Gradientes, glow/sombra roxa, bordas sutis
- **Tipografia**: Segoe UI / system-ui, pesos 600/700
- **Componentes**: Cards com hover, botões com gradiente e elevação, tabelas zebradas, inputs com foco roxo
- **Responsivo**: Mobile-first, breakpoints em 900px, 768px, 600px, 480px
- **Logo**: SVG vetorial com microfone, fones de ouvido e ondas sonoras

---

## 🧪 Testes Realizados

| Funcionalidade | Status |
|----------------|--------|
| Login com credenciais corretas | ✅ |
| Login com credenciais incorretas | ✅ |
| Bloqueio de acesso sem autenticação | ✅ |
| Logout e destruição de sessão | ✅ |
| Cadastro/Edição/Exclusão de Podcasts | ✅ |
| Upload de imagem do podcast | ✅ |
| Bloqueio exclusão podcast com episódios | ✅ |
| Cadastro/Edição/Exclusão de Episódios | ✅ |
| Troca de podcast na edição do episódio | ✅ |
| Upload de capa do episódio | ✅ |
| Validação de link externo (plataformas permitidas) | ✅ |
| Catálogo: busca geral, filtro podcast, filtro categoria | ✅ |
| Combinação de filtros | ✅ |
| Limpeza de filtros | ✅ |
| Persistência de dados no MySQL | ✅ |
| Integridade referencial (FK) | ✅ |
| Responsividade (mobile/tablet/desktop) | ✅ |
| Mensagens de sucesso/erro | ✅ |

> **Nota:** Testes automatizados não fazem parte do escopo acadêmico. Os testes acima foram verificados manualmente durante o desenvolvimento.

---

## 📝 Decisões Técnicas Importantes

1. **PHP Procedural** — Segue o padrão didático do projeto de referência (Artistas e Músicas), facilitando o entendimento por estudantes.

2. **MySQLi ao invés de PDO** — Requisito da disciplina; `mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)` converte erros em exceptions.

3. **CSS Puro com Variáveis** — Sem preprocessadores; `:root` define toda a paleta para fácil manutenção.

4. **Sem JavaScript** — Requisito explícito; filtros usam `<form method="get">` + botão submit; exclusão usa confirmação nativa do navegador (`onsubmit="return confirm(...)"`).

5. **Upload com GD** — Redimensiona mantendo proporção (max 300×300), converte para JPG (qualidade 88) ou PNG (compressão 7), nomes aleatórios (16 bytes hex).

6. **FK `ON DELETE RESTRICT`** — Regra de negócio duplicada no banco (garante integridade mesmo se PHP falhar).

7. **Arquivo `funcoes.php` Centralizado** — Evita duplicação de código: sessão, CSRF, flash messages, escape, upload, validação de URL.

8. **Flash Messages via Sessão** — Mensagens persistem no redirecionamento (PRG pattern).

---

## 🐛 Problemas Conhecidos / Limitações

- Não há paginação nas listagens (datasets acadêmicos são pequenos)
- Não há recuperação de senha / "lembrar-me"
- Não há logs de auditoria
- Validação de duração aceita `MM:SS` e `HH:MM:SS` mas não normaliza para segundos
- Categorias são texto livre (não tabela normalizada) — opção didática simplificada

---

## 📄 Licença

Projeto acadêmico para fins educacionais (SENAI-SP — Técnico em Desenvolvimento de Sistemas). Uso livre para estudo e demonstração.

---

## 👨‍💻 Autoria

Desenvolvido com base no projeto de referência **Artistas e Músicas (Fases 1 e 2)**, adaptado integralmente para o tema **PodCast Hub**.

---

**PodCast Hub** — Seu catálogo de podcasts organizado, bonito e funcional. 🎙️💜