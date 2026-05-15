# 📘 Sapientia — Sistema de Gestão do Conhecimento

---

## 🧠 Visão Geral

Sapientia é um sistema pessoal e multi-tenant de gestão do conhecimento (PKM), que permite estruturar, acompanhar e evoluir o aprendizado através de um modelo hierárquico + relacional.

É um **mapa vivo do conhecimento**: para cada área que o usuário quer dominar, o sistema mapeia o que já foi aprendido, o que falta, os próximos passos, e registra o histórico de estudos com precisão e riqueza.

Cada workspace possui seu próprio mapa de conhecimento, usuários e progresso, totalmente isolados.

### Referência Visual

A interface segue uma estética cultural/clássica de inspiração académica:
- Sidebar fixa à esquerda — fundo branco, borda lateral subtil, logótipo "SAPIENTIA · Estudos Clássicos"
- Área central com calendários de 3 meses simultâneos
- Células do calendário com retrato do autor ou capa da obra em destaque (100% opacidade), borda dourada em baixo, badge de checkmark dourado
- Fundo geral creme `#FAF8F3` — afasta do cinza frio genérico
- Cor primária dourado/âmbar `#C8941A` em botões, badges, indicadores activos e bordas culturais
- Tipografia: **Inter** (corpo), **Playfair Display** (títulos e logótipo — serif clássico)

---

## 🎯 Objetivos

### Objetivo Principal

Permitir que o usuário organize e acompanhe seu aprendizado através de:

- Estrutura hierárquica formal de conhecimento (Domain → Concept)
- Mapa visual com % de domínio por área
- Histórico temporal (calendário de estudos)
- Métricas de progresso e sequências (streaks)
- Biblioteca de referências (livros, obras, autores)
- Notas e reflexões vinculadas ao conhecimento

### Objetivos Secundários

- Suporte a múltiplos workspaces e usuários
- Priorização de áreas de estudo
- Seleção de tópicos que o usuário deseja pular (skip)
- Histórico rico de aprendizado (quem estudou, o quê, quando, com qual referência)
- Base preparada para IA futura (sugestão de estrutura, recomendações)

---

## 🧩 Módulos do Sistema

---

### 1. 🏢 Workspaces (Multitenancy)

Cada workspace representa um usuário individual ou uma organização/grupo de estudo.

**Funcionalidades:**
- Criar workspace (via registro)
- Convidar usuários por e-mail
- Gerenciar membros e papéis

---

### 2. 👥 Usuários e Permissões

**Roles:**
- `admin` — acesso total ao workspace
- `member` — criar e editar conteúdo próprio
- `viewer` — somente leitura

**Funcionalidades:**
- Convites por e-mail
- Controle de acesso por workspace
- Permissões por role via Spatie Permission

---

### 3. 📚 Estrutura do Conhecimento (Knowledge Map)

A hierarquia central do sistema:

```
Domain
  └── Subdomain
        └── Topic
              └── Concept
```

**Exemplos de Domain:** Filosofia, Economia, Teologia, História, Biologia, Literatura, Política, Matemática, Finanças, Ciência da Computação...

**Funcionalidades:**
- CRUD completo em todos os níveis
- Cada Domain tem uma cor/ícone identificador
- Cada Concept tem: nome, descrição, dificuldade (1-5), peso (para cálculo de progresso)
- Visualização em árvore navegável (Domain → Subdomain → Topic → Concept)
- Mapa visual com % de domínio por Domain e Subdomain

**Priorização e Seleção:**
- O usuário pode marcar um Domain como **prioritário** (1-5)
- O usuário pode marcar Topics/Concepts como **skipped** (quero ignorar esta área)
- O usuário pode definir a **ordem** dos itens dentro de cada nível
- O progresso é calculado apenas sobre os itens não-skipped

---

### 4. 🌳 Relações de Conhecimento

Conexões entre Concepts:

| Tipo | Descrição |
|------|-----------|
| `depends_on` | Conceito B precisa de A para ser entendido |
| `related_to` | Conceitos complementares |
| `contradicts` | Ideias opostas ou em tensão |
| `inspired_by` | Derivações intelectuais |

---

### 5. 📅 Calendário de Estudos

**Visualização:** 3 meses simultâneos lado a lado (mês anterior, atual, próximo).

