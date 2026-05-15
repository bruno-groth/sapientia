# 📋 Sapientia — Tasks

> Legenda: `[ ]` pendente · `[~]` em andamento · `[x]` concluído · `[-]` cancelado/removido
>
> O engenheiro deve atualizar este arquivo ao iniciar e ao concluir cada tarefa.
> Adicionar observações relevantes (decisões, arquivos criados, etc.) abaixo de cada tarefa.

---

## Fase 0 — Setup de Ambiente e Base

> Objetivo: ter o projeto rodando localmente com o banco configurado, containers ativos e a base de multitenancy funcionando.

- [x] **0.1** Criar `.env` a partir do `.env.example` e configurar variáveis (DB, Redis, APP_URL, tenant domain)
- [x] **0.2** Iniciar containers Docker via Sail (`./vendor/bin/sail up -d`) e verificar saúde dos serviços
- [x] **0.3** Executar migrations base (`./vendor/bin/sail artisan migrate`)
- [x] **0.4** Executar seeders (`./vendor/bin/sail artisan db:seed`) — roles, permissões, tenant e usuário demo
- [x] **0.5** Verificar acesso à aplicação no browser e login com usuário demo
- [x] **0.6** Verificar Horizon em `/horizon` e Redis conectado
- [x] **0.7** Remover o model/migration/policy `Post` de exemplo (não faz parte do domínio)
- [x] **0.8** Atualizar `DatabaseSeeder` para criar tenant Sapientia demo com usuário admin

---

## Fase 1 — Estrutura do Conhecimento (Knowledge Map)

> Objetivo: CRUD completo da hierarquia Domain → Subdomain → Topic → Concept com isolamento de tenant.

### 1.1 — Data Model

- [x] **1.1.1** Migration + Model `Domain` (`name`, `description`, `color`, `icon`, `priority`, `is_active`, `tenant_id`, `softDeletes`)
- [x] **1.1.2** Migration + Model `Subdomain` (`domain_id`, `name`, `description`, `order`, `tenant_id`, `softDeletes`)
- [x] **1.1.3** Migration + Model `Topic` (`subdomain_id`, `name`, `description`, `order`, `is_skipped`, `tenant_id`, `softDeletes`)
- [x] **1.1.4** Migration + Model `Concept` (`topic_id`, `name`, `description`, `difficulty`, `weight`, `order`, `is_skipped`, `tenant_id`, `softDeletes`)
- [x] **1.1.5** Factories e Seeders com dados demo
- [x] **1.1.6** Feature tests: verificar isolamento de tenant em todos os 4 models

### 1.2 — Backend CRUD

- [x] **1.2.1** `DomainController` (resource) + `StoreDomainRequest` + `UpdateDomainRequest` + `DomainPolicy`
- [x] **1.2.2** `SubdomainController` (resource) + requests + `SubdomainPolicy`
- [x] **1.2.3** `TopicController` (resource) + requests + `TopicPolicy`
- [x] **1.2.4** `ConceptController` (resource) + requests + `ConceptPolicy`
- [x] **1.2.5** Rotas em `routes/web.php` (aninhadas onde fizer sentido)
- [x] **1.2.6** Feature tests para cada controller (CRUD + autorização por role)

### 1.3 — Frontend

- [x] **1.3.1** Layout base `AuthenticatedLayout.vue` com sidebar
- [x] **1.3.2** Componentes UI base: `Button.vue`, `Input.vue`, `Card.vue`, `Badge.vue`, `Modal.vue`, `DomainCard.vue`
- [x] **1.3.3** Página `Knowledge/Domains/Index.vue` — **Mapa do Conhecimento (Visual Grid)**
- [x] **1.3.4** Página `Knowledge/Domains/Show.vue` — detalhe de domain com **Study Queue**
- [x] **1.3.5** Página `Knowledge/Domains/Create.vue` / `Edit.vue`
- [x] **1.3.6** Componente `ConceptRow.vue` — linha de conceito com status e acções
- [x] **1.3.7** CRUD de Subdomain, Topic e Concept (forms inline na árvore)
- [x] **1.3.8** Toggle `is_skipped` em Topics e Concepts

---

## Fase 2 — Sessões de Estudo e Calendário

