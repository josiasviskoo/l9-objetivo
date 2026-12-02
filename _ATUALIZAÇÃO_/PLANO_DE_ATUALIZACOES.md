# Plano de atualizações e ajustes: site do Objetivo

**Fonte:** `Guia_visual_ajustes_site_Objetivo.docx` (e o PDF), com o estado das páginas em 18/11/2026.
**Ambiente:** https://desenvolvimento.l9propaganda.com.br/objetivo/
**Código:** tema WordPress em `theme-objetivo-wp/`. A pasta `layout-apresentado/` continua congelada e não deve ser editada.
**Plano criado em:** 02/12/2026 · **Atualizado em:** 02/12/2026, com o tema **v1.7.0** pronto

> **Passo a passo para subir a atualização:** abra o `PLANO_DE_ATUALIZACOES.html` (seção "Como atualizar o site").

## Arquivos desta pasta

| Arquivo | Para que serve |
|---------|----------------|
| `theme-objetivo-wp-v1.7.0.zip` | **Tema novo, com os ajustes.** É este que você sobe no WordPress. |
| `theme-objetivo-wp-ANTERIOR-backup.zip` | Tema do último commit (v1.6.0), para voltar atrás se algo der errado. |
| `PLANO_DE_ATUALIZACOES.html` | Versão visual: passo a passo, checklist e perguntas para o cliente. |
| `PLANO_DE_ATUALIZACOES.md` | Este arquivo: plano técnico. |

---

## Resumo: o que já está pronto no tema v1.7.0

| # | Ajuste | Status |
|---|--------|--------|
| 1 | "Financeiro" sem caixa alta · "Área do Aluno" | ✅ Pronto no tema |
| 1 | Ocultar Exame de bolsas, Sobre e Shop do menu | ✅ Pronto no tema (reversível no Personalizar) |
| 1 | Botão "Conheça o Objetivo" apontando para a página nova | ✅ Automático no primeiro acesso após o upload |
| 2 | Página de escolha (hub) com divisão diagonal + 2 landing pages | ✅ Pronto, com **textos provisórios** e cores no lugar das imagens |
| 2 | Imagens de fundo geradas com IA | 🟡 Falta gerar e enviar pelo Personalizar (prompts prontos no HTML) |
| 2 | Instagram do Objetivo São Carlos | ✅ Respondido: é o mesmo do rodapé. O tema já usa esse automaticamente (deixe o campo próprio em branco). |
| 3 | Unidades da home em 3 blocos (Jr., Colégio, Curso) | ✅ Pronto no tema |
| 4 | Remover "Informações" e centralizar "Agendar visita" | ✅ Pronto (página /unidades/ e home) |
| 5 | Bloco "texto + imagem lado a lado" para as páginas de segmento | ✅ Componente pronto · 🟡 falta inserir as fotos nas páginas |
| 5 | "Motivos para estudar no Objetivo" | ✅ Já aparece nas landing pages · 🔴 texto do "Saiba mais" dos segmentos depende da Ariane |
| 6 | Revisão do conteúdo pedagógico | 🔴 Ariane + aprovação das diretoras |
| 7 | Programas extracurriculares | 🔴 Ariane + aprovação das diretoras |
| 8 | Linha do tempo oculta na home | ✅ Pronto no tema (reversível no Personalizar) |
| 8 | Avisos "Warning" no topo | ✅ Ocultados pelo tema · 🟡 recomendado também ajustar o `wp-config.php` e atualizar o Elementor |

Legenda: ✅ feito · 🟡 você faz no painel/servidor · 🔴 depende do cliente

---

## O que foi alterado no código (v1.6.0 → v1.7.0)