Cada dia com estudo aparece como uma **célula cultural**:
- Retrato do autor ou capa da obra a 100% de opacidade, cobrindo toda a célula
- Overlay gradiente escuro para legibilidade do número do dia
- Número do dia sobreposto no canto inferior esquerdo (branco)
- **Borda dourada** em baixo da célula (`border-b-2 border-primary`)
- **Badge checkmark dourado** no canto superior direito
- Células sem sessão: fundo branco limpo com número em cinza
- O anel de "hoje" usa a cor primária dourada

**Registo de um dia:**
- Concept(s) estudado(s)
- Domain/Topic associados
- Duração (minutos)
- Referência: livro ou autor (opcional) — aparece como retrato/capa na célula
- Notas rápidas

**Funcionalidades:**
- Clicar numa célula com sessão → abre painel de detalhe com todas as sessões daquele dia
- Filtrar por Domain para ver apenas aquela área no calendário
- Tooltip ao passar o rato: conceito, obra/autor, duração

---

### 6. 🔥 Streaks (Sequências de Estudo)

- Contagem automática de dias consecutivos com pelo menos 1 registro de estudo
- Exibido no sidebar e no dashboard com contagem e ícone de fogo
- Histórico de streaks (melhor sequência, sequência atual)
- Barra visual semanal (D S T Q Q S S) com indicação dos dias ativos

---

### 7. 📈 Progresso e Métricas

**Cálculo de progresso por Domain:**

```
progress(domain) = Σ (concept.weight × concept.mastery_score) / Σ concept.weight
```
Apenas concepts com `is_skipped = false` são incluídos.

**Métricas no Dashboard:**
- Progresso geral circular (% de todos os domains combinados)
- Progresso por Domain (barra individual, ex.: Filosofia Antiga 76%)
- Total de conteúdos concluídos
- Dias de sequência (streak atual)
- Tempo total de estudo (horas)

**Status de um Concept:**
- `not_started` — nunca estudado
- `in_progress` — iniciado mas não concluído
- `completed` — dominado (mastery_score = 1.0)

---

### 8. 🧠 Sessões de Estudo

Registro detalhado de cada bloco de aprendizado:

| Campo | Tipo | Notas |
|-------|------|-------|
| date | date | Data do estudo |
| duration_minutes | int | Duração em minutos |
| concept_id | fk | Concept estudado |
| book_id | fk nullable | Livro/obra de referência usada |
| notes | text | Notas da sessão |

Uma sessão pertence a um único concept. Múltiplas sessões podem ser registradas no mesmo dia.

---

### 9. 📝 Notas e Reflexões

Notas são conhecimento não estruturado capturado durante os estudos.

**Tipos:**
- **Nota de Concept** — vinculada a um Concept específico
- **Reflexão Livre** — vinculada a um Domain ou sem vínculo

**Campos:** título (opcional), conteúdo (markdown), concept_id nullable, domain_id nullable, tags

**Funcionalidades:**
- Listar por Domain, por Concept, ou todas
- Busca full-text
- Histórico ordenado por data

---

### 10. 📖 Biblioteca

Livros e obras de referência usados nos estudos.

**Book:** título, autor, capa (URL — usado no calendário como miniatura), ano, notas gerais

**Capas de livros:** servidas localmente em `public/images/books/` (formato JPEG 300×400 px). Wikipedia bloqueia hotlinking server-side; as imagens são descarregadas via Wikipedia REST API, redimensionadas com ImageMagick e referenciadas por caminho local no `cover_url` do seeder.

**Vinculação:**
- Um Book associado a múltiplos Concepts (pivot `concept_book`)
- Uma sessão de estudo pode referenciar um Book

---

### 11. 🎯 Planejamento (Learning Paths)

- Criar trilhas personalizadas de estudo
- Ordenar Concepts numa sequência lógica
- Widget "Próximo Estudo" no Dashboard: conceito, obra sugerida, data recomendada

---

### 12. 🎓 Modo de Estudo (Study Mode)

O usuário pode iniciar um estudo diretamente do mapa de conhecimento, sem precisar sair para outra tela.

#### Fluxo

1. O usuário abre a página de um **Domain** (ex: Filosofia)
2. A página exibe uma seção **"Estudar Hoje"** com os próximos Concepts recomendados:
   - Primeiro item `in_progress` (continuação do que foi iniciado)
   - Depois, itens `not_started` na ordem definida da trilha ou do mapa
   - Agrupados por Subdomain → Topic para dar contexto
3. O usuário clica em um Concept → entra no **Study Mode**

#### Study Mode — Tela de Estudo