> Objetivo: registrar estudos diários e visualizar no calendário com miniaturas de referência.

### 2.1 — Data Model

- [x] **2.1.1** Migration + Model `Book` (`title`, `author`, `cover_url`, `year`, `notes`, `tenant_id`, `softDeletes`)
- [x] **2.1.2** Migration pivot `book_concept` (`book_id`, `concept_id`)
- [x] **2.1.3** Migration + Model `StudySession` (`user_id`, `concept_id`, `book_id nullable`, `date`, `duration_minutes`, `notes`, `tenant_id`)
- [x] **2.1.4** Factories + `StudySeeder`
- [x] **2.1.5** Feature tests: `BookTest` + `StudySessionTest`

### 2.2 — Backend

- [x] **2.2.1** `StudySessionController` + requests + Policy
- [x] **2.2.2** `BookController` (resource completo) + Policy
- [x] **2.2.3** Endpoint de sessões agrupadas por dia (suporta 3 meses)
- [x] **2.2.4** `StreakService` — sequências e dias activos na semana
- [x] **2.2.5** Feature tests para calendar e streak calculation

### 2.3 — Frontend

- [x] **2.3.1** Componente `CalendarGrid.vue` — grade mensal com miniaturas
- [x] **2.3.2** Miniaturas visuais no calendário (capas de livros)
- [x] **2.3.3** Painel de detalhe do dia ao clicar
- [x] **2.3.4** Página `StudySessions/Index.vue` — **Calendário de 3 meses**
- [x] **2.3.5** Formulário de sessão — `Create.vue` + `Edit.vue`
- [x] **2.3.6** Streak widget integrado

---

## Fase 3 — Progresso e Dashboard

> Objetivo: calcular e exibir métricas de progresso por Domain e no Dashboard principal.

### 3.1 — Data Model

- [x] **3.1.1** Migration + Model `UserConceptProgress`
- [x] **3.1.2** `StudySessionObserver` auto-atualiza progresso
- [x] **3.1.3** Feature tests: `ProgressTest`

### 3.2 — Backend

- [x] **3.2.1** `ProgressService` — `overallProgress`, `studyQueue`, `domainProgress`
- [x] **3.2.2** `ProgressController` (invokable)
- [x] **3.2.3** `DashboardController` refatorado — **Briefing Diário**
- [x] **3.2.4** Feature tests: ProgressTest

### 3.3 — Frontend

- [x] **3.3.1** Componente `ProgressCircle.vue`
- [x] **3.3.2** Componente `ProgressBar.vue`
- [x] **3.3.3** Componente `WeekBar.vue` (streaks semanais)
- [x] **3.3.4** Página `Dashboard.vue` — Briefing Diário com StudyQueue no topo
- [x] **3.3.5** Página `Progress/Index.vue` — progresso detalhado por domain/subdomain/concept

---

## Fase 4 — Notas e Biblioteca

> Objetivo: capturar notas e reflexões vinculadas ao conhecimento e gerenciar biblioteca de referências.

### 4.1 — Data Model

- [x] **4.1.1** Migration + Model `Note` (`tenant_id`, `user_id`, `concept_id nullable`, `domain_id nullable`, `title nullable`, `content`, `tags json`)
- [ ] **4.1.2** Feature tests: isolamento de tenant em `Note`

### 4.2 — Backend

- [x] **4.2.1** `NoteController` (resource completo) + `NotePolicy`
- [x] **4.2.2** Criação automática de nota ao salvar sessão de estudo (`StudyController@storeSession`)
- [x] **4.2.3** `BookController` atualizado
- [ ] **4.2.4** Feature tests para `NoteController`

### 4.3 — Frontend

- [x] **4.3.1** Página `Notes/Index.vue` — Diário agrupado por data, filtro por domínio
- [x] **4.3.2** Página `Notes/Show.vue` — nota com breadcrumb concept/domain
- [x] **4.3.3** Página `Notes/Create.vue` — nota livre com domain opcional
- [x] **4.3.4** Página `Notes/Edit.vue`
- [x] **4.3.5** Página `Books/Index.vue` — Biblioteca Visual
- [x] **4.3.6** Página `Books/Show.vue` — detalhe do livro com vínculos

---

## Fase 5 — Trilhas de Estudo (Learning Paths)

