# Documentação sistêmica — Universidade das Artes

## Visão geral
A Universidade das Artes usa o tema “Mestres Revividos”: artistas históricos aparecem como hologramas orientados por IA. O sistema apresenta a instituição, cursos, professores, capta candidatos e oferece administração acadêmica.

## Arquitetura e fluxo
`public/index.php` é o front controller; controllers validam requisições; entidades em `src/model/entity` executam SQL via PDO; views renderizam HTML escapado. Formulários de alteração usam POST + CSRF. Consultas de administração usam GET para pesquisa, filtros, ordenação e paginação. O fluxo está em [`diagramas/fluxograma.svg`](diagramas/fluxograma.svg).

## CRUDs
Cursos, professores e alunos possuem cadastrar, consultar, editar e excluir. A exclusão de curso com vínculos é bloqueada. A admissão grava em `interessados` e impede e-mail repetido no mesmo curso.

## Banco e modelo lógico
`cursos` é a entidade central e se relaciona em 1:N com `professores`, `alunos`, `processo_seletivo`, `avaliacoes`, `egressos` e `interessados`. As tabelas têm PK `id`; as tabelas filhas usam FK `curso_id`; há UNIQUE para nome de curso, e-mail de professor e `(email, curso_id)` de interessado. O dicionário completo está no próprio `database/schema.sql`, com tipos e restrições: NOT NULL, ENUM, CHECK e integridade referencial.

## Cinco regras de negócio
1. **Mestre Revivido é falecido:** `ano_falecimento > ano_nascimento`; validado no controller e em CHECK.
2. **E-mail de professor é único:** validação no PHP e UNIQUE no banco.
3. **Curso com vínculos não é excluído:** controller lista dependências e FKs usam RESTRICT.
4. **Somente professores ativos são públicos:** consultas públicas filtram `status = 'ativo'`.
5. **Funil seletivo coerente:** matriculados <= aprovados <= inscritos e matriculados <= vagas, aplicado por CHECK.

## Segurança
PDO com `prepare`, `bindValue` e `execute`; nenhum valor externo é concatenado. `ORDER BY` usa whitelist. Saídas passam por `htmlspecialchars` via `caracter_string`. Sessão tem cookies HttpOnly/SameSite, senha usa `password_verify`, e POSTs usam token CSRF.

## Análise crítica
A funcionalidade mais complexa foi combinar filtros e paginação preservando todos os parâmetros. O maior risco é alteração direta no banco, mitigada pelas restrições SQL. PDO/prepared statements separam código e dados e reduzem SQL injection. Uma evolução seria tabela de usuários e auditoria. Uma nova função possível seria matrícula em disciplinas, exigindo tabelas `disciplinas` e `matriculas` (relação N:N).

## Checklist
Página inicial, institucional, tema visual, MySQL/PDO, três CRUDs, INSERT/SELECT/UPDATE/DELETE, validação, LIKE, filtro, ordenação, paginação, README, fluxograma, modelo lógico, regras, testes e análise crítica estão contemplados.
