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

### 1.3 — Frontend

- [x] **1.3.1** Layout base `AuthenticatedLayout.vue` com sidebar (nav atualizada para Conhecimento)
- [ ] **1.3.2** Componentes UI base: `Button.vue`, `Input.vue`, `Card.vue`, `Badge.vue`, `Modal.vue`
- [x] **1.3.3** Página `Knowledge/Domains/Index.vue` — lista de domains com progresso
- [x] **1.3.4** Página `Knowledge/Domains/Show.vue` — detalhe de domain com subdomains em árvore
- [x] **1.3.5** Página `Knowledge/Domains/Create.vue` / `Edit.vue` — formulário de domain (cor, ícone, prioridade)
- [ ] **1.3.6** Componente `KnowledgeTree.vue` — árvore navegável Domain → Subdomain → Topic → Concept
- [x] **1.3.7** CRUD de Subdomain, Topic e Concept (forms inline dentro da árvore — Show.vue)
- [x] **1.3.8** Toggle `is_skipped` em Topics e Concepts diretamente na árvore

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
- [x] **2.2.4** `StreakService` — `currentStreak(User)` e `bestStreak(User)` injectado no controller
- [~] **2.2.5** Feature tests para calendar endpoint e streak calculation — cobertura nos `StudySessionTest`; testes unitários para `StreakService` pendentes

### 2.3 — Frontend

- [x] **2.3.1** Componente `CalendarGrid.vue` — grade mensal com slots por dia (implementado inline em `StudySessions/Index.vue`)
- [x] **2.3.2** Componente `CalendarDay.vue` — células com total de minutos (implementado inline)
- [x] **2.3.3** Componente `CalendarDayTooltip.vue` — painel de detalhe do dia ao hover com edit/delete (implementado inline)
- [~] **2.3.4** Página `Calendar/Index.vue` — calendário de 1 mês com navegação prev/next (3 meses simultâneos não implementado — decidiu-se simplificar)
  - Implementado como `StudySessions/Index.vue`
- [x] **2.3.5** Formulário de sessão — `StudySessions/Create.vue` + `StudySessions/Edit.vue` (formulário dedicado em vez de modal)
- [~] **2.3.6** Streak widget — exibido na página `StudySessions/Index.vue`; integração no sidebar (Fase 3 Dashboard)
- [ ] **2.3.7** Filtro por Domain no calendário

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
- [x] **3.2.3** `DashboardController` refatorado — injeta `ProgressService` + `StreakService`; retorna domainProgress, overallProgress, streaks, studyTimeHours, completedConcepts, recentSessions
- [x] **3.2.4** Feature tests: ProgressTest cobre domainProgress, overallProgress, skipped exclusion, subdomain breakdown

### 3.3 — Frontend

- [x] **3.3.1** Componente `ProgressCircle.vue` — SVG arc animado com % no centro
- [x] **3.3.2** Componente `ProgressBar.vue` — barra com label, %, cor e altura configuráveis
- [x] **3.3.3** Componente `StatsCard.vue` — card com ícone, valor, label e subtítulo
- [ ] **3.3.4** Componente `NextStudyWidget.vue` — depende de Learning Paths (Fase 5)
- [x] **3.3.5** Página `Dashboard.vue` — composição completa (circle + domain bars + stats + sessões recentes + quick actions)
- [x] **3.3.6** Página `Progress/Index.vue` — progresso detalhado por Domain expandível (subdomain → topic → concept pills com status/mastery)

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

### 4.3 — Frontend

- [ ] **4.3.1** Página `Notes/Index.vue` — lista de notas com filtros por domain/concept
- [ ] **4.3.2** Página `Notes/Show.vue` — visualização de nota com markdown renderizado
- [ ] **4.3.3** Página `Notes/Create.vue` / `Edit.vue` — editor de nota (markdown, vinculação a concept/domain, tags)
- [ ] **4.3.4** Página `Library/Index.vue` — lista de livros com autor, capa e concepts vinculados
- [ ] **4.3.5** Página `Library/Create.vue` / `Edit.vue` — formulário de livro (capa, autor, vinculação a concepts)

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

### 5.3 — Frontend

- [ ] **5.3.1** Página `Planning/Index.vue` — lista de learning paths do usuário
- [ ] **5.3.2** Página `Planning/Show.vue` — detalhe da trilha com lista reordenável (drag & drop)
- [ ] **5.3.3** Integrar "Próximo Estudo" do widget do Dashboard com a learning path ativa

---

## Fase 6 — Modo de Estudo (Study Mode)

> Objetivo: permitir iniciar e registrar um estudo diretamente do mapa de conhecimento, com tela focada por Concept.

### 6.1 — Backend

- [ ] **6.1.1** Endpoint `GET /domains/{domain}/study-queue` — retorna lista de Concepts recomendados para estudo (in_progress primeiro, depois not_started, por ordem, excluindo skipped), agrupados por Subdomain → Topic
- [ ] **6.1.2** Endpoint `GET /concepts/{concept}/study` — retorna dados completos do concept para o Study Mode: description, breadcrumb, books vinculados, notes anteriores, status atual de progresso
- [ ] **6.1.3** Endpoint `POST /concepts/{concept}/study-session` — cria StudySession + atualiza UserConceptProgress + cria Note (se houver) em uma única operação transacional (`StudySessionService`)
- [ ] **6.1.4** Feature tests: study queue respeitando order/skipped, transação de registro completo

### 6.2 — Frontend

- [ ] **6.2.1** Seção **"Estudar Hoje"** na página `Knowledge/Domains/Show.vue` — lista de até 5 concepts recomendados com badge de status, dificuldade e botão "Iniciar"
- [ ] **6.2.2** Página `Study/Show.vue` — tela de Study Mode focada (breadcrumb, descrição, books, notas anteriores, área de anotação, timer, ações)
- [ ] **6.2.3** Componente `StudyTimer.vue` — cronômetro simples start/stop com exibição de tempo decorrido e campo manual como fallback
- [ ] **6.2.4** Componente `ConceptStudyCard.vue` — card de concept na fila "Estudar Hoje" (nome, topic, status badge, dificuldade, botão Iniciar)
- [ ] **6.2.5** Fluxo **"Registrar e Próximo"** — ao salvar, buscar próximo concept da fila e navegar direto para o Study Mode dele
- [ ] **6.2.6** Fluxo **"Registrar e Finalizar"** — ao salvar, redirecionar para o Domain Show com confirmação de registro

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

## Notas e Decisões Técnicas

> Registrar aqui decisões importantes tomadas durante o desenvolvimento.

| Data | Decisão | Motivo |
|------|---------|--------|
| — | Usar `tenant_id` ao invés de `workspace_id` | Alinhado com Spatie Multitenancy já configurado no projeto base |
| — | `is_skipped` no model (soft exclusão lógica) | Preserva histórico de estudos vinculado ao item |
| — | `mastery_score` decimal 0–1 | Permite granularidade futura (ex: 0.5 = in_progress parcial) |
| — | Cover de livro como URL externa | Sem upload de arquivos no MVP, evita complexidade de storage |