> Objetivo: planos de estudo sequenciais; trilha activa alimenta o StudyQueue do Dashboard.

> Objetivo FUTURO: criar trilhas personalizadas de estudo e selecionar prioridades de estudo.

### 5.1 — Data Model

- [x] **5.1.1** Migration + Model `LearningPath` (`tenant_id`, `user_id`, `name`, `description`, `is_active`, `softDeletes`)
- [x] **5.1.2** Migration + Model `LearningPathItem` (`learning_path_id`, `concept_id`, `order`) com unique `(path, concept)`
- [ ] **5.1.3** Feature tests: isolamento de tenant em `LearningPath`

### 5.2 — Backend

- [x] **5.2.1** `LearningPathController` — CRUD + `activate` + `deactivate` + `addConcept` + `removeConcept` + `reorder`
- [x] **5.2.2** `LearningPathPolicy` — view/update/delete escopados ao `user_id` + `tenant_id`
- [x] **5.2.3** Rotas em `routes/web.php` (resource + rotas customizadas)
- [ ] **5.2.4** `ProgressService::studyQueue()` prioriza a trilha activa quando existe
- [ ] **5.2.5** Feature tests para `LearningPathController`

### 5.3 — Frontend

- [x] **5.3.1** Página `Planning/Index.vue` — lista de trilhas com badge "Activa", create inline
- [x] **5.3.2** Página `Planning/Show.vue` — trilha visual estilo Duolingo (nós verticais com status), drag & drop para reordenar, picker de conceitos, activate/deactivate
- [x] **5.3.3** Item "Trilhas" no sidebar de navegação
- [ ] **5.3.4** Dashboard `StudyQueue` alimentado pela trilha activa (integração com 5.2.4)

---

## Fase 6 — Modo de Estudo (Study Mode)

> Objetivo: permitir iniciar e registrar um estudo diretamente do mapa de conhecimento, com tela focada por Concept.

### 6.1 — Backend

- [x] **6.1.1** `ProgressService::studyQueue()` integrado
- [x] **6.1.2** `StudyController@show` — concept + breadcrumb + books + notas anteriores + status
- [x] **6.1.3** `StudyController@storeSession` — transacional: cria `StudySession` + atualiza `UserConceptProgress` + cria `Note` se houver texto. Redireciona para `study-sessions.index?day=YYYY-MM-DD`.
- [ ] **6.1.4** Feature tests para Study Mode

### 6.2 — Frontend

- [x] **6.2.1** Página `Study/Show.vue` — tela focada sem sidebar
  - Timer (`StudyTimer.vue`) no topo
  - Descrição do concept
  - Grid de `BookCard` para selecionar referência
  - Textarea de nota
  - Secção "Registar Sessão" no corpo (Status + Duração + Botão)
  - Notas anteriores expansíveis
- [x] **6.2.2** Botão único: **"Finalizar sessão de estudo"** (removido "Registrar e Próximo")
- [x] **6.2.3** Componente `StudyTimer.vue` (Start/Stop/Reset)
- [x] **6.2.4** Selecção visual de referência (`BookCard` seleccionável)

---

## Fase 7 — Relações entre Conceitos — ON-HOLD

- [ ] **7.1** Migration + Model `ConceptRelation`
- [ ] **7.2** Controller + requests
- [ ] **7.3** Feature tests
- [ ] **7.4** UI na página de detalhe de Concept

---

## Fase 8 — Polish e Qualidade

> Objetivo: garantir consistência visual, responsividade e qualidade geral antes de considerar o MVP completo.

### Navegação

- [x] **8.0** Menu "Configuração" listar configurações, 1 dos itens deve ser Domains.

### Estilo e UX

- [x] **8.1** `DomainCard.vue` — fundo branco com radial color wash sutil + linha de cor vertical à esquerda. Mais clássico e refinado.
- [x] **8.2** Clique no `DomainCard` leva para `learning-paths.index`, não para `/domains/{id}`.
- [x] **8.3** `/domains/{id}` — StudyQueue removida; página é exclusivamente configuração da hierarquia.
- [x] **8.4** Study Mode — Status e Duração movidos para o corpo da página (secção "Registar Sessão"), fora do header/footer.
- [x] **8.5** Study Mode — "Registrar e Fechar" → **"Finalizar sessão de estudo"**; "Registrar e Próximo" **removido**.
- [x] **8.6** Após salvar sessão: redireciona para `/study-sessions?day=YYYY-MM-DD`; calendário abre automaticamente o painel do dia.

