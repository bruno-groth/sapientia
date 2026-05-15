# 📋 Sapientia — Tasks

> Legenda: `[ ]` pendente · `[~]` em andamento · `[x]` concluído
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
- [ ] **0.5** Verificar acesso à aplicação no browser e login com usuário demo
- [ ] **0.6** Verificar Horizon em `/horizon` e Redis conectado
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
- [x] **1.1.5** Factories e Seeders com dados demo (ex: Domain "Filosofia" com subdomains/topics/concepts)
- [x] **1.1.6** Feature tests: verificar isolamento de tenant em todos os 4 models

### 1.2 — Backend CRUD

- [x] **1.2.1** `DomainController` (resource) + `StoreDomainRequest` + `UpdateDomainRequest` + `DomainPolicy`
- [x] **1.2.2** `SubdomainController` (resource) + requests + `SubdomainPolicy`
- [x] **1.2.3** `TopicController` (resource) + requests + `TopicPolicy`
- [x] **1.2.4** `ConceptController` (resource) + requests + `ConceptPolicy`
- [x] **1.2.5** Rotas em `routes/web.php` (aninhadas onde fizer sentido)
- [x] **1.2.6** Feature tests para cada controller (CRUD + autorização por role)

### 1.3 — Frontend (v1 entregue — refazer conforme `FRONTEND_UX.md` na nova secção "Frontend — Fluxos de UX")

> ⚠️ As tarefas abaixo entregaram a v1 funcional. A reescrita orientada por fluxo de UX está consolidada na secção **"Frontend — Fluxos de UX"** (Fluxos F1–F10) mais abaixo.

- [x] **1.3.1** Layout base `AuthenticatedLayout.vue` com sidebar (nav atualizada para Conhecimento) *(refazer em F1.6)*
- [ ] **1.3.2** Componentes UI base: `Button.vue`, `Input.vue`, `Card.vue`, `Badge.vue`, `Modal.vue` *(substituído por F1.2–F1.4)*
- [x] **1.3.3** Página `Knowledge/Domains/Index.vue` — lista de domains com progresso *(refazer em F3.2 como grid de DomainCard)*
- [x] **1.3.4** Página `Knowledge/Domains/Show.vue` — detalhe de domain com subdomains em árvore *(refazer em F3.5 com StudyQueue + KnowledgeTree)*
- [x] **1.3.5** Página `Knowledge/Domains/Create.vue` / `Edit.vue` — formulário de domain (cor, ícone, prioridade) *(manter, harmonizar em F3.6)*
- [ ] **1.3.6** Componente `KnowledgeTree.vue` *(substituído por F3.4)*
- [x] **1.3.7** CRUD de Subdomain, Topic e Concept (forms inline dentro da árvore — Show.vue) *(manter, integrar em F3.4)*
- [x] **1.3.8** Toggle `is_skipped` em Topics e Concepts diretamente na árvore *(manter, integrar em F3.3/F3.4)*

---

## Fase 2 — Sessões de Estudo e Calendário

> Objetivo: registrar estudos diários e visualizar no calendário com miniaturas de referência.

### 2.1 — Data Model

- [x] **2.1.1** Migration + Model `Book` (`title`, `author`, `cover_url`, `year`, `notes`, `tenant_id`, `softDeletes`)
- [x] **2.1.2** Migration pivot `book_concept` (`book_id`, `concept_id`) — nome corrigido para ordem alfabética do Laravel
- [x] **2.1.3** Migration + Model `StudySession` (`user_id`, `concept_id`, `book_id nullable`, `date`, `duration_minutes`, `notes`, `tenant_id`)
- [x] **2.1.4** Factories (`BookFactory`, `StudySessionFactory`) + `StudySeeder` com 6 livros clássicos e ~20 sessões nos últimos 35 dias
- [x] **2.1.5** Feature tests: `BookTest` (8 testes) + `StudySessionTest` (9 testes) com isolamento de tenant
  - Nota: `tenant_id` adicionado ao `$fillable` de todos os models — segurança mantida nos controllers (nunca lido do request)

### 2.2 — Backend

