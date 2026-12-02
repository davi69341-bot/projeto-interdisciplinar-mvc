# entrenós

O entrenós é uma plataforma web criada como projeto interdisciplinar do IF
Baiano, Campus Guanambi. Seu objetivo é aproximar mulheres de informações
confiáveis, espaços de conversa e caminhos de acolhimento, em uma experiência
acessível e responsiva.

## Principais recursos

- Comunidade com diretório de perfis, controles de privacidade e conversas
  privadas.
- Fórum temático com tópicos, discussões, curtidas, denúncias de perfis,
  tópicos e comentários e carregamento progressivo.
- Moderadores analisam denúncias e podem remover tópicos e comentários;
  administradores também podem excluir perfis.
- Central de acolhimento e página de notícias com conteúdo de fontes externas.
- Configurações de conta, acessibilidade e aparência, incluindo temas claro e
  escuro.

## Tecnologias

PHP com arquitetura MVC, HTML, CSS, JavaScript e Bootstrap.

## Atualização do banco de dados

Para instalações existentes, execute os scripts na ordem no banco `meu_mvc`:

1. `database/migrations/2026_12_01_topic_denuncias.sql`
2. `database/migrations/2026_12_01_profile_denuncias.sql`

Eles atualizam a tabela `denuncia` para aceitar tópicos e perfis além de
comentários. Em instalações novas, o `database/schema.sql` já inclui essa
estrutura.

## Estudantes e principais contribuições

| Estudante | Principais contribuições |
| --- | --- |
| Luiz Felipe | Fórum com categorias, tópicos, comentários, curtidas e denúncias; diretório da comunidade, edição de perfis e controles de privacidade. |
| Lázaro Rodrigues | Página de notícias integrada a fontes RSS e aprimoramentos na navegação, no cabeçalho e no painel lateral. |
| Davi Fernandes (Dreamer) | Organização e integração de funcionalidades da aplicação, aprimoramentos de perfis e comunidade e evolução do bate-papo para trocar conversas sem recarregar a página. |
| Felipe Nunes | Implementação inicial das mensagens privadas e contribuições à identidade visual, temas, animações e responsividade do site. |