### Pendentes
- [x] **8.1** Cards devem ser bem impressionantes, futuristas, bonitos. Se só tiver 2, ou 1, centralizar e deixar bem grande. e conforme tiver mais, ir organizando. mais tecnológicos: fundo branco, 23-4 traços curvos verticais sutis da cor ao fundo no meio do card, bordas finas da cor, ar refinado. Grid dinâmico: adaptar colunas à quantidade de domains, não fixo em 3. ocupar a tela toda e parecer bem tecnologico+refinado
- [x] **8.7** Editar sessão do mesmo dia → abrir Study Mode com dados pré-preenchidos (em vez de formulário de edição frio).
- [x] **8.8** Toast notification ao finalizar sessão de estudo (antes do redirect para o calendário).
- [x] **8.9** Bug: capas de livros não renderizam no Calendário e na Biblioteca — corrigido: seeder usava `firstOrCreate` (não actualizava livros já criados sem cover_url); trocado para `updateOrCreate` + `db:seed --class=StudySeeder` aplicado.
- [x] **8.10** Responsividade: calendário 2 meses em tablet, lista vertical em mobile.
- [x] **8.11** Loading skeleton states em listagens (Calendar, Notes, Books, Domains).
- [x] **8.12** Empty states com call-to-action contextual em todas as listagens.
- [ ] **8.13** Cobertura de testes: todos os controllers com feature tests e isolamento de tenant.
- [ ] **8.14** Revisão de segurança: nenhum endpoint aceita `tenant_id` do cliente.
- [x] **8.15** Atualizar todos os docs correspondentes às alterações feitas acima (README, SAPIENTIA.md, FRONTEND_UX.md, TASKS.md, agent.instructions.md)
---

## Fase 9 — IA e Produto Final

> Futuro — não implementar agora.

- [ ] **9.0** *(futuro)* Integração com LLM (OpenAI/Anthropic) em service desacoplado

- [ ] **9.1** Tela de onboarding: utilizador diz "quero aprender X" → IA confirma Domain → IA pergunta objectivo (Clássica? Vestibular? Tudo?) → IA gera Subdomains/Topics/Concepts automaticamente. O utilizador nunca monta a árvore manualmente.
- [ ] **9.2** `POST /ai/suggest-structure` — endpoint stub para gerar hierarquia a partir de um prompt
- [ ] **9.3** Integração com LLM (OpenAI/Anthropic) em service desacoplado
- [ ] **9.4** Indexação de conteúdos na internet relevantes pelo tema estudado
- [ ] **9.4.1** Conteúdo das lições gerado por IA
- [ ] **9.5** Indexação de vídeos YouTube relevantes pelo tema estudado
- [ ] **9.6** Chatbot para tirar dúvidas e documentar insights em tempo real
- [ ] **9.7** Grafo de conhecimento partilhado entre utilizadores (PostgreSQL JSONB vs. Neo4j — decisão arquitetural pendente)
- [ ] **9.8** Widget de recomendações no Dashboard baseado em perfil de aprendizado

---

## Fase 10 — Circuito de Progressão

> "O que fazer a seguir" deve ser sempre óbvio.
- [ ] **10.1** Ao concluir um Concept → sugerir o próximo da trilha activa
- [ ] **10.2** Ao completar um Topic → marco visual de conquista
- [ ] **10.3** Ao completar um Domain → celebração + sugestão do próximo Domain a explorar
- [ ] **10.4** Dashboard: "próximo passo" sempre visível e contextual
- [ ] **10.5** Revisão geral do fluxo: cada ação deve ter consequência visível imediata

---

## Fase 11 — Celebração pós-sessão (Duolingo-style)

> Ao finalizar uma sessão → overlay animado antes de aterrar no Calendário.

