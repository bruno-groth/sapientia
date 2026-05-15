# Sapientia — Especificação de Experiência do Utilizador

> Este documento descreve a experiência do utilizador por módulo e por fluxo.
> Entidades como Livros, Conceitos e Notas são **facilitadores dos fluxos** — nunca o destino final.
> A pergunta central de cada tela é: **"o que o utilizador quer fazer agora?"**

---

## Princípios de Design

1. **Orientado ao fluxo de estudo** — o sistema guia o utilizador do "o que estudar" ao "já estudei e registei"
2. **Contexto sempre visível** — breadcrumbs, progresso e posição na hierarquia presentes em todo o lado
3. **Ação principal clara** — cada tela tem uma acção primária óbvia e uma só
4. **Entidades em contexto** — livros, notas e conceitos aparecem quando o utilizador precisa deles, não como listas independentes para gerir
5. **Identidade visual cultural** — retratos de autores e capas de obras como elementos visuais; âmbar/dourado para referências culturais; branco/off-white como fundo predominante
6. **Progressão visível** — o utilizador deve sempre sentir que está a avançar (streaks, barras de progresso, badges de status)
7. **Simplicidade** - Não devemos ter poluição na tela, a experiência deve ser fluida e clara.
---

## Módulos e Fluxos

---

### 1. Dashboard — "O Meu Dia de Estudo"

**O que o utilizador vê ao entrar na aplicação.**

A tela de entrada não é um painel de gestão — é um **briefing diário**. O utilizador vê imediatamente:

#### Layout

```
┌─────────────────────────────────────────────────────────────┐
│  Bom dia, Bruno  ·  🔥 12 dias de sequência                 │
│                                                             │
│  ┌──────────────────────────────────────────┐              │
│  │  ESTUDAR HOJE                            │              │
│  │  ─────────────────────────────────────   │              │
│  │  📌  Virtude Moral       Filosofia       │              │
│  │      Topic: Ética · in_progress ●       │              │
│  │      [ Continuar →  ]                   │              │
│  │                                          │              │
│  │  ○   A Queda de Roma     História        │              │
│  │      Topic: Roma · not_started ○        │              │
│  │      [ Iniciar →  ]                     │              │
│  └──────────────────────────────────────────┘              │
│                                                             │
│  Progresso Geral:  ████████░░  64%                         │
│                                                             │
│  Filosofia ████████░░ 78%   3h de estudo esta semana        │
│  História  ████░░░░░░ 42%   23 conceitos concluídos        │
│                                                             │
│  ─────────── Últimas Sessões ────────────────              │
│  [retrato Platão] Ética a Nicômaco · ontem · 45min         │
│  [capa livro]     A Queda de Roma  · 3 dias · 30min         │
└─────────────────────────────────────────────────────────────┘
```

#### Fluxo

1. Utilizador entra → vê imediatamente o que estudar a seguir (conceito `in_progress` primeiro, depois `not_started` da trilha activa)
2. Clica **"Continuar"** ou **"Iniciar"** → entra directamente no Modo de Estudo
3. Opcionalmente, explora o progresso por domínio
4. Nas últimas sessões, cada entrada tem o retrato do autor ou capa do livro usado — identidade visual cultural

#### O que NÃO está aqui

- Sem tabelas de dados, sem listas paginadas
- Sem botões "Novo Livro", "Nova Nota" como acções principais
- A gestão de entidades é sempre acessível pelo sidebar, mas não é o destino principal da tela

---

### 2. Mapa do Conhecimento — "O Meu Universo"

**Acedido via sidebar: Conhecimento.**

Esta tela mostra todos os Domains do utilizador como **cartões de área**, não como linhas de uma tabela.

#### Tela: Lista de Domínios (`/domains`)

