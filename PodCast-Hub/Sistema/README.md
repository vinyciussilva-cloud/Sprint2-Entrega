# PodCast Hub — Sistema Web

Aplicação acadêmica para cadastro e gerenciamento de podcasts/programas e episódios, desenvolvida com PHP, MySQL, HTML5 e CSS3.

## Requisitos

- PHP 8.0 ou superior, com `mysqli` e `gd`.
- MySQL 5.7+ ou MariaDB compatível.
- Apache (XAMPP recomendado).

## Estrutura

```text
Sistema/
├── img/                    # capas e imagens
│   └── .htaccess           # bloqueio de execução de scripts
├── .htaccess               # proteção de arquivos sensíveis
├── bd.sql                  # criação do banco e usuário inicial
├── conexao.php             # conexão MySQLi
├── funcoes.php             # sessão, CSRF, upload e validações
├── valida_sessao.php       # proteção das páginas internas
├── login.php               # autenticação
├── logout.php              # encerramento de sessão
├── index.php               # painel principal
├── cadastro_podcast.php    # CRUD de podcasts
├── cadastro_episodio.php   # CRUD de episódios
├── listagem_episodios.php  # catálogo e filtros
├── styles.css              # identidade visual
└── geraSenha.php           # gerador de hash bcrypt via CLI
```

## Funcionalidades

- Login administrativo com `password_hash`/`password_verify`.
- Sessões e proteção de páginas internas.
- Tokens CSRF nos formulários de alteração.
- Consultas preparadas MySQLi e escape HTML nas saídas.
- CRUD de podcasts e episódios, com vínculo relacional.
- Bloqueio da exclusão de podcasts que ainda possuam episódios.
- Upload de capas JPG/PNG com limite de 5 MB e redimensionamento.
- Busca e filtros combináveis no catálogo de episódios.

## Instalação

1. Copie esta pasta para `C:\xampp\htdocs\PodCast-Hub`.
2. Inicie Apache e MySQL.
3. Importe `bd.sql` no phpMyAdmin.
4. Confira as credenciais em `conexao.php` (padrão local: `localhost`, `root`, senha vazia, banco `podcast_hub`).
5. Abra `http://localhost/PodCast-Hub/login.php`.

## Credenciais de demonstração

| Usuário | Senha |
|---|---|
| `admin` | `123` |

A senha é apenas para demonstração local. Altere-a antes de qualquer uso fora do ambiente acadêmico.

## Segurança

As regras `.htaccess` reduzem a exposição de arquivos SQL e do gerador de hash e bloqueiam a execução de scripts na pasta de imagens. Elas dependem de o Apache permitir `AllowOverride`. Isso não substitui a configuração segura de um ambiente de produção.

## Testes

Os testes integrados precisam ser executados no XAMPP e registrados em `Documentação/Testes/CHECKLIST_TESTES.md`. A verificação de sintaxe PHP, isoladamente, não comprova o funcionamento integrado.