- [ ] **11.1** Componente `StudyCelebration.vue` — overlay fullscreen com: streak a aumentar em tempo real, minutos de hoje, barras de progresso animadas, dia a ser "pintado" no calendário, retrato do autor/obra ao fundo em tom âmbar.
- [ ] **11.2** Backend retorna `celebrationData` no redirect pós-sessão: `newStreak`, `progressDelta`, `conceptName`, `bookCover`
- [ ] **11.3** Sequência: salvar → celebração (dispensável) → calendário com dia aberto

---

## Novas Funcionalidades Pendentes

### D.1 — Study Mode: listar toda a biblioteca, não só livros vinculados

A seleção de referência mostra todos os livros. Ao selecionar um não vinculado, o vínculo `concept_book` é criado automaticamente.

- [ ] `StudyController@show` passa todos os `Book` do tenant, não só `concept->books`
- [ ] `BookCard.vue` distingue visualmente "já vinculado" vs "da biblioteca"

### D.2 — Biblioteca: busca via Google Books API (sem `/books/create` manual)

- [ ] `GET /books/search?q=` → `BookController@search` → Google Books API
- [ ] `POST /books/import` → recebe `google_books_id`, persiste em `books`, retorna `Book`
- [ ] Study Mode: campo de busca substitui o grid estático de `BookCard` para adição de referências
- [ ] `/books` — "Buscar obra" como acção primária; criação manual vira rota interna

### D.3 — Conteúdo da lição vem do sistema

- [ ] Migration: adicionar `body text nullable` à tabela `concepts`
- [ ] Seeders com conteúdo markdown de exemplo em português
- [ ] Study Mode renderiza `concept.body` entre o breadcrumb e a área de nota

---

## Notas e Decisões Técnicas

| Data | Decisão | Motivo |
|------|---------|--------|
| 2026-05-09 | Notas criadas via Study Mode são espelhadas na tabela `notes` | Permite que o Diário de Conhecimento seja independente das sessões de estudo. |
| 2026-05-09 | Calendário de 3 meses fixo no frontend | Melhor visualização do histórico imediato conforme spec. |
| 2026-05-09 | Study Queue usa ordem natural da árvore se não houver trilha activa | Garante funcionalidade imediata sem depender da Fase 5. |
| 2026-05-15 | `DomainCard` leva para `learning-paths.index`, não para `domains.show` | Separação clara: cards = acção de estudo; sidebar Configuração = gestão da hierarquia. |
| 2026-05-15 | Domínios partilhados via Inertia shared data (`configDomains`) | Sidebar Configuração precisa dos domínios em todas as páginas sem query por controller. |
| 2026-05-15 | `/domains/{id}` é exclusivamente configuração (sem StudyQueue) | StudyQueue pertence ao Dashboard e ao Learning Path, não à tela de gestão da hierarquia. |
| 2026-05-15 | Após salvar sessão → redirect para `study-sessions.index?day=` | Fecha o ciclo estudo → registo → visualização imediata no calendário. |
| 2026-05-15 | "Registrar e Próximo" removido do Study Mode | O próximo conceito é sempre sugerido pelo Dashboard (StudyQueue), não forçado automaticamente. |
| 2026-05-15 | `StudyTimer` recebe prop `autoStart` (default `true`) | Em modo edição (`!!existingSession.id`) o timer abre parado na duração já registada, evitando sobrescrever a duração original ao guardar. |
| 2026-05-15 | `ProgressCircle` recebe `:stroke-width` (Number), não `stroke-width` (String) | Elimina Vue prop-type warning na consola de produção. |
| 2026-05-15 | `Planning/Index` — card inteiro clicável via `<Link>` | Remover necessidade de clicar no botão interno; UX mais fluida. |
| 2026-05-15 | Study Mode — botão fechar usa `history.back()` | Evita navegar sempre para `/domains/{id}`; respeita o contexto de onde o utilizador veio. |
| 2026-05-15 | Capas de livros servidas localmente (`public/images/books/`) | Wikipedia bloqueia hotlinking server-side (HTTP 400). Imagens descarregadas via Wikipedia REST API, redimensionadas para 300×400 px com ImageMagick e servidas como assets locais. |
| 2026-05-15 | Identidade visual: primary dourado `#C8941A`, fundo creme `#FAF8F3`, sidebar branca | Redesign completo: afasta do azul genérico e aproxima da estética cultural/clássica do produto (âmbar + branco). |
| 2026-05-15 | Tipografia: `Playfair Display` adicionada como `font-heading` | Serif clássico para títulos e logótipo, reforça identidade intelectual/cultural do Sapientia. |
| 2026-05-15 | `CalendarGrid` — células com sessão redesenhadas (retrato 100%, borda dourada, badge checkmark) | Calendário passa a funcionar como vitrine visual do historial: retrato do autor em destaque, borda inferior dourada `border-b-2 border-primary`, checkmark dourado no topo, número do dia sobreposto. |

