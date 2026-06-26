# Changelog

Todas as alteracoes relevantes deste projeto serao documentadas neste arquivo.

O formato segue Keep a Changelog.

## [Unreleased]

### Added

- 2026-06-25 - Base ERP SaaS Turismo Premium com Laravel 13, PHP 8.4+, MariaDB, AdminLTE 4, Next.js, Tailwind CSS v4, CRUD AJAX, API v1, JWT, RBAC, WAF, auditoria, FullCalendar 6, uploads, PWA, docs e scripts.
- 2026-06-25 - Portal do cliente com login/cadastro, dashboard de reservas e orcamentos, credencial demo `mariana@example.com`.
- 2026-06-25 - Operacao administrativa com orcamentos publicos, reservas, pagamentos Mercado Pago transparente, webhooks Mercado Pago/Evolution GO e registros de notificacao.
- 2026-06-25 - Pagina de manutencao com contador regressivo e liberacao por IP/dispositivo.
- 2026-06-25 - Formulario publico Next.js conectado ao endpoint `/api/v1/public/orcamentos`.
- 2026-06-25 - Paginas administrativas de Analytics, Integracoes/API e Logs/Auditoria com dados reais do sistema.
- 2026-06-25 - Recuperacao de senha funcional para o portal do cliente.
- 2026-06-25 - Padronizacao responsiva para AdminLTE, tabelas compactas, calendario, cards, formularios e frontend publico.
- 2026-06-25 - Uploads com barra global de progresso e estimativa de tempo restante.
- 2026-06-25 - Graphify update com novos graficos Chart.js para dashboard executivo, funil de orcamentos, status de pagamentos, origem dos acessos, eventos e campanhas.
- 2026-06-25 - Graphify CLI atualizado com grafo estrutural do codigo em `graphify-out/graph.json` e relatorio em `graphify-out/GRAPH_REPORT.md`.
- 2026-06-25 - Correcao responsiva do frontend publico em telas pequenas com menu mobile recolhivel, hero sem overflow, busca empilhada e formularios contidos.

- 2026-06-25 - Central administrativa de notificacoes com resumo executivo, categorias, marcar todas como lidas e tabelas responsivas.
- 2026-06-25 - Telas dedicadas de cadastro/edicao para modulos ERP, operacao, notificacoes, manutencao, seguranca, configuracoes e uploads.

### Changed

- 2026-06-26 - Paleta do painel administrativo centralizada em tokens de tema para AdminLTE 4, incluindo cards, infoboxes, badges, tabelas, formularios, dropdowns e graficos.
- 2026-06-26 - FullCalendar administrativo ajustado para usar somente plugins livres, removendo `resourceTimeline` e qualquer necessidade de chave/licenca.
- 2026-06-25 - Requisito PHP ajustado para `^8.4` no Composer, mantendo Laravel 13 e MariaDB 11+.
- 2026-06-25 - Instalador e auditoria passaram a preservar bancos reais, usando apenas migrations incrementais e SQLite temporario para validacoes isoladas.
- 2026-06-25 - Menu AdminLTE expandido com Operacao, Notificacoes e Manutencao.
- 2026-06-25 - Menu AdminLTE expandido com Analytics, Integracoes/API e Logs/Auditoria.
- 2026-06-25 - Seeds operacionais ampliados para demonstrar graficos executivos com dados variados em ambiente local.
- 2026-06-25 - Script de ZIP passou a excluir o cache regeneravel do Graphify mantendo os artefatos principais do grafo.
- 2026-06-25 - Links internos do frontend publico padronizados com `next/link`.
- 2026-06-25 - Cabeçalho publico das paginas internas fixado no topo tambem em telas grandes, com compensacao de espaco para evitar sobreposicao do conteudo.
- 2026-06-25 - Layout publico padronizado para seções full-width com container interno unico, eliminando mistura entre blocos encaixotados e faixas completas.
- 2026-06-25 - Cabeçalho do frontend publico centralizado em componente unico `PublicHeader`, mantendo mesma aparencia, estrutura, menu e CTA em todas as paginas.
- 2026-06-25 - Rodape publico robusto criado em componente `PublicFooter`, com links de viagens, institucional, atendimento, area do cliente, canais externos e paginas legais.

- 2026-06-25 - Sidebar AdminLTE reorganizado em grupos colapsaveis para reduzir a lista longa de modulos e secoes do sistema.
- 2026-06-25 - Painel administrativo reformulado com componentes AdminLTE 4 reutilizaveis para cards, headers, ferramentas, info-boxes, tabelas e paginas operacionais.
- 2026-06-25 - Paginas administrativas de listagem passaram a exibir somente dados, acoes e atalhos, sem formularios de cadastro ou edicao embutidos.

### Fixed

- 2026-06-26 - Cabecalho do frontend publico e navbar do painel administrativo reforcados como fixos/sticky em desktop e mobile, com offsets para evitar sobreposicao do conteudo.
- 2026-06-26 - Corrigida a mistura de fundos claros, tons Bootstrap soltos e badges brancos no tema dark/light do painel administrativo.
- 2026-06-26 - Redirecionamentos AJAX e URLs locais padronizados para preservar `http://127.0.0.1:8013/admin/` no painel e `http://127.0.0.1:3013/` no frontend, evitando saltos para `8000/3000`.
- 2026-06-25 - Leitura robusta de configuracoes JSON entre SQLite de teste e MariaDB.
- 2026-06-25 - Links publicos de area do cliente, login, cadastro e recuperacao agora apontam para rotas funcionais do backend.
- 2026-06-25 - Login administrativo agora redireciona para `/admin` em POST normal e preserva resposta JSON padronizada somente para AJAX/API, evitando exibicao de JSON cru no navegador.

- 2026-06-25 - Menu administrativo agora mantem o item e o grupo pai ativos conforme a pagina aberta, incluindo Calendario, Uploads, Configuracoes e Seguranca/WAF.
- 2026-06-25 - Removido fluxo destrutivo de auditoria que recriava `backend/database/database.sqlite`.
- 2026-06-25 - Tema dark/light do administrativo agora alterna visualmente, atualiza icone/estado acessivel, persiste no usuario e permanece ativo ao navegar entre paginas.
- 2026-06-25 - Compatibilidade do Summernote com jQuery 4 corrigida para remover erro de console no painel administrativo.
- 2026-06-25 - Graficos do Dashboard e Analytics padronizados com cards compactos, alturas fixas responsivas, legendas coerentes e Chart.js sem crescimento exagerado em telas grandes.

### Removed

### Security

- 2026-06-25 - Middleware WAF, logs de acesso, auditoria, CSRF, rate limit e respostas JSON padronizadas para AJAX/API.
- 2026-06-25 - CORS restrito a origens configuradas para consumo publico do frontend Next.js.
