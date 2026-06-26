# Arquitetura

O projeto usa monorepo:

- `backend`: Laravel 13 concentra regras de negocio, painel AdminLTE, API REST, migrations, RBAC, WAF, auditoria, notificacoes, calendario e uploads.
- `frontend`: Next.js entrega o site publico SEO/mobile first e pode consumir `/api/v1` do Laravel.
- Modulos comerciais sao definidos em `backend/config/erp.php` e persistidos em `erp_modules`.
- Registros modulares usam `erp_records.data` em JSON para reduzir acoplamento e permitir expansao rapida por setor.
- Recursos que exigem rastreabilidade possuem tabelas proprias: financeiro, clientes, tickets, calendario, templates, WAF e auditoria.

Padrao de resposta AJAX/API:

```json
{ "status": "success", "message": "Operacao realizada com sucesso.", "data": {} }
```