## QA + Insights — 14/05/2026

> Notas de uso real do produto organizadas por categoria. Originais preservados em bloco ao final.

```
1. Na verdade, eu entendi o que eu quero para a versão final do meu produto. Eu quero um duolingo mas de qualquer conhecimento. Guiado por IA Portanto, para a versão final (oficial) do sistema, elabore a especificação de uma tela que o usuário informe o que ele quer aprender, e quando a pessoa falar que quer aprender Filosofia (por exemplo), o sistema deve reconhecer que economia é um DOMINIO e entender com o usuário se ele tem um caminho preferido (Filosofia Clássica? Filosofia contemporanea?  filosofia para vestibular?) ou se ele quer aprender tudo sobre aquilo mesmo e orientar o caminho para ele. (SUBDOMINIOS, CONCEITOS, etc, só entram nesse momento: quando entendemos o que o usuário quer, e são definidos pela IA para aquela jornada de conhecimento específica do usuário, não deve ser ele quem monta, define. assim como o duolingo, não é o usuário que fala que quer aprender Greetings primeiro, Alimentos depois, verbos, etc. a IA deve fazer isso.

2. TELA /domains
* organizar melhor os dominios na tela, ser dinamico pela quantidade de dominios ocupar a tela, e os cards serem menos COR/NÃO COR e ser um estilo mais clássico/espírito da cor: um fundo branco com traços da cor e uma borda suave, algo com ar de classico
- Ao clicar no domain, deve levar ao learning path desse domain, e não a tela de configuração (/domains/{id})

3. TELA /domains/{id}
* Essa tela deve ter somente as configurações (criar subdomain, criar/editar/remover concept, topic, definir prioridade, pular, etc).


4. TELA de SESSÃO DE ESTUDOS (hoje na rota /concepts/40/study)
- Essa tela não deveria ser só por conceito (/concepts/{id}/study)... Entendo que eu poderia ter a opção de estudar o que eu quiser. Acredito que talvez uma study-session deveria ser uma entidade no banco que se relaciona com um dia do calendario e também com um desses (domain sub domain concept enfim) e ai o sistema que organize isso em camadas lógicas e me entregue.
- O conteudo a ser estudado na sessão de estudo deve vir deuma  construção já existente no sistema antes de eu começar a estudar (inicialmente hard-inserted no banco).
- A tela deveria listar todas as obras da bilbioteca
- "Adicionar Livro" não deveria chamar a /books/create.... na verdade a /books/create não deve existir no frontend, deve ser uma opção de pesquisa de uma API de livros que ja traga tudo. Tem alguma API gratuita? com imagem e tudo? ver arquiteturalmente como isso funcionaria para conseguir relacionar o livro com as coisas (salvar no banco?) e "Adicionar Livro" deveria adicionar um da biblioteca e se não tiver na bilblioteca a mesma listagem puxa da api e salva nos dois (sessão de estudo e biblioteca)
 - Botão de Status e duração não deveriam ficar em nav superior/inferior, deve ficar na tela. ALém disso, mudar "registrar e fechar" para ser "finalizar sessão de estudo" e "registrar e próximo" não deve existir
* Ao salvar esessão de estudo, levar para a tela de Calendário com o dia salvo aberto
* Ao editar, se for o mesmo dia, voltar para uma mesma experiencia para continuar o estudo 
- Faltou toast notification ao salvar
- Adicionar uma tarefa que especifica o Futuro do sistema com IA: trazer automaticamente o conteúdo com IA, indexar principais videos no youtube, chatbot para tirar dúvidas e ja documentar aprendizado e insights. Acho que depois do conteudo gerado talvez faça sentido salvar em uma tabela do banco (ou NOSQL) e relacionar com o grafo daquele conhecimento para futuros usuários? nao sei.

* Etapa 10: Nessa etapa deve ter o Planejamento para a elaboração de um "circuito" do sistema, onde sempre ao concluir uma coisa fique óbvio qual a próxima a se fazer ou qual o valor de se ter feito aquilo.
- Etapa 11: Cada vez que salvar uma sessão de estudo, tela de celebração tipo Duolingo - Mostra a streak aumentando, mostra quando aprendeu, quantos minutos, onde evoluiu, os indicadores que aumentaram aumentando em tempo real, e o dia sendo salvo no calendario, o filosofo/imagem aparecendo ao fundo.
```
---

