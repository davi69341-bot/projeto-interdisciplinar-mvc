# entrenós

Projeto interdisciplinar do IF Baiano, Campus Guanambi: uma plataforma de
informação, acolhimento e apoio para mulheres.

O sistema oferece perfis e comunidade, fórum de conversas, notícias, central de
apoio, configurações de conta e a página pública Sobre nós. Essa página usa os
nomes indicados pela equipe, histórias fictícias de exemplo e reserva um espaço
para a foto; revisem as biografias antes da apresentação final.

No fórum, os tópicos são carregados em lotes e a resposta fica acessível desde o
início da conversa.

Na página da comunidade, pessoas autenticadas podem trocar mensagens privadas
com perfis que estejam visíveis no diretório.

As configurações de leitura e aparência, incluindo tema claro, escuro ou do
sistema, são salvas no navegador.

**Tecnologias:** PHP (MVC e orientação a objetos), MySQL, HTML, CSS, JavaScript
e Bootstrap.

O esquema completo do banco de dados para novas instalações está em
[`database/schema.sql`](database/schema.sql).

O esquema também inclui perfis fictícios de demonstração, identificados como
tais na comunidade. Para adicioná-los a um banco já existente, execute o
`database/schema.sql` novamente: os perfis de demonstração são atualizados sem
alterar a conta de administrador nem os demais usuários.

## Banco de dados

O site usa as tabelas `usuario`, `mensagem_privada`, `categoria`, `publicacao`,
`comentario` e `denuncia`. O arquivo `database/schema.sql` cria o banco `meu_mvc`,
essas tabelas e os dados de demonstração. Para uma instalação nova, importe esse
arquivo pelo phpMyAdmin ou pelo cliente MySQL.

Em bancos já existentes, `CREATE TABLE IF NOT EXISTS` não adiciona colunas a
tabelas antigas. Se a tabela `usuario` ainda não tiver `descricao_perfil`,
execute uma vez [`database/migrations/20261126_add_profile_description.sql`](database/migrations/20261126_add_profile_description.sql).
Não execute essa atualização se a coluna já existir.

Para habilitar as mensagens em uma instalação existente, execute uma vez
[`database/migrations/20261127_create_private_messages.sql`](database/migrations/20261127_create_private_messages.sql).

Curtidas ficam armazenadas em `comentario.curtidos_por`; notícias são carregadas
de um feed RSS. Por isso, esses recursos não precisam de tabelas próprias.