- [x] **2.2.1** `StudySessionController` (index/create/store/edit/update/destroy) + `StoreStudySessionRequest` + `UpdateStudySessionRequest` + `StudySessionPolicy`
- [x] **2.2.2** `BookController` (resource completo) + `StoreBookRequest` + `UpdateBookRequest` + `BookPolicy`
- [x] **2.2.3** Endpoint `GET /study-sessions?month=YYYY-MM` retornando sessões agrupadas por dia com concept + book (integrado no `StudySessionController::index`)
- [x] **2.2.4** `StreakService` — `currentStreak(User)`, `bestStreak(User)`, `activeDaysInWeek(User)` injectado no controller
- [~] **2.2.5** Feature tests para calendar endpoint e streak calculation — cobertura nos `StudySessionTest`; testes unitários para `StreakService` pendentes

### 2.3 — Frontend (v1 entregue — refazer conforme spec no Fluxo F5)

> ⚠️ Calendário v1 simplificado para 1 mês. Spec pede 3 meses simultâneos com miniaturas culturais — reescrita no Fluxo F5.

- [x] **2.3.1** Componente `CalendarGrid.vue` (inline) *(extrair para componente em F5.2)*
- [x] **2.3.2** Componente `CalendarDay.vue` (inline) *(extrair + adicionar `CulturalThumbnail` em F5.1)*
- [x] **2.3.3** Componente `CalendarDayTooltip.vue` (inline) *(substituído por painel inline de detalhe em F5.4)*
- [~] **2.3.4** Página `Calendar/Index.vue` — v1 com 1 mês *(refazer com 3 meses em F5.3)*
- [x] **2.3.5** Formulário de sessão — `StudySessions/Create.vue` + `StudySessions/Edit.vue` *(rebaixado a ação secundária em F5.5; registo principal vai para Modo de Estudo)*
- [~] **2.3.6** Streak widget *(reintegrar no Dashboard F2 e Progresso F9)*
- [ ] **2.3.7** Filtro por Domain no calendário *(integrado em F5.3)*

---

## Fase 3 — Progresso e Dashboard

> Objetivo: calcular e exibir métricas de progresso por Domain e no Dashboard principal.

### 3.1 — Data Model

- [x] **3.1.1** Migration + Model `UserConceptProgress` (`user_id`, `concept_id`, `status`, `mastery_score`, `last_reviewed_at`, `tenant_id`) — criado na Fase 2, populado pelo `StudySeeder`
- [x] **3.1.2** `StudySessionObserver` auto-cria/atualiza `UserConceptProgress` ao criar sessão — cada sessão +0.25 mastery_score (4 sessões = completed)
- [x] **3.1.3** Feature tests: `ProgressTest` (10 testes) — Observer, ProgressService, page access

### 3.2 — Backend

- [x] **3.2.1** `ProgressService` — `domainProgress()`, `detailedProgress()`, `overallProgress()`, `stats()`; fórmula: Σ(weight × mastery_score) / Σ(weight); exclui skipped topics/concepts
- [x] **3.2.2** `ProgressController` (invokable) — `GET /progress` → `Progress/Index`
- [x] **3.2.3** `DashboardController` refatorado — injeta `ProgressService` + `StreakService`; retorna domainProgress, overallProgress, streaks, studyTimeHours, completedConcepts, recentSessions, **studyQueue** (via `ProgressService::studyQueue()`), **activeDays** (via `StreakService::activeDaysInWeek()`) — F2.3 concluído
- [x] **3.2.4** Feature tests: ProgressTest cobre domainProgress, overallProgress, skipped exclusion, subdomain breakdown

### 3.3 — Frontend (v1 entregue — refactor por fluxo nos Fluxos F2 e F9)

> ⚠️ Componentes UI (`ProgressCircle`, `ProgressBar`, `StatsCard`) preservados. Dashboard v1 é painel de métricas; spec pede briefing diário com `StudyQueue` no topo — refazer em F2.

- [x] **3.3.1** Componente `ProgressCircle.vue` *(reutilizar em F9.1)*
- [x] **3.3.2** Componente `ProgressBar.vue` *(reutilizar em F2 / F3 / F9)*
- [x] **3.3.3** Componente `StatsCard.vue` *(uso com moderação — spec deprioriza)*
- [ ] **3.3.4** ~~`NextStudyWidget.vue`~~ *(substituído pelo `StudyQueue.vue` em F2.2, alimentado por trilha activa em F8.5)*
- [x] **3.3.5** Página `Dashboard.vue` v1 *(refazer como briefing diário em F2.1–F2.5)*
- [x] **3.3.6** Página `Progress/Index.vue` v1 *(harmonizar em F9.1–F9.3 com WeekBar)*

