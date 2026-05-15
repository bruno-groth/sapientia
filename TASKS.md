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
- [x] **3.3.3** Componente `StatsCard.vue`
- [x] **3.3.4** Componente `WeekBar.vue` (streaks semanais)
- [x] **3.3.5** Página `Dashboard.vue` — composição **"O Meu Dia de Estudo"**
- [x] **3.3.6** Página `Progress/Index.vue` — progresso detalhado

---

## Fase 4 — Notas e Biblioteca

> Objetivo: capturar notas e reflexões vinculadas ao conhecimento e gerenciar biblioteca de referências.

### 4.1 — Data Model

- [x] **4.1.1** Migration + Model `Note` (tenant-scoped)
- [ ] **4.1.2** Feature tests: isolamento de tenant em `Note`

### 4.2 — Backend

- [x] **4.2.1** `NoteController` (resource) + Policy
- [x] **4.2.2** Lógica de criação automática de nota ao salvar sessão de estudo
- [x] **4.2.3** `BookController` atualizado para mostrar vínculos e notas
- [ ] **4.2.4** Feature tests para `NoteController`

### 4.3 — Frontend

- [x] **4.3.1** Página `Notes/Index.vue` — **Diário de Conhecimento**
- [x] **4.3.2** Página `Notes/Show.vue` — visualização de nota com breadcrumbs
- [x] **4.3.3** Página `Notes/Create.vue` — editor de nota livre
- [x] **4.3.4** Página `Books/Index.vue` — **Biblioteca Visual**
- [x] **4.3.5** Página `Books/Show.vue` — detalhe do livro com vínculos

---

## Fase 5 — Planejamento e Learning Paths

> Objetivo: criar trilhas personalizadas de estudo e selecionar prioridades de estudo.

- [ ] **5.1** Migration + Model `LearningPath`
- [ ] **5.2** Learning Path Controller
- [ ] **5.3** Drag & Drop para reordenar trilhas
- [ ] **5.4** Widget "Próximo Estudo" baseado na trilha ativa

---

## Fase 6 — Modo de Estudo (Study Mode)

> Objetivo: permitir iniciar e registrar um estudo diretamente do mapa de conhecimento, com tela focada por Concept.

### 6.1 — Backend

- [x] **6.1.1** `ProgressService::studyQueue()` integrado
- [x] **6.1.2** `StudyController@show` com previous notes e references
- [x] **6.1.3** `StudyController@storeSession` com atualização de progresso
- [ ] **6.1.4** Feature tests para Study Mode

### 6.2 — Frontend

- [x] **6.2.1** Seção **"Estudar Hoje"** (`StudyQueue`) em contexto
- [x] **6.2.2** Página `Study/Show.vue` — **Modo de Estudo Focado**
- [x] **6.2.3** Componente `StudyTimer.vue` (Start/Stop/Reset)
- [x] **6.2.4** Fluxo de seleção de referência visual
- [x] **6.2.5** Fluxo **"Registrar e Próximo"**
- [x] **6.2.6** Fluxo **"Registrar e Finalizar"**

---

registro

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

## Notas e Decisões Técnicas

| Data | Decisão | Motivo |
|------|---------|--------|
| 2026-05-09 | Notas criadas via Study Mode são espelhadas na tabela `notes` | Permite que o Diário de Conhecimento seja independente das sessões de estudo. |
| 2026-05-09 | Calendário de 3 meses fixo no frontend | Melhor visualização do histórico imediato conforme spec. |
| 2026-05-09 | Study Queue usa ordem natural da árvore se não houver trilha | Garante funcionalidade imediata sem depender da Fase 5. |