### Item 1: Menu e identificação
- `assets/css/style-main.css`: botões Financeiro/Área do Aluno com `text-transform: none`, para aparecerem como "Financeiro" e "Área do Aluno".
- `header.php`: "Área Restrita" passou a ser "Área do Aluno" (o link não mudou). Rótulo também atualizado em `inc/customizer.php`.
- `inc/ajustes-2026-11.php`: filtro `wp_nav_menu_objects` que **esconde na tela** os itens do menu principal listados em *Personalizar → Conteúdo do site Objetivo → Cabeçalho → "Itens do menu principal ocultos"* (padrão: `Exame de bolsas, Sobre, Shop`).
  - Os itens e as páginas **não são apagados**. Para voltar a exibir, basta apagar o nome do campo.
  - A comparação ignora maiúsculas e acentos e é pelo nome exato (por isso "Sobre o Objetivo" não some). Os subitens de um item oculto somem junto.
  - O Shop também é reconhecido pela classe `menu-item-shop`.

### Item 2: "Conheça o Objetivo"
- Novos arquivos: `inc/conheca.php`, `template-conheca.php`, `template-lp-objetivo-jr.php`, `template-lp-objetivo-sao-carlos.php` e `template-parts/conheca/landing.php`.
- **Migração automática** (roda uma única vez, no primeiro acesso após o upload):
  - cria as páginas `/conheca-o-objetivo/`, `/objetivo-jr/` e `/objetivo-sao-carlos/`, já com os modelos certos;
  - aponta o botão "Conheça o Objetivo" do topo para `/conheca-o-objetivo/`, **somente se** ele ainda estiver sem destino (`#`, vazio ou a home).
- **Página de escolha:** tela dividida na diagonal (laranja = Jr. · azul = São Carlos), com etapas, nome, descrição breve e botão em cada lado. No celular, as metades ficam empilhadas com o corte diagonal.
- **Landing pages:** topo com "Agendar visita" e Instagram → etapas atendidas (com link para as páginas de segmento que existirem) → conteúdo livre do editor (opcional) → "Motivos para estudar no Objetivo" → unidades da marca → faixa do Instagram.
- **Tudo editável** em *Personalizar → Conteúdo do site Objetivo → "Conheça o Objetivo"*: nomes, descrições, botões, 4 imagens (2 da página de escolha e 2 das landing pages), textos de abertura e os 2 Instagrams.
- Os textos padrão são **provisórios**, escritos de forma genérica e sem números ou promessas. Precisam da aprovação do cliente.
- As imagens da página de escolha e as das landing pages são campos separados, para atender a regra "não repetir essas imagens em outros locais do site".

### Item 3: Unidades da home
- `template-parts/front/unidades.php`: o carrossel foi trocado por **3 blocos**. O agrupamento fica em `objetivo_unidades_grupos()` (`inc/conheca.php`):
  - **Objetivo Jr.** (Infantil ao 5º ano): Ed. Infantil Campos Salles, Unid. I Campos Salles, Unid. II Jesuíno de Arruda
  - **Colégio Objetivo** (6º ano ao Médio): Unidade Jesuíno, Unid. São Joaquim (Terceirão)
  - **Curso Objetivo** (Pré-vestibular): Curso Extensivo
- Cada card tem só "Agendar visita", centralizado.

### Item 4: Página de unidades
- `inc/ajustes-2026-11.php`: filtro em `the_content` que remove o botão "Informações" dos cards **sem precisar colar o HTML de novo**. Funciona com o editor de blocos, HTML personalizado e Elementor. Testado com o HTML real: os 6 botões saem e os 6 "Agendar Visita" ficam.
- CSS que centraliza o botão que sobra.
- O arquivo de origem `Conteúdo das Páginas/HTML/unidades.html` também foi atualizado, para não reintroduzir o botão se alguém colar o HTML de novo.
- O link do Google continua no endereço do **rodapé**.

### Item 5: Páginas dos segmentos
- Novo componente CSS `.obj-midia` (texto e imagem lado a lado; `.obj-midia--invertido` troca os lados) e `.obj-banner` (banner entre seções). O bloco nativo "Mídia e texto" do WordPress também funciona.
- Falta: inserir as fotos e o texto "motivos para estudar" no "Saiba mais" de cada segmento (depende de fotos e da Ariane).