---

## Fase 4 — Notas e Biblioteca

> Objetivo: capturar notas e reflexões vinculadas ao conhecimento e gerenciar biblioteca de referências.

### 4.1 — Data Model

- [ ] **4.1.1** Migration + Model `Note` (`user_id`, `concept_id nullable`, `domain_id nullable`, `title`, `content`, `tags json`, `tenant_id`, `softDeletes`)
- [ ] **4.1.2** Feature tests: isolamento de tenant em `Note`

### 4.2 — Backend

- [ ] **4.2.1** `NoteController` (resource) + requests + `NotePolicy`
- [ ] **4.2.2** Filtros em `NoteController::index` por domain, concept e busca full-text
- [ ] **4.2.3** `BookController` já criado na fase 2 — adicionar endpoint de associação `concept_book`
- [ ] **4.2.4** Feature tests para `NoteController` (CRUD + filtros)

### 4.3 — Frontend (substituído pelos Fluxos F6 Notas e F7 Biblioteca)

> ⚠️ Notas reposicionadas como "diário de conhecimento" (F6), criadas principalmente no Modo de Estudo (F4). Biblioteca reposicionada como grid visual cultural (F7), não CRUD.

- [ ] **4.3.1** ~~`Notes/Index.vue` CRUD~~ *(refazer em F6.3 — lista agrupada por data, sem paginação)*
- [ ] **4.3.2** ~~`Notes/Show.vue`~~ *(refazer em F6.4 com breadcrumb + link "Retomar estudo")*
- [ ] **4.3.3** ~~`Notes/Create.vue`/`Edit.vue`~~ *(simplificado em F6.5 — reflexões livres apenas; nota de estudo cria-se no Modo de Estudo F4)*
- [ ] **4.3.4** ~~`Library/Index.vue`~~ *(refazer em F7.1 como grid visual com `CulturalThumbnail`)*
- [ ] **4.3.5** ~~`Library/Create.vue`/`Edit.vue`~~ *(refazer em F7.3 minimalista; vinculação a concepts no Show — F7.2)*
- [ ] **4.3.6** Imagens reais nos livros e calendário *(promovido a F1.7 + componente `CulturalThumbnail` em F1.1)*

---

## Fase 5 — Planejamento e Learning Paths

> Objetivo: criar trilhas personalizadas de estudo e selecionar prioridades de estudo.

### 5.1 — Data Model

- [ ] **5.1.1** Migration + Model `LearningPath` (`user_id`, `name`, `description`, `tenant_id`)
- [ ] **5.1.2** Migration + Model `LearningPathItem` (`learning_path_id`, `concept_id`, `order`)
- [ ] **5.1.3** Feature tests: isolamento e ordenação de learning paths

### 5.2 — Backend

- [ ] **5.2.1** `LearningPathController` (resource) + requests + `LearningPathPolicy`
- [ ] **5.2.2** Endpoint para reordenar items de learning path (PATCH com array de ids + orders)
- [ ] **5.2.3** Lógica de "próximo concept" — primeiro item `not_started` da learning path ativa
- [ ] **5.2.4** Feature tests para learning paths

### 5.3 — Frontend (substituído pelo Fluxo F8)

- [ ] **5.3.1** ~~`Planning/Index.vue`~~ *(refazer em F8.2)*
- [ ] **5.3.2** ~~`Planning/Show.vue` drag&drop~~ *(refazer em F8.3 + F8.4)*
- [ ] **5.3.3** Integrar trilha activa com `StudyQueue` *(F8.5 + F8.6 — substitui `NextStudyWidget`)*

---

## Fase 6 — Modo de Estudo (Study Mode)

> Objetivo: permitir iniciar e registrar um estudo diretamente do mapa de conhecimento, com tela focada por Concept.

### 6.1 — Backend

