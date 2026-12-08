# CHECKLIST DE TESTES — PODCAST HUB

**Ambiente:** XAMPP (Apache + PHP + MySQL), navegador e phpMyAdmin.

**Importante:** os itens começam como `A executar`. Marque `Aprovado` ou `Reprovado` somente depois de executar o teste e anexar uma evidência real.

| ID | Cenário | Procedimento | Resultado esperado | Status | Evidência/observação |
|---|---|---|---|---|---|
| T00 | Sintaxe PHP (verificação estática) | Executar `php -l` nos 10 arquivos PHP do sistema. | Nenhum erro de sintaxe. | Aprovado em 07/12/2026 | 10 arquivos PHP verificados nesta revisão; não substitui os testes integrados no XAMPP. |
| T21 | Hash da credencial de demonstração | Executar `password_verify` para conferir a senha documentada `123` contra o hash incluído no `bd.sql`. | A verificação retorna `true`. | Aprovado em 07/12/2026 | Hash corrigido e validado com PHP CLI. |
| T22 | Revisão estática do script SQL | Conferir sintaxe visual do `bd.sql`, chaves, índices e relacionamento. | Sem vírgula final indevida; chave estrangeira e índices coerentes. | Revisado em 07/12/2026 | A importação real no MySQL/phpMyAdmin ainda deve ser executada pela equipe. |
| T01 | Login válido | Entrar com usuário e senha corretos. | Redirecionar ao painel. | A executar | |
| T02 | Login inválido | Informar credenciais incorretas. | Exibir mensagem sem autenticar. | A executar | |
| T03 | Página protegida | Acessar index.php sem sessão. | Redirecionar ao login. | A executar | |
| T04 | Logout | Sair pelo botão do painel. | Encerrar sessão e voltar ao login. | A executar | |
| T05 | Cadastro de podcast | Cadastrar um podcast com dados válidos. | Registrar no banco e listar. | A executar | |
| T06 | Edição de podcast | Alterar dados de um registro. | Atualizar os dados exibidos e no banco. | A executar | |
| T07 | Exclusão bloqueada | Tentar excluir podcast com episódios. | Impedir exclusão e exibir aviso. | A executar | |
| T08 | Cadastro de episódio | Cadastrar episódio associado a podcast. | Registrar vínculo e dados corretamente. | A executar | |
| T09 | Descrição do episódio | Gravar e editar descrição com texto. | Manter o texto integral no banco. | A executar | |
| T10 | Edição/transferência | Alterar título e podcast associado. | Atualizar episódio e chave estrangeira. | A executar | |
| T11 | Exclusão de episódio | Excluir episódio com imagem. | Apagar registro e imagem correspondente. | A executar | |
| T12 | Upload permitido | Enviar JPG e PNG dentro dos limites. | Salvar imagem redimensionada. | A executar | |
| T13 | Upload recusado | Enviar GIF/WEBP ou imagem acima do limite. | Rejeitar o arquivo com mensagem. | A executar | |
| T14 | Busca geral | Pesquisar por título/podcast/podcaster. | Exibir resultados correspondentes. | A executar | |
| T15 | Filtros combinados | Combinar termo, podcast e categoria. | Restringir resultados conforme todos os filtros. | A executar | |
| T16 | Limpar filtros | Acionar Limpar. | Retornar ao catálogo sem parâmetros. | A executar | |
| T17 | CSRF | Enviar formulário sem token válido. | Rejeitar a alteração. | A executar | |
| T18 | XSS | Cadastrar texto com caracteres HTML. | Exibir texto escapado, sem executar script. | A executar | |
| T19 | Persistência | Conferir registros no phpMyAdmin. | Dados coerentes entre páginas e banco. | A executar | |
| T20 | Responsividade | Testar larguras desktop, tablet e celular. | Layout utilizável sem corte crítico. | A executar |

## Evidências mínimas recomendadas

1. Login realizado e painel aberto.
2. Podcast cadastrado e exibido na listagem.
3. Episódio cadastrado com descrição preservada.
4. Tentativa de exclusão de podcast com episódio vinculado.
5. Catálogo com filtros aplicados.
6. Upload de imagem permitido e upload inválido recusado.
7. Tabelas `podcasts` e `episodios` no phpMyAdmin.
8. Teste em pelo menos dois tamanhos de tela.

**Registro do teste:** preencher data, responsável, versão do sistema, resultado real e caminho do print correspondente.

**Limite desta revisão:** a análise estática não comprova a execução do sistema com Apache, MySQL/MariaDB, `mysqli` e GD. Os cenários T01–T20 permanecem pendentes até serem executados no XAMPP. Não marque como aprovados sem evidência.