### Item 8: Linha do tempo e avisos
- `front-page.php`: a linha do tempo só aparece se a opção *Personalizar → Seção: Nossa História → "Exibir a linha do tempo na página inicial"* estiver marcada (vem desmarcada).
- `inc/ajustes-2026-11.php`: desliga `display_errors` no front-end. Para ver os erros na tela de novo, use `define( 'OBJETIVO_SHOW_PHP_ERRORS', true );` no wp-config.
- Recomendado no servidor: `WP_DEBUG_DISPLAY` false + `WP_DEBUG_LOG` true no `wp-config.php` e atualizar o Elementor. A causa provável do aviso (`Attempt to read property "ID" on null … elementor/core/base/document.php:356`) é o Elementor montando um documento sem post, por exemplo na home.

### Outros
- Versão do tema: 1.7.0 (`style.css` e `OBJETIVO_THEME_VERSION`, o que também força o navegador a baixar o CSS novo).
- Todos os arquivos PHP passaram no `php -l`. Os templates novos foram renderizados com funções do WordPress simuladas e conferidos por screenshot (desktop e celular). **Ainda não foram testados num WordPress real.** Por isso existe a checagem pós-upload no HTML.

---

## Mensagem para o cliente (pronta para enviar)

> Copie o texto abaixo (ou use o botão "Copiar mensagem" no HTML) e troque **[Seu nome]**.
> Já respondidos e fora da mensagem: Instagram do Objetivo São Carlos (é o mesmo do rodapé) · link da Área do Aluno (não muda).

### Versão completa (e-mail)