- [ ] **6.1.1** Endpoint `GET /domains/{domain}/study-queue` — retorna lista de Concepts recomendados para estudo (in_progress primeiro, depois not_started, por ordem, excluindo skipped), agrupados por Subdomain → Topic
- [ ] **6.1.2** Endpoint `GET /concepts/{concept}/study` — retorna dados completos do concept para o Study Mode: description, breadcrumb, books vinculados, notes anteriores, status atual de progresso
- [ ] **6.1.3** Endpoint `POST /concepts/{concept}/study-session` — cria StudySession + atualiza UserConceptProgress + cria Note (se houver) em uma única operação transacional (`StudySessionService`)
- [ ] **6.1.4** Feature tests: study queue respeitando order/skipped, transação de registro completo

### 6.2 — Frontend (PROMOVIDO — substituído pelo Fluxo F4, próximo bloco de trabalho)

> 🎯 Modo de Estudo é o fluxo central do produto conforme `FRONTEND_UX.md`. Promovido para ser executado logo após F1–F3.

- [ ] **6.2.1** ~~"Estudar Hoje" em `Domains/Show`~~ *(integrado em F3.5 via `StudyQueue` F2.2)*
- [ ] **6.2.2** ~~`Study/Show.vue`~~ *(refazer em F4.6)*
- [ ] **6.2.3** ~~`StudyTimer.vue`~~ *(F4.4)*
- [ ] **6.2.4** ~~`ConceptStudyCard.vue`~~ *(F4.9)*
- [ ] **6.2.5** ~~"Registrar e Próximo"~~ *(F4.7)*
- [ ] **6.2.6** ~~"Registrar e Finalizar"~~ *(F4.8)*

---

## Fase 7 — Relações entre Conceitos

> Objetivo: modelar conexões entre conceitos (depends_on, related_to, contradicts, inspired_by).

- [ ] **7.1** Migration + Model `ConceptRelation` (`concept_id`, `related_concept_id`, `type enum`, `tenant_id`)
- [ ] **7.2** Controller + requests para gerenciar relações de um concept
- [ ] **7.3** Feature tests: isolamento de tenant em relações
- [ ] **7.4** UI: seção de relações na página de detalhe de Concept (listar + adicionar + remover)

---

## Fase 8 — Polish e Qualidade

> Objetivo: garantir consistência visual, responsividade e qualidade geral antes de considerar o MVP completo.

- [ ] **8.1** Revisar todos os componentes UI contra `design-system.MD` (cores, fontes, bordas, sombras)
- [ ] **8.2** Responsividade: calendário adaptado para tablet (2 meses), lista para mobile
- [ ] **8.3** Loading states em todas as páginas Inertia (skeleton loaders ou spinners)
- [ ] **8.4** Empty states em todas as listagens (mensagem + call-to-action)
- [ ] **8.5** Mensagens de feedback (toasts/alerts) em operações CRUD
- [ ] **8.6** Cobertura de testes: garantir que todos os controllers têm feature tests com isolamento de tenant
- [ ] **8.7** Revisão de segurança: verificar que nenhum endpoint aceita `tenant_id` do cliente

---

## Fase 9 — IA (Fase Futura)

> Não implementar agora. Registrar como planejamento.

- [ ] **9.1** *(futuro)* Endpoint stub `POST /ai/suggest-structure` para um Domain
- [ ] **9.2** *(futuro)* Integração com LLM (OpenAI/Anthropic) em service desacoplado
- [ ] **9.3** *(futuro)* Widget de recomendações no Dashboard baseado em progresso
- [ ] **9.4** *(futuro)* Geração de insights a partir de notas por Domain
- [ ] **9.5** *(futuro)* No Study Mode, sugestão do próximo conceito gerada por IA com base no perfil de aprendizado

- [ ] **8.1** *(futuro)* Endpoint stub `POST /ai/suggest-structure` para um Domain (retorna Subdomains/Topics/Concepts sugeridos)
- [ ] **8.2** *(futuro)* Integração com LLM (OpenAI/Anthropic) em service desacoplado
- [ ] **8.3** *(futuro)* Widget de recomendações no Dashboard baseado em progresso
- [ ] **8.4** *(futuro)* Geração de insights a partir de notas por Domain

---

## 🎨 Frontend — Fluxos de UX