### A — Visão do Produto Final *(nova fase estratégica — não existe em nenhuma fase anterior)*

**A.1 — "Duolingo de qualquer conhecimento, guiado por IA"**

O produto final não é um sistema de CRUD de conhecimento gerido pelo utilizador — é um sistema onde a IA constrói a jornada. O utilizador diz "quero aprender Filosofia", e a IA: (1) confirma que Filosofia é um Domain; (2) entende o objetivo — Clássica? Contemporânea? Vestibular?; (3) gera automaticamente Subdomains, Topics e Concepts para aquela jornada. O utilizador nunca monta a árvore. Tal como no Duolingo, não é o utilizador que define a sequência — a IA faz isso.

> 📝 **Docs a atualizar:** SAPIENTIA.md (visão do produto), FRONTEND_UX.md (fluxo de onboarding IA), Fase 9 (promover para "Fase Produto Final" com spec de tela de onboarding). O paradigma de "o utilizador cria Domains manualmente" passa a ser "modo avançado / configuração", não o fluxo principal.

---

### D — Novas Funcionalidades *(adições a fases existentes, ampliam o escopo)*

**D.1 — Study Mode — Listar toda a biblioteca, não só livros vinculados ao concept**
A seleção de referência mostra todos os livros da biblioteca. Livros não vinculados ficam disponíveis e, ao selecionar, o vínculo `concept_book` é criado automaticamente.

> *Original:* "A tela deveria listar todas as obras da biblioteca"

> 📝 **Docs a atualizar:** FRONTEND_UX.md (seleção de referência). `StudyController@show` passa todos os `Book`, não só `concept->books`. `BookCard.vue` indica visualmente se já vinculado.

---

**D.2 — Biblioteca — Substituir `/books/create` por busca via API de livros**
Não há página de criação manual de livro. Em vez disso, campo de busca que consulta a **Google Books API** (gratuita, tem capa, ISBN, autor, ano). Se o livro já existe na biblioteca local, usa-o; se não, salva em `books` e vincula. A rota `/books/create` permanece como rota interna de import, sem página Vue pública.

Arquitetura:
- `GET /books/search?q=` → `BookController@search` → Google Books API → retorna lista
- `POST /books/import` → recebe `google_books_id`, persiste, retorna `Book`
- Study Mode: campo de busca substitui o grid de `BookCard` para adição

> *Original:* "'Adicionar Livro' não deveria chamar a /books/create [...] deve ser uma opção de pesquisa de uma API de livros [...] salvar no banco e na biblioteca"

> 📝 **Docs a atualizar:** FRONTEND_UX.md (fluxo de adição de referência), SAPIENTIA.md (fonte de dados da Biblioteca). Criar `BookSearchService`. Remover link "Novo livro" como ação primária de `/books`; substituir por "Buscar obra". Adicionar tarefa à Fase 4.

---

**D.3 — Conteúdo da lição vem do sistema, não é criado pelo utilizador**
O que é estudado em cada sessão (resumo, texto, exercícios) deve existir previamente no banco — inicialmente via seeder/admin, futuramente gerado por IA. O utilizador consome e regista a sua experiência, não cria o conteúdo.

> *Original:* "O conteudo a ser estudado na sessão de estudo deve vir de uma construção já existente no sistema antes de eu começar a estudar (inicialmente hard-inserted no banco)."

Impacto: `Concept` precisa de campo `body` (markdown) com o conteúdo da lição. Study Mode renderiza esse conteúdo.

> 📝 **Docs a atualizar:** SAPIENTIA.md (paradigma de conteúdo: de árvore vazia para conteúdo curado). Migration de `concepts` (adicionar `body text nullable`). Seeders com conteúdo de exemplo. TASKS.md (nova tarefa em Fase 6 ou nova Fase de Conteúdo).

