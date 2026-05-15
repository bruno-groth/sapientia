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
5. **Identidade visual cultural** — retratos de autores e capas de obras como elementos visuais; dourado `#C8941A` (primary) para referências culturais e elementos activos; fundo creme `#FAF8F3` como base; Playfair Display (serif) para títulos; sidebar branca com borda subtil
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

**Acedido via sidebar: Configuração → nome do domínio (ou "Todos os Domínios").**

> **Decisão de design (2026-05-15):** "Conhecimento" foi removido do sidebar como item independente. Os domínios passaram para um menu **Configuração** colapsável — porque gerir a hierarquia é uma acção de setup, não de estudo. O fluxo de estudo parte sempre do Dashboard ou das Trilhas.

#### Tela: Lista de Domínios (`/domains`)

```
┌─────────────────────────────────────────────────────────────┐
│  Conhecimento                          [ + Novo Domínio ]   │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │  🧠 Filosofia │  │  📜 História  │  │  💰 Economia  │      │
│  │  ████████░░  │  │  ████░░░░░░  │  │  ██░░░░░░░░  │      │
│  │  78% · 12c   │  │  42% · 8c    │  │  20% · 5c    │      │
│  │  há 1 dia    │  │  há 3 dias   │  │  há 7 dias   │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│                                                             │
│  (cada cartão clicável → vai para /learning-paths)          │
└─────────────────────────────────────────────────────────────┘
```

Cada cartão mostra: ícone, nome, barra de progresso, nº de conceitos, quando foi estudado pela última vez. O fundo é branco com um radial color wash subtil e uma linha de cor vertical à esquerda — estética clássica e refinada.

**Clique no cartão:** leva para `/learning-paths` (Trilhas de Estudo), não para a config do domínio. O estudo parte das Trilhas, não do mapa de config.

#### Tela: Configuração do Domínio (`/domains/{id}`)

Esta tela é exclusivamente de **configuração da hierarquia**. Não tem secção "Estudar Hoje" — essa pertence ao Dashboard e às Trilhas.

```
┌─────────────────────────────────────────────────────────────┐
│  🧠 Filosofia               [ Editar ]  [ Remover ]         │
│                                                             │
│  ─── Mapa do Domínio ──────────────────────────────────── │
│                                                             │
│  ▼ Filosofia Antiga                    ████████░░ 80%       │
│    ▼ Ética                            ████████░░ 85%       │
│      ✅  Virtude Moral        ★★★   [ Iniciar ]            │
│      🔵  Justiça em Platão   ★★    [ Iniciar ]            │
│      ○   O Bem Supremo       ★★★★  [ Iniciar ]            │
│      [ + Novo Conceito ]                                   │
│    ▶ Metafísica               [ + Novo Conceito ]           │
│    [ + Novo Tópico ]                                       │
│  ▶ Filosofia Medieval                                       │
│  [ + Novo Subdomínio ]                                     │
└─────────────────────────────────────────────────────────────┘
```

#### Elementos da Configuração

- **Árvore navegável** — Subdomain colapsável, cada Topic com barra de progresso
- **Cada Concept** mostra: nome, dificuldade (estrelas), status (ícone), botão "Iniciar" → Study Mode
- **Skip** — botão discreto para marcar topic/concept como ignorado (não conta para progresso)
- **Adicionar** — inline no final de cada nível: `+ Novo Subdomínio`, `+ Novo Tópico`, `+ Novo Conceito`
- **Sem secção "Estudar Hoje"** — o estudo parte sempre do Dashboard ou das Trilhas

#### Sidebar: Menu "Configuração"

A sidebar é branca (`bg-white border-r border-gray-100`), com logótipo no topo:
- Emblema circular dourado "S" + "SAPIENTIA" (Playfair Display) + "Estudos Clássicos"
- Itens activos: fundo dourado/10 + texto dourado
- Itens inactivos: cinza → cinza escuro ao hover

```
Sidebar
├── Dashboard
├── Calendário
├── Notas
├── Biblioteca
├── Trilhas
├── Progresso
└── ⚙ Configuração  ← colapsável
    ├── Todos os Domínios
    ├── 🧠 Filosofia          → /domains/1
    ├── 📜 História           → /domains/2
    ├── 💰 Economia           → /domains/3
    └── + Novo Domínio
```

