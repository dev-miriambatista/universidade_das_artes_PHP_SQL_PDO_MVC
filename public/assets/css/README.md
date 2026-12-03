# Organização dos estilos

O arquivo `style.css` é o agregador principal e importa os módulos na ordem correta. O cabeçalho da aplicação continua carregando apenas `/assets/css/style.css`.

- `base.css`: variáveis, reset, cabeçalho, navegação e rodapé.
- `componentes.css`: botões, alertas e componentes compartilhados.
- `inicio.css`: página inicial e hero.
- `cursos.css`: listagem e detalhes dos cursos.
- `admissao-formularios.css`: admissão e formulários.
- `professores-contato.css`: professores e contato.
- `administracao.css`: área administrativa e dashboard.
- `busca.css`: busca e resultados.
- `responsivo.css`: media queries compartilhadas.

Ao alterar uma página, prefira editar o módulo correspondente. Altere `style.css` apenas para incluir/remover módulos ou mudar a ordem de carregamento.
