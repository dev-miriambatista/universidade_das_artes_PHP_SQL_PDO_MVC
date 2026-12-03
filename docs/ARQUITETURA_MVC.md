# Arquitetura MVC — Universidade das Artes

## Visão geral

O projeto usa PHP sem framework, com uma única entrada pública em `public/index.php`. O roteador trabalha com uma whitelist de páginas e ações, encaminhando cada combinação para uma função de controller.

```text
Requisição HTTP
      |
      v
public/index.php  -> whitelist de rotas + bootstrap
      |
      v
Controller        -> valida entrada, coordena fluxo e escolhe view
      |
      v
Model/Entity      -> PDO, SQL, prepared statements e persistência
      |
      v
View              -> HTML, escaping e apresentação
```

## Camadas

### `public/`

Contém apenas a entrada web e os arquivos públicos do navegador. O arquivo `public/index.php` é o front controller; imagens e CSS ficam em `public/assets`.

### `src/config/`

Contém infraestrutura transversal: conexão PDO e sessão/autenticação administrativa. Não contém HTML nem regras específicas de uma tela.

### `src/controller/`

Coordena cada caso de uso. Os controllers recebem a requisição, validam dados, chamam models e carregam views. O controller público de cursos foi reduzido à consulta; cadastro, edição e exclusão de cursos pertencem à administração.

### `src/model/entity/`

Contém as consultas SQL e operações de persistência separadas por responsabilidade:

- `curso.php` — consulta pública e CRUD administrativo de cursos.
- `professor.php` — listagem e CRUD de professores.
- `aluno.php` — listagem e CRUD de alunos.
- `dashboard.php` — consultas agregadas e indicadores administrativos.

### `src/view/`

Contém somente apresentação. As views escapam valores com `caracter_string()` e não executam SQL. `partials/` guarda o cabeçalho e o rodapé compartilhados.

### `src/helpers/`

Contém funções pequenas e reutilizáveis de apresentação, como escaping e o mapeamento oficial das imagens de cursos e professores.

### `database/`

É a única localização de schema, seed e migrações. Não há cópias de SQL dentro das views.

## Rotas importantes

- `/` — página inicial pública.
- `/?pagina=cursos` — consulta pública de cursos.
- `/?pagina=professores` — consulta pública de professores.
- `/?pagina=login` — formulário de autenticação.
- `/?pagina=administracao` — área protegida.
- `/?pagina=administracao&acao=dashboard` — dashboard protegido.
- `/?pagina=administracao&tipo=curso` — CRUD administrativo de cursos.
- `/?pagina=administracao&tipo=professor` — CRUD administrativo de professores.
- `/?pagina=administracao&tipo=aluno` — CRUD administrativo de alunos.

As ações administrativas são protegidas por sessão em `adminExibir()`. A página pública de cursos não expõe mais as ações `novo`, `editar`, `salvar` e `excluir`.

## Decisões de coerência

1. O CRUD de cursos não fica duplicado entre a área pública e a administração.
2. O mapeamento de imagens dos cursos fica em `imagem_curso()` e é reutilizado pelas listagens pública e administrativa.
3. SQL, schema e migrações ficam fora de `src/view`.
4. O roteador aceita somente rotas explicitamente cadastradas.
5. A administração usa PDO com prepared statements e validação antes da persistência.
6. As views não recebem responsabilidades de negócio ou acesso direto ao banco.
7. Não existe mais um model genérico chamado `administracao.php`: administração é uma área/caso de uso, não uma entidade.

## Melhorias futuras recomendadas

- CSRF já está implementado nos formulários POST da administração, login e admissão.
- Separar os dados históricos dos professores em um repositório próprio caso o projeto cresça.
- Criar testes automatizados para validações e regras de roteamento.
- Migrar gradualmente as funções globais para classes somente se a quantidade de entidades aumentar; para o escopo atual, as funções simples mantêm o projeto didático e legível.