> Esta secção reorganiza todo o frontend pelos **fluxos de experiência** descritos em `FRONTEND_UX.md`, em vez de por entidade/CRUD. Pergunta central: **"o que o utilizador quer fazer agora?"**.
>
> As tarefas frontend antigas (1.3, 2.3, 3.3, 4.3, 5.3, 6.2) foram anotadas acima e referem-se a estes fluxos. **A execução real do frontend deve seguir esta secção.**

### Fluxo F1 — Fundação Visual e Layout

> Pré-requisito de todos os fluxos. Sem isto, o produto parece um conjunto de formulários.

- [ ] **F1.1** Componente `CulturalThumbnail.vue` — miniatura quadrada/circular de retrato de autor ou capa de obra, moldura âmbar/dourado, fallback de iniciais. Usado em: Calendar, Dashboard, Study Mode, Biblioteca.
- [ ] **F1.2** Componente `Badge.vue` — status pill (`not_started` / `in_progress` / `completed`) + variant para dificuldade (estrelas).
- [ ] **F1.3** Componente `Button.vue` unificado (variants: primary, secondary, ghost, danger). Substitui ou wrappa `PrimaryButton`/`SecondaryButton`/`DangerButton`.
- [ ] **F1.4** Componente `Card.vue` base — sombra suave + radius 12px conforme `design-system.MD`.
- [ ] **F1.5** Componente `WeekBar.vue` — barra D-S-T-Q-Q-S-S com dias activos em âmbar. Uso: Dashboard, Progresso.
- [ ] **F1.6** Atualizar `AuthenticatedLayout.vue` — sidebar com Dashboard, Conhecimento, Calendário, Notas, Biblioteca, Trilhas, Progresso + avatar/streak no rodapé.
- [ ] **F1.7** Popular seeders com `cover_url` reais dos 6 livros clássicos (Wikipedia / Project Gutenberg) e validar render no `CulturalThumbnail`.

### Fluxo F2 — Briefing Diário (Dashboard) [refactor completo]

> "O que estudar hoje?" — substitui o Dashboard actual de métricas.

- [ ] **F2.1** Refactor `Dashboard.vue` — header com saudação + streak (🔥 N dias) seguindo mockup ASCII da spec.
- [ ] **F2.2** Componente `StudyQueue.vue` — secção "Estudar Hoje" no topo. Por enquanto (sem trilhas) alimenta com: primeiro `in_progress`, depois `not_started` por priority do domain. Cada item: nome, breadcrumb, badge, botão `Iniciar`/`Continuar`.
- [ ] **F2.3** Endpoint `GET /dashboard/study-queue` (até 5 concepts recomendados).
- [ ] **F2.4** Reorganizar Dashboard: StudyQueue → barra geral → 4 barras por domain → últimas sessões com `CulturalThumbnail`.
- [ ] **F2.5** Remover do Dashboard: cards de estatística verbosos, gradientes, quick actions.

### Fluxo F3 — Mapa do Conhecimento [refactor completo]

> "Onde estou no meu universo?" — substitui Domains/Index lista + Show árvore.

- [ ] **F3.1** Componente `DomainCard.vue` — ícone, progresso, nº de conceitos, "há N dias".
- [ ] **F3.2** Refactor `Knowledge/Domains/Index.vue` — grid de `DomainCard` (3 colunas desktop), `[+ Novo Domínio]` discreto.
- [ ] **F3.3** Componente `ConceptRow.vue` — status icon, nome, dificuldade, botão contextual (`Iniciar`/`Continuar`/`Rever`), skip discreto.
- [ ] **F3.4** Componente `KnowledgeTree.vue` — Subdomain colapsável → Topic com barra → `ConceptRow`. Inline-add `+ Adicionar` em cada nível.
- [ ] **F3.5** Refactor `Knowledge/Domains/Show.vue` — header com progresso + `StudyQueue` + `KnowledgeTree`. "Editar Domínio" discreto.
- [ ] **F3.6** Harmonizar `Domains/Create.vue` / `Edit.vue` com estilo unificado de F1.

### Fluxo F4 — Modo de Estudo [novo — Fase 6 promovida — coração do produto]

> O fluxo mais importante segundo a spec. Próximo bloco de trabalho após F1–F3.