```
┌─────────────────────────────────────────────────────────────┐
│  Conhecimento                          [ + Novo Domínio ]   │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │  🧠 Filosofia │  │  📜 História  │  │  💰 Economia  │      │
│  │  ████████░░  │  │  ████░░░░░░  │  │  ██░░░░░░░░  │      │
│  │  78% · 12c   │  │  42% · 8c    │  │  20% · 5c    │      │
│  │  🔥 estudado  │  │              │  │              │      │
│  │  há 1 dia    │  │  há 3 dias   │  │  há 7 dias   │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│                                                             │
│  (cada cartão clicável → abre o domínio)                   │
└─────────────────────────────────────────────────────────────┘
```

Cada cartão mostra: ícone, nome, barra de progresso, nº de conceitos, quando foi estudado pela última vez.

#### Tela: Detalhe do Domínio (`/domains/{id}`)

Esta é a tela central do sistema — o **mapa vivo** de um domínio.

```
┌─────────────────────────────────────────────────────────────┐
│  🧠 Filosofia                          [ Editar Domínio ]   │
│  ████████░░ 78%  ·  24/31 conceitos                        │
│                                                             │
│  ┌──────── ESTUDAR HOJE ───────────────────────────────┐   │
│  │  📌  Virtude Moral (in_progress)   Ética · ★★★     │   │
│  │      [ Continuar a estudar → ]                     │   │
│  │  ○   Justiça em Platão (not_started)  Rep. · ★★    │   │
│  │      [ Iniciar →  ]                                │   │
│  │  ○   O Bem Supremo (not_started)   Ética · ★★★★   │   │
│  │      [ Iniciar →  ]                                │   │
│  │                              [ Ver todos (8) ↓ ]  │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ─── Mapa ──────────────────────────────────────────────── │
│                                                             │
│  ▼ Filosofia Antiga                    ████████░░ 80%       │
│    ▼ Ética                            ████████░░ 85%       │
│      ✅  Virtude Moral        ★★★   [ Rever ]              │
│      🔵  Justiça em Platão   ★★    [ Iniciar ]            │
│      ○   O Bem Supremo       ★★★★  [ Iniciar ]            │
│    ▼ Metafísica                       ████░░░░░░ 45%       │
│      ✅  Teoria das Formas   ★★★★  [ Rever ]              │
│      ○   O Demiurgo          ★★★   [ Iniciar ]            │
│                                                             │
│  ▶ Filosofia Medieval                  ████░░░░░░ 40%       │
│  ▶ Filosofia Moderna                   ██░░░░░░░░ 20%       │
└─────────────────────────────────────────────────────────────┘
```

#### Elementos do Mapa

- **Secção "Estudar Hoje"** sempre no topo — conceitos recomendados com botão de acção directa
- **Árvore navegável** — Subdomain colapsável, cada Topic com barra de progresso
- **Cada Concept** mostra: nome, dificuldade (estrelas), status (ícone), botão de acção contextual:
  - `not_started` → "Iniciar"
  - `in_progress` → "Continuar"
  - `completed` → "Rever"
- **Skip** — botão discreto para marcar topic/concept como ignorado (não aparece no progresso)
- **Adicionar** — inline no final de cada nível: `+ Adicionar Subdomain`, `+ Adicionar Concept`, etc.

---

### 3. Modo de Estudo — "O Momento do Estudo"

**O fluxo mais importante do sistema.** Acedido ao clicar "Iniciar" ou "Continuar" em qualquer concept.

Esta tela é **limpa e focada** — sem sidebar, sem distrações.

