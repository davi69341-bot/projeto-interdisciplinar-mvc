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
- Autores podem editar seus próprios tópicos e comentários; moderadores e
  administradores podem editar qualquer conteúdo do fórum. Moderadores analisam
  denúncias e podem remover tópicos e comentários; administradores também podem
  excluir perfis.
- Central de acolhimento e página de notícias com conteúdo de fontes externas.
- Configurações de conta, acessibilidade e aparência, incluindo temas claro e
  escuro.

## Tecnologias

PHP com arquitetura MVC, HTML, CSS, JavaScript e Bootstrap.

## Organização do código

- `public/index.php` é o ponto de entrada: interpreta a rota e chama o controller.
- `app/controllers/` implementa as ações das páginas e valida o acesso às operações.
- `app/models/` reúne consultas e gravações no banco; `app/validators/` valida dados de formulário.
- `app/views/` contém as páginas e componentes HTML, renderizados pelo layout em `layouts/`.
- `public/css/`, `public/js/` e `public/img/` guardam estilos, interações do navegador e imagens.
- `database/schema.sql` descreve as tabelas e inclui dados fictícios de demonstração.
- `config/database.example.php` mostra o formato da configuração de conexão local.

## Estudantes e principais contribuições

| Estudante | Principais contribuições |
| --- | --- |
| Luiz Felipe | Fórum com categorias, tópicos, comentários, curtidas e denúncias; diretório da comunidade, edição de perfis e controles de privacidade. |
| Lázaro Rodrigues | Página de notícias integrada a fontes RSS e aprimoramentos na navegação, no cabeçalho e no painel lateral. |
| Davi Fernandes (Dreamer) | Organização e integração de funcionalidades da aplicação, aprimoramentos de perfis e comunidade e evolução do bate-papo para trocar conversas sem recarregar a página. |
| Felipe Nunes | Implementação inicial das mensagens privadas e contribuições à identidade visual, temas, animações e responsividade do site. |