```text
Assunto: Site do Objetivo: ajustes aplicados e alguns pontos para aprovação

Olá, tudo bem?

Aplicamos no site em desenvolvimento os ajustes do guia visual que vocês nos enviaram. Vocês já podem conferir aqui:
https://desenvolvimento.l9propaganda.com.br/objetivo/

━━━━━━━━━━━━━━━━━━━━
O QUE JÁ FOI FEITO
━━━━━━━━━━━━━━━━━━━━

• Menu: o botão agora aparece como "Financeiro" (só com a inicial maiúscula), e "Área restrita" passou a se chamar "Área do Aluno". Os itens Exame de bolsas, Sobre e Shop foram desativados temporariamente do menu. As páginas continuam salvas e podem voltar a qualquer momento.

• Nova página "Conheça o Objetivo" (botão amarelo no topo do site): a primeira tela é dividida na diagonal entre Objetivo Jr. e Objetivo São Carlos, e cada lado leva à sua própria página:
   – Página de escolha: https://desenvolvimento.l9propaganda.com.br/objetivo/conheca-o-objetivo/
   – Objetivo Jr.: https://desenvolvimento.l9propaganda.com.br/objetivo/objetivo-jr/
   – Objetivo São Carlos: https://desenvolvimento.l9propaganda.com.br/objetivo/objetivo-sao-carlos/
  Cada página tem o botão "Agendar visita", as etapas atendidas, os motivos para estudar no Objetivo, as unidades e o botão do Instagram. No Objetivo São Carlos usamos o mesmo Instagram do rodapé, como vocês confirmaram.

• Página inicial: as unidades agora aparecem em três blocos, para o visitante identificar logo a etapa atendida:
   – Objetivo Jr.: Educação Infantil ao 5º ano
   – Colégio Objetivo: 6º ano ao Ensino Médio
   – Curso Objetivo: Pré-vestibular

• Cartões das unidades: ficou apenas o botão "Agendar visita", centralizado, levando ao WhatsApp de cada unidade. Retiramos o botão "Informações" da página de Unidades e também da página inicial, para manter o mesmo padrão. O endereço de cada unidade no rodapé continua levando ao Google.

• A linha do tempo "Nossa História" foi desativada temporariamente na página inicial.

• Os avisos técnicos que apareciam no topo das páginas foram removidos.

━━━━━━━━━━━━━━━━━━━━
PARA SEGUIRMOS, PRECISAMOS DE VOCÊS
━━━━━━━━━━━━━━━━━━━━

1) APROVAÇÃO DOS TEXTOS DA PÁGINA "CONHEÇA O OBJETIVO"

Para a página não ficar vazia, escrevemos textos provisórios. Pedimos que leiam e aprovem, ou nos enviem as alterações (podem responder nesta própria mensagem):

▸ Objetivo Jr.: texto da página de escolha
"Da Educação Infantil ao 5º ano: um ambiente acolhedor, em que a criança aprende com alegria, ganha autonomia e constrói as bases para toda a vida escolar."
Botão: "Conhecer o Objetivo Jr."

▸ Objetivo São Carlos: texto da página de escolha
"Do 6º ano ao pré-vestibular: ensino forte, acompanhamento de perto e a tradição de aprovações do Objetivo para preparar o aluno para o ENEM, os vestibulares e o futuro."
Botão: "Conhecer o Objetivo São Carlos"

▸ Página do Objetivo Jr.: texto de abertura
"No Objetivo Jr., cada fase da infância é respeitada. Unimos o material didático do Sistema de Ensino Objetivo a um acompanhamento próximo das famílias, para que a criança aprenda com segurança, curiosidade e prazer."

▸ Página do Objetivo São Carlos: texto de abertura
"Do Ensino Fundamental II ao pré-vestibular, o aluno conta com o material e a metodologia do Sistema de Ensino Objetivo, professores dedicados e uma preparação consistente para o ENEM e os principais vestibulares do país."

Se quiserem acrescentar algum diferencial específico de cada segmento (estrutura, projetos, resultados), é só nos enviar que incluímos.

2) IMAGENS DE FUNDO DA PÁGINA "CONHEÇA O OBJETIVO"

Conforme o guia, as imagens dos dois lados serão criadas com inteligência artificial: crianças no lado do Objetivo Jr. e adolescentes e jovens no lado do Objetivo São Carlos. Elas não serão usadas em nenhum outro lugar do site. Enquanto isso, a página usa fundos nas cores do Objetivo.

Para produzirmos, precisamos saber:
 a) Quem da escola vai aprovar as imagens antes da publicação?
 b) Existe alguma restrição ou preferência? Por exemplo:
    – evitar uniforme (a inteligência artificial não reproduz o uniforme real com fidelidade e pode criar um modelo diferente);
    – não incluir o logotipo nas imagens;
    – ambiente desejado (sala de aula, pátio, biblioteca, laboratório);
    – qualquer outro cuidado que considerem importante.

3) FOTOS REAIS PARA AS PÁGINAS DOS SEGMENTOS

Para deixar as páginas de Educação Infantil, Fundamental I, Fundamental II, Ensino Médio e Pré-Vestibular mais humanas e agradáveis de ler, com texto e imagem lado a lado como o Auber prefere, precisamos de fotos reais da escola. Nossa sugestão:
 • de 4 a 6 fotos por segmento: alunos em sala, atividades, laboratório, pátio, eventos, professores com alunos;
 • fotos na horizontal e em boa resolução (o arquivo original do celular ou da câmera; prints ou fotos reenviadas pelo WhatsApp perdem qualidade);
 • envio por uma pasta compartilhada (Google Drive ou similar), com uma subpasta para cada segmento.

Importante: os alunos que aparecem nas fotos têm autorização de uso de imagem assinada pelos responsáveis? Só publicaremos fotos com essa autorização.

4) REVISÃO DE CONTEÚDO COM A ARIANE

O guia pede que a Ariane revise e, se possível, melhore os seguintes conteúdos:
 • Proposta Pedagógica: https://desenvolvimento.l9propaganda.com.br/objetivo/proposta-pedagogica/
 • Programas Extracurriculares: https://desenvolvimento.l9propaganda.com.br/objetivo/programas-extracurriculares/ (textos e atividades oferecidas em cada segmento);
 • os "motivos para estudar no Objetivo" de cada segmento, que vão entrar no "Saiba mais" das páginas de Educação Infantil, Fundamental I e II, Ensino Médio e Pré-Vestibular.

Também pedimos que ela compare as páginas com o site da rede Objetivo (por exemplo: https://objetivo.br/ensino/infantil.aspx), principalmente a proposta educacional e o material didático, e nos indique o que vale para a unidade de São Carlos e ainda falta no novo site.

Qual o prazo que a Ariane consegue para nos enviar esse material? Pode ser em um documento (Word ou Google Docs) separado por página.

5) APROVAÇÃO DAS DIRETORAS

Depois da revisão da Ariane, os textos passam pela aprovação das diretoras antes de serem publicados. Para organizarmos o cronograma, pedimos que nos informem:
 a) quem são as pessoas que aprovam os conteúdos;
 b) o prazo médio para essa aprovação.

━━━━━━━━━━━━━━━━━━━━

Ficamos à disposição para qualquer dúvida. Assim que recebermos esses retornos, aplicamos tudo no site.

Abraço,
[Seu nome]
L9 Propaganda
```