```
┌─────────────────────────────────────────────────────────────┐
│  ← Filosofia › Ant. › Ética › Virtude Moral         [X]    │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │                   ⏱  00:23:15                       │   │
│  │              [ ■ Pausar ]  [ ↺ Reiniciar ]          │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  Virtude Moral                                             │
│  ─────────────────────────────────────────────────────     │
│  Para Aristóteles, a virtude moral é um estado de carácter │
│  adquirido pelo hábito. Não nasce conosco, mas...         │
│                                                             │
│  ─── 📖 Referência ────────────────────────────────────── │
│  ┌────────────────┐   ┌────────────────┐                  │
│  │ [retrato Arist]│   │ [capa Nicômaco]│                  │
│  │ Ética a Nic.   │   │ A República    │                  │
│  │ Aristóteles    │   │ Platão         │                  │
│  │  ● Usar este  │   │  ○ Usar este  │                  │
│  └────────────────┘   └────────────────┘                  │
│                                                             │
│  ─── 📝 A Minha Nota ──────────────────────────────────── │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  O hábito como mecanismo de virtude — diferença     │   │
│  │  para a virtude intelectual (que depende de ensino) │   │
│  │  ...                                                │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ─── Notas anteriores ──────────────────────────────────   │
│  ▶  "A virtude é o meio-termo..." — 3 dias atrás           │
│                                                             │
│  ─── Finalizar ─────────────────────────────────────────   │
│  Marcar como:  [ Em progresso ]  [ ✅ Concluído ]          │
│  Duração: [  23  ] min  (ou usar timer: 23min)             │
│                                                             │
│  [ Registrar e Ver Próximo → ]   [ Registrar e Fechar ]      │
└─────────────────────────────────────────────────────────────┘
```

#### Fluxo completo

1. Utilizador clica "Iniciar" num conceito
2. Timer começa automaticamente (pode ser pausado; pode ser editado manualmente)
3. Vê a descrição do conceito e as obras vinculadas como cartões visuais com capa/retrato
4. Selecciona a referência que está a usar (opcional) — clica no cartão da obra
5. Escreve a nota da sessão (área markdown livre)
6. Expande "Notas anteriores" se quiser rever o que já registou sobre este conceito
7. Ao terminar: selecciona status final e confirma duração
8. Clica:
   - **"Registrar e Ver Próximo"** → guarda e navega para o próximo conceito da fila
   - **"Registrar e Fechar"** → guarda e volta ao mapa do domínio

#### O que acontece ao guardar

- Cria `StudySession` (concept, book, duration, date, notes)
- Actualiza `UserConceptProgress` (status + mastery_score)
- Se houver nota → cria `Note` vinculada ao concept
- O streak é automaticamente actualizado

---

### 4. Calendário — "O Meu Historial"

**Acedido via sidebar: Calendário.**

O calendário não é um formulário de registo — é uma **janela para o passado**. O registo de sessões acontece no Modo de Estudo.

```
┌─────────────────────────────────────────────────────────────┐
│  Histórico de Estudos                                        │
│  Filtrar por domain: [ Todos ▾ ]                            │
│                                                             │
│     Março 2026          Abril 2026           Maio 2026      │
│  Lu Ma Me Qu Se Sá Do │ Lu Ma Me...  │ Lu Ma Me...         │
│        ...    🎭  📚   │  🎭  ...     │  📖  ...            │
│  📜        🎭         │         📚   │      📖  🎭          │
│                        │              │                      │
│  (miniatura do autor ou capa do livro usado nesse dia)      │
│                                                             │
│  ─── Detalhe: 8 de Maio ─────────────────────────────────  │
│  ┌───────────────────────────────────────────────────┐     │
│  │  [retrato Aristóteles]  Virtude Moral             │     │
│  │  Ética a Nicômaco · 🧠 Filosofia · 45 min         │     │
│  │  "O hábito como mecanismo de virtude..."          │     │
│  │  [ Editar ]  [ Remover ]                          │     │
│  └───────────────────────────────────────────────────┘     │
│                                                             │
│  Streak: 🔥 12 dias  ·  Melhor: 🏆 23 dias                 │
│  [ + Registrar sessão manual ]  ← acção secundária          │
└─────────────────────────────────────────────────────────────┘
```

#### Elementos

- **3 meses simultâneos** — mês anterior, actual e seguinte
- **Miniaturas visuais** — cada dia com sessão mostra o retrato do autor ou capa do livro da sessão principal (cor âmbar/dourada para referências culturais)
- **Clique num dia** → expande painel de detalhe na parte inferior com todas as sessões desse dia
- **Filtro por Domain** — esconde dias que não pertencem ao domínio seleccionado
- **"Registrar sessão manual"** — botão secundário para casos em que o utilizador estudou fora do Modo de Estudo
- **Streak bar semanal** — barra visual com os 7 dias da semana actual marcados/desmarcados

