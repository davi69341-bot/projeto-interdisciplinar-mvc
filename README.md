# entrenós

Projeto Interdisciplinar – IFBaiano, Campus Guanambi. Sistema web em PHP (POO, MVC), MySQL e Bootstrap com CRUDE.

## Banco de dados

O PHP usa o esquema `meu_mvc`: `usuario` para contas, `publicacao` para tópicos,
`categoria` para categorias e `comentario` para respostas. O cadastro e o login
usam `usuario.senha_hash`; as telas mantêm nomes de campos independentes dos
nomes físicos do banco.

Configure a conexão em `config/database.php`. Também é possível informar
`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` e `DB_CHARSET` no ambiente do PHP;
quando definidos, esses valores substituem a configuração do arquivo.
O usuário MySQL precisa de permissões de leitura e gravação no esquema `meu_mvc`.

Os scripts `database/001_add_password_hash.sql` e
`database/002_create_forum_comments.sql` pertencem ao esquema antigo (`users` e
`forum_comments`) e não devem ser aplicados ao esquema atual. Os comentários do
fórum são vinculados a uma publicação ativa da categoria `acolhimento`; se ainda
não existir uma, a página continua acessível, mas a publicação de comentários
fica indisponível até que um tópico ativo seja cadastrado.


## Integrantes e Divisão de Tarefas

| Integrante | Responsabilidade principal | Entregas |
|---|---|---|
| Davi Fernandes de Sousa Santos | Repositório e organização do Git, template Bootstrap (layout, navbar, estilos), criação da página inicial na pasta views, adicionei uns controllers novos: Controller e HomeController para página inicial, deixei a página inicial mais bonita e com informações novas para agregar o trabalho | 1 |
| Lázaro Rodrigues Rocha | Banco de dados: script `database/schema.sql`, conexão (`Database`) e configuração | 2 |
| [Luiz Fellipe de Almeida Lacerda] | Listagem e cadastro: Create e Read (Controller, Model e Views) e validação dos formulários | 3 |
| Felipe de Oliveira Nunes | Edição e exclusão: Update e Delete (Controller, Model e Views) | 4 |