- [ ] **F4.1** Backend: `GET /domains/{domain}/study-queue` (era 6.1.1).
- [ ] **F4.2** Backend: `GET /concepts/{concept}/study` (concept + breadcrumb + books + notas anteriores + status) (era 6.1.2).
- [ ] **F4.3** Backend: `StudySessionService` + `POST /concepts/{concept}/study-session` transacional (era 6.1.3).
- [ ] **F4.4** Componente `StudyTimer.vue` — cronómetro start/pause/reset + valor manual editável.
- [ ] **F4.5** Componente `BookCard.vue` — cartão seleccionável com `CulturalThumbnail`, título, autor, indicador "● Usar este".
- [ ] **F4.6** Página `Study/Show.vue` — layout sem sidebar: breadcrumb + timer + descrição + grid de `BookCard` + editor de nota + notas anteriores + acções (status + duração + botões).
- [ ] **F4.7** Fluxo "Registrar e Próximo" — salva, busca próximo da queue, navega via Inertia.
- [ ] **F4.8** Fluxo "Registrar e Fechar" — salva, redireciona para Domain Show com flash.
- [ ] **F4.9** Componente `ConceptStudyCard.vue` — variante do `ConceptRow` para a `StudyQueue`.

### Fluxo F5 — Histórico (Calendário) [refactor completo]

> "O meu historial" — substitui `StudySessions/Index.vue` v1.

- [ ] **F5.1** Componente `CalendarDay.vue` — célula com `CulturalThumbnail` da sessão principal, tooltip no hover.
- [ ] **F5.2** Componente `CalendarGrid.vue` — grid de 1 mês configurável (Lu–Do).
- [ ] **F5.3** Refactor `Calendar/Index.vue` (renomear de `StudySessions/Index.vue`) — **3 meses simultâneos** lado a lado. Filtro por domain. Streak bar + best streak.
- [ ] **F5.4** Painel de detalhe inline ao clicar num dia — sessões com retrato/capa + concept + duração + nota truncada + editar/remover.
- [ ] **F5.5** Botão `[+ Registrar sessão manual]` como acção secundária (registo principal vai para Modo de Estudo).
- [ ] **F5.6** Responsivo: tablet 2 meses, mobile lista vertical.

### Fluxo F6 — Diário de Conhecimento (Notas)

> "O meu diário" — não é CRUD; é revisitar o que foi capturado no Modo de Estudo.

- [ ] **F6.1** Backend Note (Model, Migration, Controller já em curso) — confirmar policies + filtros em `index` (domain, concept, full-text search).
- [ ] **F6.2** Componente `NoteCard.vue` — título/início, badge do vínculo, "há X tempo".
- [ ] **F6.3** Página `Notes/Index.vue` — agrupada por data, filtro por domain, search.
- [ ] **F6.4** Página `Notes/Show.vue` — markdown renderizado + breadcrumb + link "Retomar estudo".
- [ ] **F6.5** Páginas `Notes/Create.vue` / `Edit.vue` — editor minimalista para reflexões livres + select de vínculo opcional + tags.
- [ ] **F6.6** Integração com Modo de Estudo — nota criada lá aparece automaticamente no Notes/Index com vínculo correto.

### Fluxo F7 — Biblioteca [refactor completo]

> "As minhas referências" — grid visual cultural, não tabela.

- [ ] **F7.1** Refactor `Books/Index.vue` — grid de cartões com `CulturalThumbnail` grande, "N conceitos · usado Nx".
- [ ] **F7.2** Refactor `Books/Show.vue` — retrato grande + metadados + "Conceitos vinculados" + "Notas criadas com esta obra".
- [ ] **F7.3** Refactor `Books/Create.vue` / `Edit.vue` — formulário minimalista; vinculação a concepts feita no Show.
- [ ] **F7.4** Endpoint backend para associar/desassociar `concept_book` (era 4.2.3).
- [ ] **F7.5** Confirmar integração do `BookCard` no Modo de Estudo (F4.5).

### Fluxo F8 — Trilhas de Estudo (Learning Paths)

> "O meu plano" — Fase 5 reposicionada como fluxo.