Uma página limpa e focada com:
- Nome e descrição do Concept
- Breadcrumb: Domain › Subdomain › Topic › Concept
- Livros/obras vinculados ao Concept (com capa, autor) — para o usuário escolher a referência que está usando
- Notas anteriores daquele Concept (expansível, somente leitura)
- **Área de anotação** — campo para o usuário escrever observações/reflexões durante o estudo
- **Timer de estudo** — cronômetro simples (opcional, pode ser preenchido manualmente)
- **Ações ao finalizar (secção "Registar Sessão" no corpo da página):**
  - Seleccionar status (`in_progress` / `completed`)
  - Confirmar duração (auto do timer ou editável manualmente)
  - Salvar nota (opcional)
  - Seleccionar livro de referência usado (opcional)
  - Botão único: **"Finalizar sessão de estudo"** — salva e redireciona para o Calendário com o dia aberto

> "Registrar e Próximo" foi removido — o próximo conceito é sugerido pelo Dashboard (StudyQueue), não forçado automaticamente.

#### O que acontece ao confirmar

- Cria um registro em `study_sessions` automaticamente
- Atualiza `user_concept_progress` com o novo status e mastery_score
- Se houver nota, cria registro em `notes` vinculado ao Concept
- Mantém o streak atualizado

#### Seção "Estudar Hoje" no Domain

- Exibe até 5 concepts recomendados em ordem de prioridade
- Cada item mostra: nome do concept, topic pai, status atual (badge), dificuldade
- Botão **"Iniciar"** em cada item leva ao Study Mode daquele Concept
- Botão **"Ver todos"** expande a lista completa de pendentes

---

### 13. 🤖 IA — Fase Futura

> Não implementar no MVP. Preparar hooks de extensão.

**Capacidades planejadas:**
- Sugerir estrutura de Subdomains/Topics/Concepts para um Domain
- Recomendar próximos passos baseado no progresso
- Gerar insights e conexões entre conceitos a partir das notas

---

## 🏗️ Arquitetura

### Stack

| Camada | Tecnologia |
|--------|-----------|
| Backend | Laravel 11 (PHP 8.4) + Sail (Docker) |
| Frontend | Vue 3 + Inertia.js + Tailwind CSS |
| Banco | MySQL 8.0 (single-database, tenant_id) |
| Cache/Filas | Redis + Laravel Horizon |
| Auth | Laravel Breeze + Spatie Permission |
| Multi-tenant | Spatie Laravel Multitenancy |

### Multitenancy

**Abordagem: Single Database com `tenant_id`**

Todas as entidades de negócio têm `tenant_id` (via trait `BelongsToTenant`).
O tenant é resolvido por domínio, subdomínio ou sessão (middleware `TenantContext`).
`tenant_id` **nunca** é aceito via request do cliente.

---

## 🗄️ Banco de Dados

### Infraestrutura (já existe)

#### tenants
`id`, `name`, `slug`, `domain`, `subdomain`, `plan`, `modules (json)`, `is_active`, `plan_expires_at`, `timestamps`

#### users
`id`, `tenant_id (fk)`, `name`, `email`, `password`, `timestamps`

---

### Conhecimento

#### domains
`id`, `tenant_id`, `name`, `description`, `color`, `icon`, `priority (1-5)`, `is_active`, `timestamps`, `softDeletes`

#### subdomains
`id`, `tenant_id`, `domain_id`, `name`, `description`, `order`, `timestamps`, `softDeletes`

#### topics
`id`, `tenant_id`, `subdomain_id`, `name`, `description`, `order`, `is_skipped (bool)`, `timestamps`, `softDeletes`

#### concepts
`id`, `tenant_id`, `topic_id`, `name`, `description`, `difficulty (1-5)`, `weight (decimal 3,2)`, `order`, `is_skipped (bool)`, `timestamps`, `softDeletes`

#### concept_relations
`id`, `tenant_id`, `concept_id`, `related_concept_id`, `type (enum)`, `timestamps`

---

### Progresso

#### user_concept_progress
`id`, `tenant_id`, `user_id`, `concept_id`, `status (enum: not_started|in_progress|completed)`, `mastery_score (decimal 3,2)`, `last_reviewed_at`, `timestamps`

---

### Estudos

#### study_sessions
`id`, `tenant_id`, `user_id`, `concept_id`, `book_id (nullable)`, `date`, `duration_minutes`, `notes`, `timestamps`

---

### Biblioteca

#### books
`id`, `tenant_id`, `title`, `author`, `cover_url`, `year`, `notes`, `timestamps`, `softDeletes`

#### concept_book *(pivot)*
`concept_id`, `book_id`

---

