# PodCast Hub — Entrega final | Sprint 2

Sistema web acadêmico para gerenciamento de podcasts/programas e episódios vinculados, desenvolvido com PHP e MySQL no Curso Técnico em Desenvolvimento de Sistemas — SENAI A. Jacob Lafer, Grupo 6 (2026).

## Links da entrega

- **Repositório GitHub:** PREENCHER COM A URL REAL DO REPOSITÓRIO.
- **Protótipo Figma:** PREENCHER COM O LINK COMPARTILHÁVEL REAL DO FIGMA.
- **Apresentação:** `Apresentacao/Apresentacao_PodCast_Hub.pdf` (versão editável `.pptx` na mesma pasta).
- **Relatório ABNT:** `Documentacao/Relatorio/Relatorio_ABNT.pdf` (arquivo editável `.docx` junto).

> Os endereços do GitHub e do Figma não constavam no ZIP recebido; os campos acima foram mantidos explícitos para não publicar links inventados. Preencha-os com os endereços verdadeiros antes da entrega.

## O que está incluído

- Aplicação PHP e script de criação do banco MySQL.
- Relatório técnico ABNT e especificação de requisitos em PDF e DOCX.
- Diagramas de arquitetura, casos de uso, modelo entidade-relacionamento e mapa de navegação.
- Fluxogramas de autenticação e gerenciamento de episódios.
- Planejamento 5W2H e cronograma revisados.
- Checklist único de testes, com a verificação estática de sintaxe PHP registrada e os testes integrados ainda aguardando execução no XAMPP.
- Apresentação final em PDF e PowerPoint editável.
- Manual acadêmico SENAI e documento de escopo como referências.

## Funcionalidades do sistema

- Login administrativo com verificação de senha por `password_verify` e sessões.
- Cadastro, consulta, edição e exclusão de podcasts e episódios.
- Relação de um podcast para vários episódios, com restrição à exclusão de podcasts vinculados.
- Upload de capas JPG/PNG com validação e redimensionamento por GD.
- Catálogo de episódios com busca geral e filtros combináveis por podcast e categoria.
- Consultas preparadas MySQLi, proteção CSRF e escape de conteúdo HTML.

## Requisitos

- XAMPP com Apache, PHP 8.x e MySQL/MariaDB.
- Extensões PHP `mysqli`, `gd` e `fileinfo` habilitadas.
- Navegador atualizado.

## Instalação local

1. Copie `Sistema/PodCast-Hub/` para a pasta `htdocs` do XAMPP.
2. Inicie Apache e MySQL no painel do XAMPP.
3. Importe `Sistema/PodCast-Hub/bd.sql` pelo phpMyAdmin.
4. Confira `Sistema/PodCast-Hub/conexao.php`. Por padrão, usa `root` sem senha, como em uma instalação XAMPP comum; se o MySQL local tiver senha, configure a variável de ambiente `DB_PASS` (e, se necessário, `DB_HOST`, `DB_USER` e `DB_NAME`).
5. Acesse `http://localhost/PodCast-Hub/login.php`.

### Credenciais de demonstração local

- Usuário: `admin`
- Senha: `123`

Use essas credenciais somente na demonstração local. Não publique o sistema com essa senha.

## Testes e limitações da validação

Os 10 arquivos PHP passaram pela verificação estática `php -l` em 04/12/2026. O ambiente usado para esta revisão não possuía as extensões PHP `mysqli` e `gd` nem um serviço MySQL; portanto, não foi possível executar o sistema integrado. Os cenários funcionais, de upload, CSRF, XSS, persistência e responsividade permanecem como **A executar no XAMPP** e devem ser registrados no arquivo `Documentacao/Testes/CHECKLIST_TESTES.md`, com evidências reais.

O sistema não inclui player/armazenamento de áudio, cadastro público de usuários, recuperação de senha, paginação nem filtros por ano e plataforma.

## Estrutura

```text
PodCast-Hub-Entrega-Final/
├── Sistema/PodCast-Hub/        # aplicação PHP e bd.sql
├── Documentacao/
│   ├── Relatorio/              # relatório ABNT PDF/DOCX
│   ├── Requisitos/             # requisitos PDF/DOCX
│   ├── Diagramas/
│   ├── Fluxogramas/
│   ├── Planejamento/           # 5W2H e cronograma
│   └── Testes/                 # checklist único
├── Apresentacao/               # PDF e PPTX
├── Referencias/
└── Evidencias/Testes/          # capturas reais a adicionar após executar
```

## Equipe

Integrantes e responsabilidades devem ser conferidos com o roteiro oficial do grupo e com o relatório ABNT antes da publicação. O relatório mantém os nomes e atribuições documentados na fonte recebida.
