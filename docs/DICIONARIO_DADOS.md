# Dicionario de Dados

| Tabela | Finalidade | Campos principais |
|---|---|---|
| `users` | Usuarios administrativos | nome, e-mail, telefone, documento, senha, tema, 2FA, bloqueio, ultimo acesso |
| `settings` | Configuracoes editaveis | grupo, chave, valor JSON, tipo, publico |
| `erp_modules` | Catalogo modular | slug, nome, grupo, icone, campos JSON |
| `erp_records` | CRUD generico dos modulos | modulo, codigo, titulo, status, valor, datas, dados JSON |
| `customers` | Clientes finais | nome, CPF/CNPJ, e-mail, telefone, WhatsApp, passaporte, endereco |
| `customer_password_reset_tokens` | Recuperacao de senha do cliente | e-mail, token, criacao |
| `quote_requests` | Solicitacoes publicas de orcamento | protocolo, cliente, destino, datas, viajantes, orcamento, origem, status |
| `reservations` | Reservas e vendas de viagem | codigo, cliente, produto, periodo, viajantes, valor bruto, valor pago, status |
| `payment_transactions` | Pagamentos Mercado Pago | reserva, cliente, metodo, status, valor, parcelas, ID gateway, QR PIX, boleto |
| `integration_webhook_logs` | Logs de webhooks externos | provedor, evento, ID externo, cabecalhos, payload, status |
| `push_subscriptions` | Assinaturas PWA push | assinante, endpoint, chaves, encoding, status |
| `system_notifications` | Central de notificacoes | destinatario, categoria, titulo, mensagem, URL, leitura |
| `maintenance_access_rules` | Liberacao de manutencao | tipo, valor, rotulo, expiracao, status |
| `finance_transactions` | Contas a pagar/receber e conciliacao | tipo, descricao, valor, vencimento, pagamento, status, gateway |
| `notification_templates` | Templates de e-mail/WhatsApp | canal, slug, assunto, corpo, variaveis |
| `email_queue` | Fila SMTP/PHPMailer | destinatario, assunto, corpo HTML, status, tentativas |
| `calendar_sources` | Calendarios | slug, nome, cor |
| `calendar_events` | Eventos FullCalendar | calendario, titulo, inicio, fim, recorrencia, local |
| `upload_assets` | Biblioteca de midia | nome original, path, mime, tamanho, largura, altura, WebP |
| `audit_logs` | Auditoria LGPD/operacional | usuario, acao, entidade, antes, depois, IP |
| `access_logs` | Historico de login | usuario, e-mail, IP, user-agent, sucesso |
| `waf_rules` | Regras do firewall | nome, tipo, regex, acao, score |
| `waf_events` | Eventos bloqueados | regra, risco, IP, rota, payload |
| `analytics_events` | Metricas executivas | evento, origem, campanha, valor, sessao |
| `support_tickets` | Atendimento | protocolo, cliente, assunto, prioridade, status |
| `chat_messages` | Chat interno/ticket | usuario, ticket, mensagem, anexos |
| `changelog_entries` | Versionamento interno | versao, categoria, titulo, descricao |

Campos monetarios usam `decimal(14,2)`. Campos flexiveis usam JSON para preservar modularidade e evolucao sem quebra de schema.