### Notas

#### notes
`id`, `tenant_id`, `user_id`, `concept_id (nullable)`, `domain_id (nullable)`, `title (nullable)`, `content (longtext/markdown)`, `tags (json)`, `timestamps`, `softDeletes`

---

### Planejamento

#### learning_paths
`id`, `tenant_id`, `user_id`, `name`, `description`, `is_active`, `timestamps`, `softDeletes`

#### learning_path_items
`id`, `learning_path_id`, `concept_id`, `order`

---

## 🔐 Autenticação e Autorização

- Laravel Breeze (Inertia + Vue) — email/password, recuperação de senha
- Policies por entidade (Domain, Concept, Note, StudySession, etc.)
- Roles via Spatie Permission: `admin`, `member`, `viewer`
- `super-admin` bypassa todas as permissões
- Rotas `/admin/*` protegidas por `permission:manage-tenants`

---

## 🎨 UI / UX

### Layout

Sidebar fixa (esquerda), fundo branco com borda direita subtil:
- Logótipo: emblema circular dourado "S" + "SAPIENTIA" (Playfair Display) + "Estudos Clássicos"
- Itens: Dashboard, Calendário, Notas, Biblioteca, Trilhas, Progresso, ⚙ Configuração (colapsável com lista de domínios)
- Rodapé: avatar dourado com inicial + nome do utilizador + e-mail
- Itens activos: `bg-primary/10 text-primary font-semibold` (dourado)
- Itens inactivos: `text-gray-500 hover:bg-gray-50 hover:text-gray-900`

### Design System

Paleta e tipografia actuais:

| Token | Valor | Uso |
|-------|-------|-----|
| `primary` | `#C8941A` (dourado) | Botões, badges activos, bordas culturais, ícones de acção |
| `cream` | `#FAF8F3` | Fundo do body e layout principal |
| `secondary` | `#334155` (slate) | Texto secundário, bordas, sidebar nav inactivo |
| Texto | `#1A1A1A` | Corpo de texto |
| Cards | `bg-white` | Fundo de cards e sidebar |
| `font-sans` | Inter | Corpo de texto |
| `font-heading` | Playfair Display + Georgia | Títulos, logótipo, subtítulos culturais |

Regras visuais:
- Fundo geral creme `#FAF8F3` — nunca cinza frio
- Sidebar: branca com borda lateral `border-r border-gray-100`
- Cards: brancos com `shadow-card` subtil, `rounded-2xl`
- Elementos culturais (retratos, capas, badges de sessão): sempre dourado/âmbar
- Textos de secção: `text-[10px] font-bold uppercase tracking-widest text-gray-400`

### Dashboard

- **Briefing diário** — StudyQueue no topo com os próximos concepts a estudar
- Progresso geral circular (%)
- Streak actual com barra semanal (WeekBar)
- Progresso por Domain (barras com %)
- Últimas sessões com miniatura cultural (retrato/capa)

---

## 📊 Fórmula de Progresso

```
progress(domain) = Σ (concept.weight × concept.mastery_score)
                  ─────────────────────────────────────────────
                        Σ concept.weight
```
Apenas concepts com `is_skipped = false` entram no cálculo.

---

## 📱 Responsividade

- Desktop-first (prioridade)
- Tablet: calendário adaptado (1-2 meses)
- Mobile simplificado: lista de sessões no lugar do calendário completo

---

## 🚀 Roadmap

### MVP (Fases 0–3)
- Setup de ambiente e base multitenancy
- CRUD da estrutura de conhecimento (Domain → Concept)
- Sessões de estudo + Calendário + Streaks
- Progresso básico + Dashboard funcional

### Fase 2
- Notas e Reflexões
- Biblioteca (livros + covers)
- Relações entre conceitos
- Learning Paths
- Mapa visual em árvore

### Fase 3
- IA: sugestão de estrutura por Domain
- Recomendações de próximos passos
- Insights automáticos das notas

---

## ⚠️ Decisões Técnicas

- Single-database multitenancy com `tenant_id` (Spatie Multitenancy)
- Soft deletes em todas as entidades principais
- IA desacoplada — service externo, sem dependência no MVP
- `is_skipped` no model (não exclusão) para preservar histórico
- `mastery_score` decimal 0–1 para cálculos granulares

---

## 🧠 Conceito Central

Sapientia é um sistema vivo de conhecimento, não apenas um tracker de estudos.
O objetivo é transformar o aprendizado fragmentado em um **mapa coerente e mensurável** de domínio intelectual.

---