---

### E — Novas Fases Inteiras

**E.1 — Fase 11: Celebração pós-sessão (Duolingo-style)**
Ao finalizar uma sessão, overlay animado com: streak a aumentar em tempo real, minutos de hoje, indicadores de progresso a subir (barras animadas), o dia a ser "pintado" no Calendário, retrato do autor/obra ao fundo em tom âmbar. O redirect para o Calendário (item B.6) acontece após a celebração ser dispensada.

Componentes: `StudyCelebration.vue` (overlay fullscreen). Props: `concept`, `book`, `durationMinutes`, `newStreak`, `progressDelta`.

> *Original:* "Etapa 11: Cada vez que salvar uma sessão de estudo, tela de celebração tipo Duolingo - Mostra a streak aumentando [...] o filosofo/imagem aparecendo ao fundo."

> 📝 **Docs a atualizar:** FRONTEND_UX.md (fluxo pós-sessão — etapa de celebração antes do redirect). TASKS.md (adicionar Fase 11). O item B.6 e E.1 são sequenciais: salvar → celebração → calendário com dia aberto.

---

**E.2 — Fase 10: Circuito de Progressão ("o que fazer a seguir" sempre óbvio)**
Planejar uma Fase para um circuito dentro do app. O sistema deve sempre tornar evidente o próximo passo e o valor do que acabou de ser feito: ao concluir um Concept, sugerir o próximo da trilha; ao completar um Topic, um marco; ao completar um Domain, celebração maior + próximo a-fazer. 

> *Original:* "Etapa 10: Planejamento para a elaboração de um 'circuito' do sistema, onde sempre ao concluir uma coisa fique óbvio qual a próxima a se fazer ou qual o valor de se ter feito aquilo."

> 📝 **Docs a atualizar:** FRONTEND_UX.md (princípio de circuito motivacional no fluxo principal), SAPIENTIA.md (gamificação/progressão). Rever `Dashboard.vue` — "próximo passo" sempre visível. Adicionar marcos de conclusão de Topic e Domain.

---

**E.3 — Fase Futura: IA como motor de conteúdo** *(expansão da Fase 9)*
Trazer automaticamente o conteúdo das lições via IA; indexar vídeos do YouTube relevantes para cada concept; chatbot para tirar dúvidas e documentar insights em tempo real; persistir conteúdo gerado em banco (relacional ou NoSQL) relacionado ao grafo do conhecimento para reutilização entre utilizadores.
A partir desse ponto, as telas manuais de cadastro (/domain/{id}, etc) não serão mais utilizadas, pois sera feito automaticamente pela IA, de forma personalida à solicitação do usuário.

> *Original:* "Futuro do sistema com IA: trazer automaticamente o conteúdo com IA, indexar principais videos no youtube, chatbot para tirar dúvidas [...] relacionar com o grafo daquele conhecimento para futuros usuários."

> 📝 **Docs a atualizar:** SAPIENTIA.md (secção "Futuro da Plataforma"), Fase 9 (expandir: geração de conteúdo, YouTube, chatbot, grafo de conhecimento partilhado). Decisão arquitetural pendente: PostgreSQL JSONB vs. banco de grafos (Neo4j) vs. MongoDB para conteúdo gerado por IA.

---

> **Notas brutas originais** (preservadas integralmente para referência):
>
> 1. "Na verdade, eu entendi o que eu quero para a versão final do meu produto. Eu quero um duolingo mas de qualquer conhecimento. Guiado por IA [...]"
> 2. "TELA /domains: organizar melhor os dominios na tela [...]"
> 3. "TELA /domains/{id}: Essa tela deve ter somente as configurações [...]"
> 4. "TELA de SESSÃO DE ESTUDOS (hoje na rota /concepts/40/study): Essa tela não deveria ser só por conceito [...]"
> 5. "Etapa 10: Planejamento para a elaboração de um 'circuito' [...]"
> 6. "Etapa 11: Cada vez que salvar uma sessão de estudo, tela de celebração tipo Duolingo [...]"
> 7. "nenhuma imagem dos livros e calendario esta aparecendo. resolver."