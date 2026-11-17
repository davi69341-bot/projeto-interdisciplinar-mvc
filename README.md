# entrenós

Projeto Interdisciplinar – IFBaiano, Campus Guanambi. Sistema web em PHP (POO, MVC), MySQL e Bootstrap com CRUDE.

## Autenticação

Antes de usar o cadastro e o login, aplique uma vez o script
[`database/001_add_password_hash.sql`](database/001_add_password_hash.sql) no banco configurado.
Contas existentes ficam sem senha após a migração e precisam ter uma senha definida pelo administrador antes de poderem entrar.

## Comentários do fórum

Depois de criar a tabela `users` e aplicar a migração de autenticação, aplique
[`database/002_create_forum_comments.sql`](database/002_create_forum_comments.sql)
para habilitar o armazenamento dos comentários. Somente contas cadastradas e
autenticadas podem publicar.


## Integrantes e Divisão de Tarefas

| Integrante | Responsabilidade principal | Entregas |
|---|---|---|
| Davi Fernandes de Sousa Santos | Repositório e organização do Git, template Bootstrap (layout, navbar, estilos), criação da página inicial na pasta views, adicionei uns controllers novos: Controller e HomeController para página inicial, deixei a página inicial mais bonita e com informações novas para agregar o trabalho | 1 |
| Lázaro Rodrigues Rocha | Banco de dados: script `database/schema.sql`, conexão (`Database`) e configuração | 2 |
| [Luiz Fellipe de Almeida Lacerda] | Listagem e cadastro: Create e Read (Controller, Model e Views) e validação dos formulários | 3 |
| Felipe de Oliveira Nunes | Edição e exclusão: Update e Delete (Controller, Model e Views) | 4 |