- [ ] **F8.1** Backend LearningPath + LearningPathItem (5.1.1, 5.1.2, 5.2.1, 5.2.2, 5.2.3).
- [ ] **F8.2** Página `Planning/Index.vue` — lista com `★ ACTIVA`, progresso, próximo concept, botão Continuar.
- [ ] **F8.3** Componente `LearningPathItem.vue` — drag handle, ordem, concept, badge, acção.
- [ ] **F8.4** Página `Planning/Show.vue` — lista reordenável (drag & drop) + "★ Tornar trilha activa".
- [ ] **F8.5** Integrar `StudyQueue` (F2.2) com trilha activa — quando há, alimenta a queue; senão fallback por priority.
- [ ] **F8.6** Atualizar endpoint `GET /dashboard/study-queue` para considerar trilha activa.

### Fluxo F9 — Progresso (página dedicada)

> "O meu avanço" — análise e reflexão, não acção.

- [ ] **F9.1** Refactor `Progress/Index.vue` — `ProgressCircle` grande no topo, cards por domain expansíveis com breakdown subdomain → topic → concept pills.
- [ ] **F9.2** Integrar `WeekBar` (F1.5) na secção "Esta Semana".
- [ ] **F9.3** Link "Ver detalhe" em cada domain card → `/domains/{id}`.

### Fluxo F10 — Polish & Identidade Cultural

> Coerência visual final e densidade da estética âmbar/branco.

- [ ] **F10.1** Auditoria contra `design-system.MD` (cores, raios, sombras, tipografia) em todas as telas.
- [ ] **F10.2** Adicionar tom âmbar/dourado em elementos culturais: molduras de `CulturalThumbnail`, hover dos `BookCard`, badges de obras no Calendar.
- [ ] **F10.3** Loading skeleton states em Calendar, Notes, Books, Domains.
- [ ] **F10.4** Empty states com call-to-action contextual ("a sua primeira nota aparecerá quando registar um estudo").
- [ ] **F10.5** Toasts/flash messages para feedback CRUD.
- [ ] **F10.6** Responsividade: tablet (Calendar 2 meses, sidebar colapsável), mobile (sidebar overlay, Calendar lista vertical).

### Ordem de execução

1. F1 — Fundação Visual
2. F2 — Briefing Diário
3. F3 — Mapa do Conhecimento
4. **F4 — Modo de Estudo** *(coração do produto)*
5. F5 — Calendário 3 meses
6. F6 — Notas
7. F7 — Biblioteca visual
8. F8 — Trilhas
9. F9 — Progresso
10. F10 — Polish

---

## Notas e Decisões Técnicas

> Registrar aqui decisões importantes tomadas durante o desenvolvimento.

| Data | Decisão | Motivo |
|------|---------|--------|
| — | Usar `tenant_id` ao invés de `workspace_id` | Alinhado com Spatie Multitenancy já configurado no projeto base |
| — | `is_skipped` no model (soft exclusão lógica) | Preserva histórico de estudos vinculado ao item |
| — | `mastery_score` decimal 0–1 | Permite granularidade futura (ex: 0.5 = in_progress parcial) |
| — | Cover de livro como URL externa | Sem upload de arquivos no MVP, evita complexidade de storage |
| 2026-05-14 | Reorganizar frontend por **Fluxos de UX** (F1–F10) em vez de CRUD por entidade | Alinhar com `FRONTEND_UX.md`: cada tela responde "o que o utilizador quer fazer agora?". Tarefas antigas 1.3/2.3/3.3/4.3/5.3/6.2 anotadas como v1, refactor referenciado por fluxo. |
| 2026-05-14 | Promover Modo de Estudo (era Fase 6) para próximo bloco de trabalho após F1–F3 | É o fluxo central do produto segundo a spec; Notas/Biblioteca/Trilhas em modo CRUD vinham antes mas dependem semanticamente do Modo de Estudo. |
| 2026-05-14 | Calendário passa a ter **3 meses simultâneos** com `CulturalThumbnail` por dia (F5) | Spec explícita; v1 com 1 mês não transmite a "janela para o passado" descrita em `FRONTEND_UX.md`. |
| 2026-05-14 | Biblioteca como grid visual cultural (F7), não tabela CRUD | Entidades são facilitadores do fluxo; o catálogo deve mostrar retratos/capas com identidade âmbar, não linhas. |