---

### 5. Notas — "O Meu Diário de Conhecimento"

**Acedido via sidebar: Notas.**

As notas são criadas principalmente **durante o Modo de Estudo**. Esta secção é onde se revisita e organiza esse conhecimento capturado.

#### Tela: Lista de Notas (`/notes`)

```
┌─────────────────────────────────────────────────────────────┐
│  Notas                                [ + Nova Nota ]       │
│                                                             │
│  Filtrar: [ Todos os Domains ▾ ]  [ Buscar... 🔍 ]         │
│                                                             │
│  ── 8 de Maio ──────────────────────────────────────────── │
│  📌  O hábito como mecanismo de virtude                     │
│      Virtude Moral · Filosofia Antiga · há 2 horas          │
│                                                             │
│  ── 5 de Maio ──────────────────────────────────────────── │
│  📌  A queda do Império — causas internas vs externas       │
│      A Queda de Roma · História · há 3 dias                 │
│                                                             │
│  📌  Reflexão: paralelo entre Roma e ciclos modernos        │
│      Domain: História (reflexão livre) · há 3 dias         │
└─────────────────────────────────────────────────────────────┘
```

- Lista agrupada por data, sem paginação agressiva
- Cada entrada mostra: título/início do conteúdo, vínculo (concept ou domain), quando foi escrita
- Filtro por domain e busca full-text no topo
- "Nova Nota" para reflexões livres (não vinculadas a um estudo)

#### Tela: Nota Individual (`/notes/{id}`)

- Visualização do conteúdo em markdown renderizado
- Breadcrumb para o concept/domain associado
- Botão de edição discreta no canto
- Na barra lateral da nota: concept associado com status actual, link para retomar estudo

---

### 6. Biblioteca — "As Minhas Referências"

**Acedido via sidebar: Biblioteca.**

A Biblioteca não é um catálogo — é a lista das obras que o utilizador usa nos seus estudos, apresentadas de forma visual.

#### Tela: Lista de Livros (`/books`)

```
┌─────────────────────────────────────────────────────────────┐
│  Biblioteca                           [ + Adicionar Obra ]  │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │[retrato Plat]│  │[ret. Arist.] │  │[ret. Nietz.] │      │
│  │  A República │  │  Ética a Nic │  │  Zaratustra  │      │
│  │  Platão      │  │  Aristóteles │  │  Nietzsche   │      │
│  │  3 conceitos │  │  5 conceitos │  │  2 conceitos │      │
│  │  usado 4x    │  │  usado 12x   │  │  usado 1x    │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│  (grid de cartões com capa/retrato, autor, uso)            │
└─────────────────────────────────────────────────────────────┘
```

#### Tela: Detalhe de um Livro (`/books/{id}`)

```
┌─────────────────────────────────────────────────────────────┐
│ ← Biblioteca                                                │
│                                                             │
│  ┌─────────────────┐   Ética a Nicômaco                    │
│  │                 │   Aristóteles · ~350 a.C.             │
│  │ [retrato grande]│                                       │
│  │  Aristóteles    │   Usada em 12 sessões de estudo       │
│  │                 │   Última vez: 8 de Maio               │
│  └─────────────────┘                                       │
│                                                             │
│  ─── Conceitos vinculados ───────────────────────────────  │
│  🟢  Virtude Moral          Filosofia · concluído           │
│  🔵  Amizade (Philia)       Filosofia · em progresso        │
│  ○   Bem Supremo (Eudaimonia) Filosofia · não iniciado      │
│  [ + Vincular outro conceito ]                             │
│                                                             │
│  ─── Notas criadas com esta obra ───────────────────────   │
│  "O hábito como mecanismo..."  · Virtude Moral · 8 Mai     │
└─────────────────────────────────────────────────────────────┘
```

