# Universidade das Artes

Projeto final **My Crazy University**: uma universidade fictícia em que mestres históricos retornam como presenças holográficas para ensinar suas artes.

## Tecnologias
PHP 8+, MySQL/MariaDB, PDO, HTML5 e CSS3.

## Integrantes
Miriam Batista.

## Como executar
1. Crie o banco executando `mysql -u root -p < database/schema.sql`.
2. Popule-o com `mysql -u root -p < database/dados.sql`.
3. Configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS` (os padrões são `127.0.0.1`, `universidade_das_artes`, `root` e senha vazia).
4. Configure a senha administrativa com `ADMIN_SENHA_HASH` usando um hash gerado por `password_hash()`; o hash de demonstração do projeto já está no arquivo de autenticação.
5. Inicie com `php -S localhost:8000 -t public` e acesse `http://localhost:8000`.

Usuário administrativo de demonstração: `miriam`. A senha deve ser definida pelo responsável pelo ambiente; não há senha em texto puro no código.

## Funcionalidades
Site público, página institucional, admissão persistida, busca global, dashboard e CRUD completo de cursos, professores e alunos. As listagens administrativas têm `LIKE`, filtros, ordenação, `LIMIT/OFFSET`, CSRF, validação, confirmação de exclusão e preservação dos parâmetros na paginação.

A documentação sistêmica, o modelo lógico, as cinco regras de negócio e os seis testes estão em [`docs/DOCUMENTACAO.md`](docs/DOCUMENTACAO.md) e [`docs/evidencias/testes.md`](docs/evidencias/testes.md).


## Envio real do e-mail de inscrição

O formulário envia uma confirmação usando a API HTTP do Resend. Crie uma conta, gere uma API key, verifique o domínio remetente e configure `RESEND_API_KEY` e `RESEND_FROM_EMAIL`. Sem essas variáveis, a inscrição continua sendo salva no banco, mas o sistema informa que a confirmação não pôde ser enviada. A chave nunca deve ser colocada no código ou commitada.

## Implantação na Vercel

Este repositório contém um `Dockerfile` com PHP 8.3, PDO MySQL e cURL. Na Vercel, crie o projeto apontando para este repositório e selecione o preset **Container**. A Vercel executa o container na porta `PORT` e o projeto usa um MySQL externo; não use `localhost` como `DB_HOST` em produção.

Cadastre nas variáveis de ambiente da Vercel, para Production e Preview: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `ADMIN_SENHA_HASH`, `RESEND_API_KEY` e `RESEND_FROM_EMAIL`. Depois execute `vercel --prod` ou publique pelo Git. O banco deve ser criado uma vez no provedor MySQL externo com `database/schema.sql` e `database/dados.sql`.

A Vercel documenta o runtime Container em <https://vercel.com/docs/functions/runtimes/container> e as variáveis de ambiente em <https://vercel.com/docs/environment-variables>. A API de envio usada pelo projeto está documentada em <https://resend.com/docs/api-reference/emails/send-email>.