- Abre automaticamente quando em qualquer rota `domains.*`
- Domínios listados com ícone/emoji ou bolinha da cor
- Lista alimentada por Inertia shared data (`configDomains`) — sem query adicional por controller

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
│  ─── Registar Sessão ───────────────────────────────────── │
│  Status:  [ Em progresso ▾ ]   Duração: [ 23 ] min         │
│                                                             │
│  [ Finalizar sessão de estudo ]                             │
└─────────────────────────────────────────────────────────────┘
```

#### Fluxo completo

1. Utilizador clica "Iniciar" num conceito
2. Timer começa automaticamente (pode ser pausado; pode ser editado manualmente)
3. Vê a descrição do conceito e as obras vinculadas como cartões visuais com capa/retrato
4. Selecciona a referência que está a usar (opcional) — clica no cartão da obra
5. Escreve a nota da sessão (área markdown livre)
6. Expande "Notas anteriores" se quiser rever o que já registou sobre este conceito
7. Na secção **"Registar Sessão"** (no corpo da página, não em barra fixa):
   - Selecciona o status final (Em progresso / Concluído)
   - Confirma a duração (auto do timer, ou edita manualmente)
   - Clica **"Finalizar sessão de estudo"**

#### Modo edição (editar sessão do mesmo dia)

- Timer abre **parado** na duração já registada (ex.: `45:00`) — não reinicia do zero
- Campo duração pré-preenchido com o valor original
- Clicar Play continua a contar a partir do tempo existente
- Guardar sem tocar preserva a duração original
- Header mostra badge "a editar" junto ao nome do conceito

#### O que acontece ao guardar

- Cria (ou actualiza) `StudySession` (concept, book, duration, date, notes)
- Actualiza `UserConceptProgress` (status + mastery_score)
- Se houver nota → cria `Note` vinculada ao concept
- Toast notification de confirmação
- Redireciona para o **Calendário** com o painel do dia automaticamente aberto (`?day=YYYY-MM-DD`)
- O streak é automaticamente actualizado

#### O que foi removido / alterado

- ~~"Registrar e Próximo"~~ — o próximo conceito é sugerido pelo Dashboard (StudyQueue), não forçado automaticamente
- ~~Status e Duração na barra fixa de header/footer~~ — esses controlos estão no corpo da página
- ~~Botão X navega para `/domains/{id}`~~ — usa `history.back()` para respeitar o contexto de origem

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
- **Miniaturas culturais** — cada dia com sessão mostra o retrato do autor ou capa do livro a 100% de opacidade, cobrindo toda a célula, com overlay gradiente para legibilidade, número do dia sobreposto (canto inferior esquerdo), borda dourada em baixo (`border-b-2 border-primary`) e badge checkmark dourado (canto superior direito). Células sem sessão: fundo branco limpo.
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

### Fluxo principal: ciclo de estudo completo

```
Dashboard (StudyQueue)
  → "Iniciar" / "Continuar" num concept
  → Study Mode (timer + nota + referência + status/duração no corpo)
  → "Finalizar sessão de estudo"
  → Calendário abre com o dia de hoje expandido
  → Streak actualizado · Note criada automaticamente
```

### Fluxo: "Quero começar a estudar algo novo"

```
Dashboard → StudyQueue → "Iniciar" num concept → Study Mode → Finalizar
```

### Fluxo: "Quero continuar de onde parei (trilha activa)"

```
Dashboard → primeiro item da StudyQueue (vem da trilha activa) →
Study Mode → Finalizar → Calendário com dia aberto
```

### Fluxo: "Quero ver o que estudei hoje"

```
Calendário → painel do dia abre automaticamente se vier do Study Mode
         → ou clicar no dia de hoje manualmente
```

### Fluxo: "Quero organizar o meu plano de estudo"

```
Trilhas → "+ Nova Trilha" → adicionar concepts (picker com busca) →
arrastar para reordenar → "★ Tornar activa" →
Dashboard mostra a nova fila da trilha activa
```

### Fluxo: "Quero configurar a hierarquia de um domínio"

```
Sidebar → Configuração → [nome do domínio] → /domains/{id}
  → criar/editar Subdomínio, Tópico, Conceito
  → definir prioridade, marcar como ignorado
```

### Fluxo: "Quero rever as minhas notas"

```
Notas → Filtrar por domínio → clicar na nota → /notes/{id}
      → link "Retomar estudo" → Study Mode do concept associado
```

### Fluxo: "Quero adicionar uma obra à biblioteca"

```
Biblioteca → "+ Adicionar Obra" → preencher título/autor/capa →
guardar → vincular a concepts no detalhe do livro (opcional)
```

---

## Componentes UI a Criar

| Componente | Estado | Usado em | Descrição |
|---|---|---|---|
| `DomainCard.vue` | ✅ implementado | Domains/Index | Cartão com fundo branco, radial color wash, barra de progresso, última sessão |
| `ConceptRow.vue` | ✅ implementado | Domains/Show | Linha de concept com status, dificuldade, botão "Iniciar" |
| `StudyQueue.vue` | ✅ implementado | Dashboard | Secção "Estudar Hoje" com queue de concepts |
| `StudyTimer.vue` | ✅ implementado | Study/Show | Cronómetro start/stop + campo manual + prop `autoStart` |
| `BookCard.vue` | ✅ implementado | Study/Show, Books/Index | Cartão visual com retrato/capa, seleccionável |
| `CalendarGrid.vue` | ✅ implementado | StudySessions/Index | Grade mensal com células culturais (retrato 100%, borda dourada, badge checkmark) |
| `WeekBar.vue` | ✅ implementado | Dashboard, Progress/Index | Barra S-T-Q-Q-S-S-D com dias activos |
| `NoteCard.vue` | ✅ implementado | Notes/Index | Cartão de nota com vínculo e data |
| `LearningPathItem.vue` | ✅ implementado | Planning/Show | Item de trilha com drag handle e status |
| `ProgressCircle.vue` | ✅ implementado | Dashboard, Progress | Círculo SVG animado (prop `:stroke-width` Number) |
| `ProgressBar.vue` | ✅ implementado | Domains, Dashboard | Barra configurável |
| `StatsCard.vue` | ✅ implementado | Dashboard | Card de estatística compacto |
| `FlashMessages.vue` | ✅ implementado | Múltiplas páginas | Toast/flash de confirmação Inertia |
| `CalendarDay.vue` | — integrado no `CalendarGrid` | — | Lógica de célula embutida no grid; componente separado não foi necessário |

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