### Versão curta (WhatsApp)

```text
Olá! Tudo bem? 😊

Os ajustes do guia visual já estão no site em desenvolvimento: https://desenvolvimento.l9propaganda.com.br/objetivo/

✅ Menu atualizado ("Financeiro", "Área do Aluno"; Exame de bolsas, Sobre e Shop desativados temporariamente)
✅ Nova página "Conheça o Objetivo", com Objetivo Jr. e Objetivo São Carlos: https://desenvolvimento.l9propaganda.com.br/objetivo/conheca-o-objetivo/
✅ Unidades da página inicial em 3 blocos (Jr., Colégio e Curso)
✅ Cartões das unidades só com "Agendar visita"
✅ Linha do tempo desativada e avisos técnicos removidos

Para seguirmos, precisamos de 5 retornos (mandei os detalhes por e-mail):
1️⃣ Aprovar os textos da página "Conheça o Objetivo"
2️⃣ Imagens com IA: quem aprova e se há alguma restrição (uniforme, logo…)
3️⃣ Fotos reais da escola para as páginas dos segmentos (4 a 6 por segmento, com autorização de uso de imagem)
4️⃣ Prazo da Ariane para revisar a proposta pedagógica, os extracurriculares e os "motivos para estudar"
5️⃣ Quem são as diretoras que aprovam os textos e qual o prazo

Obrigado! 🙌
```

**Internas (não vão para o cliente):**
- Acesso ao `wp-config.php` / `debug.log` do servidor, para tratar a causa do aviso do Elementor.
- Confirmar o nome da pasta do tema no servidor (`theme-objetivo-wp`) antes do upload.

## Itens temporários (para reverter depois)

| O que | Onde reativar |
|-------|---------------|
| Exame de bolsas, Sobre, Shop no menu | Personalizar → Conteúdo do site Objetivo → Cabeçalho → apagar os nomes do campo "Itens do menu principal ocultos" |
| Linha do tempo "Nossa História" na home | Personalizar → Conteúdo do site Objetivo → Seção: Nossa História → marcar "Exibir a linha do tempo…" |

## Checklist de validação (depois do upload)
- [ ] Topo: "Financeiro" e "Área do Aluno" sem caixa alta.
- [ ] Menu sem Exame de bolsas, Sobre e Shop (desktop e celular).
- [ ] "Conheça o Objetivo" abre a página dividida na diagonal; os dois botões levam às landing pages.
- [ ] Home: unidades em 3 blocos, sem linha do tempo.
- [ ] /unidades/: 6 cards só com "Agendar visita", centralizado, e cada um abre o WhatsApp certo.
- [ ] Nenhum "Warning" no topo de nenhuma página (abrir também numa janela anônima).
- [ ] Celular: página de escolha empilhada e legível.
