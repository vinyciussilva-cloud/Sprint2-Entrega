<div align="center">

# 🎙️ PodCast Hub

**Sistema web para gerenciamento de podcasts e episódios**

Projeto do Semestre — Desenvolvimento do Sistema Próprio  
Fase 2: Backend com PHP e MySQL · Grupo 6 · SENAI-SP

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)

</div>

---

## 📌 Sobre o projeto

O **PodCast Hub** é uma aplicação web acadêmica para cadastrar, organizar, consultar, editar e excluir podcasts e seus episódios. Os dados são armazenados em um banco relacional MySQL, com autenticação administrativa e relacionamento entre programas e episódios.

## ✨ Funcionalidades

- Login administrativo e controle de sessão.
- Cadastro, consulta, edição e exclusão de podcasts.
- Cadastro, consulta, edição e exclusão de episódios.
- Vínculo obrigatório de cada episódio a um podcast.
- Upload e redimensionamento de capas JPG e PNG.
- Catálogo com busca geral e filtros por podcast e categoria.
- Bloqueio da exclusão de podcasts que possuam episódios vinculados.

## 🧰 Tecnologias

| Tecnologia | Utilização |
|---|---|
| PHP 8.0+ | Backend procedural |
| MySQL 5.7+ / MariaDB | Banco de dados relacional |
| MySQLi | Conexão e consultas preparadas |
| HTML5 e CSS3 | Interface |
| Apache / XAMPP | Ambiente local |
| GD | Processamento de imagens |

## 🗂️ Estrutura do repositório

```text
PodCast-Hub-Entrega/
├── README.md
├── Sistema/
│   ├── img/
│   ├── .htaccess
│   ├── bd.sql
│   ├── conexao.php
│   ├── funcoes.php
│   ├── valida_sessao.php
│   ├── login.php
│   ├── logout.php
│   ├── index.php
│   ├── cadastro_podcast.php
│   ├── cadastro_episodio.php
│   ├── listagem_episodios.php
│   ├── styles.css
│   └── geraSenha.php
├── Documentação/
│   ├── Diagramas/
│   ├── Fluxogramas/
│   ├── Planejamento/
│   ├── Relatório/
│   ├── Requisitos/
│   └── Testes/
├── Apresentação/
│   ├── Apresentação.pdf
│   └── Figma/
└── Referências/
```

## 🚀 Como executar localmente

1. Instale o **XAMPP** com Apache, PHP e MySQL/MariaDB.
2. Copie a pasta `Sistema` para `C:\xampp\htdocs\` e renomeie a cópia para `PodCast-Hub`.
3. Inicie os serviços **Apache** e **MySQL** no painel do XAMPP.
4. Abra `http://localhost/phpmyadmin` e importe `PodCast-Hub/bd.sql`.
5. Confira as credenciais do banco em `PodCast-Hub/conexao.php`. O padrão local do projeto é `localhost`, usuário `root`, senha vazia e banco `podcast_hub`.
6. Acesse `http://localhost/PodCast-Hub/login.php`.

### Credencial demonstrativa

| Usuário | Senha |
|---|---|
| `admin` | `123` |

A credencial é destinada exclusivamente à demonstração local. Altere-a antes de qualquer uso fora do ambiente acadêmico. O script `geraSenha.php` deve ser executado pelo terminal para gerar um hash; não o disponibilize publicamente.

## 🗄️ Banco de dados

O arquivo `Sistema/bd.sql` cria o banco `podcast_hub` e as tabelas:

- `usuarios`: credenciais administrativas armazenadas em hash.
- `podcasts`: informações dos programas.
- `episodios`: informações dos episódios e chave estrangeira `podcast_id`.

O relacionamento entre `podcasts` e `episodios` é de um para muitos (1:N), com `ON DELETE RESTRICT`.

## 🔐 Segurança implementada

- Hash de senha com `password_hash` e verificação com `password_verify`.
- Consultas preparadas com MySQLi.
- Tokens CSRF nos formulários de alteração.
- Escape de saída com `htmlspecialchars`.
- Controle de sessão e proteção das páginas internas.
- Validação de upload por MIME, tamanho e dimensões.
- Regras `.htaccess` para reduzir exposição de arquivos sensíveis e impedir execução de scripts na pasta de imagens.

As regras `.htaccess` dependem de o Apache permitir `AllowOverride`. As medidas não substituem HTTPS, configuração segura e revisão antes de uma implantação pública.

## 🧪 Situação da validação

**Verificações estáticas realizadas nesta revisão:**
- Os 10 arquivos PHP passaram em `php -l`, sem erros de sintaxe.
- O hash da senha demonstrativa foi conferido.

**Ainda pendente:** executar os testes integrados no XAMPP (login, sessão, CRUD, upload, filtros, CSRF, XSS, persistência e responsividade) e anexar evidências ao arquivo `Documentação/Testes/CHECKLIST_TESTES.md`.

Não considere os testes funcionais aprovados antes de executá-los no ambiente local.

## 📚 Documentação e protótipo

- Relatório técnico-acadêmico: `Documentação/Relatório/Relatório ABNT.pdf` e `.docx`.
- Especificação de requisitos: `Documentação/Requisitos/Requisitos.pdf` e `.docx`.
- Diagramas e fluxogramas: `Documentação/Diagramas/` e `Documentação/Fluxogramas/`.
- Planejamento: `Documentação/Planejamento/`.
- Checklist de testes: `Documentação/Testes/CHECKLIST_TESTES.md`.
- Apresentação em PDF: `Apresentação/Apresentação.pdf`.
- Protótipo: `Apresentação/Figma/Figma Prototipo.pdf`.

## 👥 Equipe — Grupo 6

- Luana de Camargo Benati
- Victor Hugo Franck Voltarelli
- Vinícius dos Santos Ribeiro Antunes
- Vinycius Lopes Monteiro da Silva
- Vitor Andrade Veiga da Silva

**Orientador:** Prof. Denis dos Anjos Geres  
**Instituição:** Escola SENAI “A. Jacob Lafer” — Santo André/SP  
**Ano:** 2026

---

<div align="center">

**Projeto acadêmico desenvolvido para fins educacionais.**

</div>