#### Como livros aparecem em contexto

- No **Modo de Estudo** como cartões seleccionáveis (capa/retrato visual)
- No **Calendário** como miniatura do dia
- Na página do **Concept** como referências disponíveis
- Só precisam de ser adicionados à Biblioteca uma vez; depois aparecem automaticamente quando vinculados a um concept

#### Adicionar um Livro

Formulário simples e rápido (título, autor, ano, URL da capa). O utilizador vincula a concepts quando quer — não é obrigatório na criação.

---

### 7. Trilhas de Estudo — "O Meu Plano"

**Acedido via sidebar: Trilhas.**

Uma trilha é uma sequência intencional de conceitos a estudar. Pensa como uma lista de leitura, mas para o mapa do conhecimento.

#### Tela: Lista de Trilhas (`/planning`)

```
┌─────────────────────────────────────────────────────────────┐
│  Trilhas de Estudo                   [ + Nova Trilha ]      │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  ★ ACTIVA  Filosofia Antiga do Zero                  │  │
│  │  Pré-Socráticos → Sócrates → Platão → Aristóteles   │  │
│  │  8/22 conceitos · próximo: Virtude Moral             │  │
│  │  [ Continuar → ]                                     │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                             │
│  ┌──────────────────────────────────────────────────────┐  │
│  │  Introdução à Economia                               │  │
│  │  0/12 conceitos · não iniciada                       │  │
│  │  [ Ver trilha ]                                      │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

#### Tela: Detalhe de uma Trilha (`/planning/{id}`)

```
┌─────────────────────────────────────────────────────────────┐
│ ← Trilhas                                [ Editar nome ]   │
│                                                             │
│  Filosofia Antiga do Zero                                   │
│  ████████░░░░░░░░  36% concluído  ·  8/22 conceitos        │
│                                                             │
│  [ ★ Tornar trilha activa ]                                 │
│                                                             │
│  ─── Sequência ────────────────── (arrastar para reordenar) │
│                                                             │
│  1.  ✅  Tales de Mileto          Pré-Socrát. · concluído   │
│  2.  ✅  Heráclito e o Logos       Pré-Socrát. · concluído  │
│  3.  🔵  Sócrates e o método        Sócrates  · progresso   │
│         [ Continuar → ]                                    │
│  4.  ○   Platão e as Formas         Platão    · pendente    │
│  5.  ○   Virtude Moral              Ética     · pendente    │
│  ...                                                        │
│                                                             │
│  [ + Adicionar conceito ]                                   │
└─────────────────────────────────────────────────────────────┘
```

- Lista reordenável via drag & drop
- O item actual (primeiro `in_progress` ou `not_started`) tem destaque com botão de acção
- A trilha activa alimenta a secção "Estudar Hoje" do Dashboard
- "Tornar activa" define qual trilha alimenta o widget principal

---

### 8. Progresso — "O Meu Avanço"

**Acedido via sidebar: Progresso.**

Página de análise e reflexão — não de acção. O utilizador vem aqui para entender onde está.

```
┌─────────────────────────────────────────────────────────────┐
│  Progresso                                                  │
│                                                             │
│       ████████░░                                           │
│         64%          Progresso Geral                        │
│    em todos os domains                                      │
│                                                             │
│  ─── Por Domínio ──────────────────────────────────────── │
│                                                             │
│  🧠 Filosofia  ████████░░ 78%   24/31   [ Ver detalhe ↓ ] │
│    ▼ Filosofia Antiga  ████████░░ 85%                      │
│       🟢 Virtude Moral · 🔵 Amizade · ○ Bem Supremo       │
│    ▶ Filosofia Medieval  ████░░░░░░ 40%                    │
│                                                             │
│  📜 História   ████░░░░░░ 42%   8/19   [ Ver detalhe ↓ ]  │
│                                                             │
│  ─── Esta Semana ──────────────────────────────────────── │
│  Dom  Seg  Ter  Qua  Qui  Sex  Sáb                         │
│   ○    ●    ●    ○    ●    ●    ○     (dias de estudo)     │
└─────────────────────────────────────────────────────────────┘
```

- Círculo SVG de progresso geral no topo
- Cards por domain expansíveis com breakdown subdomain → concept pills
- Barra semanal dos 7 últimos dias
- Link directo do domain card para a tela do mapa (`/domains/{id}`)

---

## Fluxos Transversais

### Fluxo: "Quero começar a estudar algo novo"

```
Dashboard → Conhecimento → [Domínio] → "Iniciar" num concept →
Modo de Estudo → Finalizar → Dashboard com progresso actualizado
```

### Fluxo: "Quero continuar de onde parei"

```
Dashboard → "Continuar" no primeiro item da secção "Estudar Hoje" →
Modo de Estudo → Finalizar
```

### Fluxo: "Quero ver o que estudei hoje"

```
Calendário → clicar no dia de hoje → painel de detalhe expande
```

### Fluxo: "Quero rever as minhas notas sobre Aristóteles"

```
Notas → Filtrar por "Filosofia" → Buscar "Aristóteles" → Abrir nota
```

### Fluxo: "Quero adicionar um livro que estou a ler"

```
Biblioteca → "+ Adicionar Obra" → preencher título/autor/capa →
guardar → vincular a concepts no detalhe do livro (opcional)
```

### Fluxo: "Quero planear uma sequência de estudo"

```
Trilhas → "+ Nova Trilha" → dar nome → adicionar concepts →
reordenar → "Tornar activa" → Dashboard mostra a fila actualizada
```

---

## Componentes UI a Criar

| Componente | Usado em | Descrição |
|---|---|---|
| `DomainCard.vue` | Domains/Index | Cartão com ícone, progresso, última sessão |
| `ConceptRow.vue` | Domains/Show | Linha de concept com status, dificuldade, acção |
| `StudyQueue.vue` | Dashboard, Domains/Show | Secção "Estudar Hoje" com queue de concepts |
| `StudyTimer.vue` | Study/Show | Cronómetro start/stop + campo manual |
| `BookCard.vue` | Study/Show, Books/Index | Cartão visual com retrato/capa, seleccionável |
| `CalendarGrid.vue` | StudySessions/Index | Grade de 3 meses com miniaturas |
| `CalendarDay.vue` | CalendarGrid | Célula de dia com miniatura e hover |
| `WeekBar.vue` | Dashboard, Progress/Index | Barra D-S-T-Q-Q-S-S com dias activos |
| `NoteCard.vue` | Notes/Index | Cartão de nota com vinculo e data |
| `LearningPathItem.vue` | Planning/Show | Item de trilha com drag handle e status |
| `ProgressCircle.vue` | ✅ já existe | Círculo SVG animado |
| `ProgressBar.vue` | ✅ já existe | Barra configurável |
| `StatsCard.vue` | ✅ já existe | Card de estatística |

---

## Revisão do TASKS.md

Com base nesta especificação, as seguintes tarefas anteriores precisam de ser **revistas**:

| Tarefa original | Revisão |
|---|---|
| 4.3.4 `Library/Index.vue` + 4.3.5 `Library/Create/Edit.vue` | Substituir por `Books/Index.vue` grid visual + `Books/Show.vue` com vínculos + formulário de adição simples |
| 4.3.1–4.3.3 CRUD de Notas | Notas criadas principalmente no Study Mode; `Notes/Index.vue` é lista contextual, não gestão |
| 5.3.2 drag & drop na trilha | Manter, mas contexto: o objectivo é a fila de estudo, não a ordenação como fim |
| 2.3.1–2.3.3 Calendar inline | Extrair para `CalendarGrid.vue` + `CalendarDay.vue` + 3 meses simultâneos conforme spec |
| 1.3.3 `Domains/Index.vue` lista | Converter para grid de `DomainCard.vue` |
| 1.3.4 `Domains/Show.vue` árvore | Adicionar secção "Estudar Hoje" (`StudyQueue`) acima da árvore |
