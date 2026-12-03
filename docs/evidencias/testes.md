# Evidências dos testes

Os casos abaixo são o roteiro reproduzível para apresentação. A validação SQL deve ser executada no ambiente do professor com `schema.sql` e `dados.sql`.

| Teste | Procedimento | Resultado esperado/evidência |
|---|---|---|
| Cadastro de curso | Admin > Cursos > Novo, preencher dados válidos | Redireciona com sucesso e registro aparece no SELECT/listagem. |
| Cadastro de aluno | Admin > Alunos > Novo, selecionar curso e situação | INSERT persistido e aluno aparece na listagem paginada. |
| Edição | Editar aluno pelo ID e trocar situação | Formulário vem preenchido; UPDATE altera a linha. |
| Exclusão | Clicar Excluir e confirmar | POST com CSRF executa DELETE; cancelamento não exclui. |
| Pesquisa/paginação | `?tipo=aluno&q=ana&situacao=cursando&ordem=nome_az&pag=2` | LIKE parcial, filtro, ORDER BY e links preservam os parâmetros. |
| Dados inválidos | Professor com e-mail inválido e falecimento anterior ao nascimento | Mensagens claras; nenhum INSERT/UPDATE. |

Auditoria adicional: parâmetros de ordem fora da whitelist voltam ao padrão; `%` e `_` digitados na pesquisa são escapados; exclusão de curso vinculado é recusada pela aplicação e pela FK.
