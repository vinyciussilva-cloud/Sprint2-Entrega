# PodCast Hub — Sistema Web

Aplicação acadêmica para cadastro e gerenciamento de podcasts/programas e episódios, desenvolvida com PHP, MySQL, HTML5 e CSS3.

## Tecnologias e requisitos

- PHP 8.0 ou superior, com as extensões `mysqli` e `gd` habilitadas.
- MySQL 5.7+ ou MariaDB compatível.
- Apache (XAMPP recomendado).
- HTML5 e CSS3; sem frameworks PHP ou bibliotecas de interface.

## Estrutura

```text
Sistema/
├── img/                    # capas e imagens do sistema
├── bd.sql                  # criação do banco e usuário inicial
├── conexao.php             # conexão MySQLi
├── funcoes.php             # sessão, CSRF, upload e validações
├── valida_sessao.php       # proteção das páginas internas
├── login.php               # autenticação
├── logout.php              # encerramento de sessão via POST
├── index.php               # painel principal
├── cadastro_podcast.php    # CRUD de podcasts
├── cadastro_episodio.php   # CRUD de episódios
├── listagem_episodios.php  # catálogo e filtros
├── styles.css              # identidade visual
└── geraSenha.php           # gerador de hash bcrypt via CLI
```

## Funcionalidades

- Login administrativo com `password_hash`/`password_verify`.
- Sessões com regeneração de ID, cookie HttpOnly e SameSite.
- Tokens CSRF nos formulários de alteração.
- Consultas preparadas MySQLi e escape HTML nas saídas.
- CRUD de podcasts e episódios, com vínculo relacional.
- Bloqueio da exclusão de podcasts que ainda possuam episódios.
- Upload de capas JPG/PNG, limite de 5 MB e redimensionamento até 300 × 300 px.
- Busca e filtros combináveis no catálogo de episódios.

## Instalação

1. Copie esta pasta para `C:\xampp\htdocs\PodCast-Hub`.
2. Inicie Apache e MySQL.
3. Importe `bd.sql` no phpMyAdmin.
4. Verifique as credenciais em `conexao.php` ou configure as variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME`. Os padrões são `localhost`, `root`, senha vazia (padrão comum do XAMPP local) e `podcast_hub`. Se o MySQL local tiver senha configurada, informe-a em `DB_PASS` ou ajuste a configuração.
5. Abra `http://localhost/PodCast-Hub/login.php`.

## Credenciais iniciais

| Usuário | Senha |
|---|---|
| `admin` | `123` |

A senha `123` é apenas uma credencial de demonstração acadêmica local. Altere-a antes de qualquer uso fora do ambiente de sala de aula e nunca publique o sistema com essa senha. Para gerar outro hash: `php geraSenha.php "sua_senha"`.

## Observações

A pasta `img/` precisa permitir gravação pelo Apache. O arquivo `img/.htaccess` desativa a listagem de diretório e bloqueia a execução de scripts enviados. O arquivo `.htaccess` da pasta `Sistema/` também desativa a listagem e bloqueia o acesso HTTP direto a arquivos SQL, documentação e ao gerador de hash. Essas proteções dependem de o Apache permitir regras `.htaccess` (`AllowOverride`).
