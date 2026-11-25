# entrenós

Projeto Interdisciplinar – IFBaiano, Campus Guanambi. Sistema web em PHP (POO, MVC), MySQL e Bootstrap com CRUDE.

## Banco de dados

O esquema `meu_mvc` é definido em [`database/schema.sql`](database/schema.sql) e
contém `usuario`, `categoria`, `publicacao`, `comentario` e `denuncia`. O arquivo
também insere as seis categorias iniciais. Os dados de cadastro são nome,
sobrenome, e-mail e senha; a senha é armazenada em `usuario.senha_hash`.
`foto_perfil` e `banner_perfil` armazenam os caminhos das imagens enviadas, que
ficam em `public/uploads/profiles` (JPG, PNG ou WebP, até 2 MB cada).

### Criar o banco

1. Inicie o MySQL pelo XAMPP.
2. No Prompt de Comando, a partir da pasta do projeto, importe o script:

   ```bat
   C:\xampp\mysql\bin\mysql.exe --default-character-set=utf8mb4 -u root -p < database\schema.sql
   ```

   O script cria o banco `meu_mvc`, as cinco tabelas e as categorias. Se o
   usuário `root` não tiver senha, remova `-p`.
3. Configure `host`, `name`, `user` e `pass` em `config/database.php`. O usuário
   configurado precisa de permissões de leitura e gravação no banco `meu_mvc`.
   Também é possível usar `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` e
   `DB_CHARSET` no ambiente do PHP; quando definidos, substituem os valores do
   arquivo.

Esse script é para criar uma instalação nova. Em um banco existente, faça
backup antes de qualquer alteração; `CREATE TABLE IF NOT EXISTS` não migra
tabelas que já existam. Em bancos antigos, `cpf` e `data_nascimento` podem
continuar como colunas extras; o site não as utiliza.

Comentários do fórum são independentes de publicações e ficam em `comentario`.
As curtidas são guardadas como IDs de usuários nessa mesma tabela, e denúncias
ficam em `denuncia`; o fórum não cria tabelas adicionais para essas ações. Em
uma instalação existente, execute uma vez
[`database/migrations/20261125_forum_interactions.sql`](database/migrations/20261125_forum_interactions.sql)
para adicionar o armazenamento de curtidas e remover a tabela antiga
`curtida_comentario`.

Ao publicar um comentário, escolha uma categoria: apoio, dúvida, informação ou
reflexão. Para adicionar essa coluna a um banco existente, faça backup e execute
uma única vez
[`database/migrations/20261125_comment_categories.sql`](database/migrations/20261125_comment_categories.sql).


## Integrantes e Divisão de Tarefas

| Integrante | Responsabilidade principal | Entregas |
|---|---|---|
| Davi Fernandes de Sousa Santos | Repositório e organização do Git, template Bootstrap (layout, navbar, estilos), criação da página inicial na pasta views, adicionei uns controllers novos: Controller e HomeController para página inicial, deixei a página inicial mais bonita e com informações novas para agregar o trabalho | 1 |
| Lázaro Rodrigues Rocha | Banco de dados: script `database/schema.sql`, conexão (`Database`) e configuração | 2 |
| [Luiz Fellipe de Almeida Lacerda] | Listagem e cadastro: Create e Read (Controller, Model e Views) e validação dos formulários | 3 |
| Felipe de Oliveira Nunes | Edição e exclusão: Update e Delete (Controller, Model e Views) | 4 |
