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
| Luiz Felipe | Desenvolveu funcionalidades centrais do fórum — categorias, tópicos, comentários e curtidas — e da comunidade, incluindo diretório de membros, edição de perfis e controles de privacidade. |
| Lázaro Rodrigues | Criou a página de notícias integrada a feeds RSS e contribuiu para a navegação, o cabeçalho e o painel lateral do site. |
| Davi Fernandes (Dreamer) | Integração e evolução da aplicação; edição de tópicos e comentários; denúncias de conteúdos e perfis e caixa de moderação com permissões para moderadores e administradores; melhorias de acessibilidade, perfis e comunidade; bate-papo atualizado sem recarregar a página e com painel redimensionável. |
| Felipe Nunes | Implementou a base das mensagens privadas e contribuiu para a identidade visual, os temas claro e escuro, as animações e a responsividade do site. |

