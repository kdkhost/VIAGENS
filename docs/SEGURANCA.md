# Seguranca

- Autenticacao web por sessao Laravel, captcha matematico, historico de acesso e bloqueio temporal por usuario.
- API com JWT HS256 e rate limit.
- CSRF ativo nas rotas web e AJAX.
- WAF com padroes para SQL Injection, XSS, RCE, upload malicioso, directory traversal e SSRF.
- Logs: `audit_logs`, `access_logs`, `waf_events` e logs Laravel.
- RBAC granular por modulo e acao: visualizar, cadastrar, editar, excluir, exportar, importar, aprovar e gerenciar.
- Uploads validam extensao/MIME/tamanho e convertem imagens para WebP quando GD estiver disponivel.
- Recomendacao de producao: `APP_DEBUG=false`, HTTPS obrigatorio, senhas SMTP/API fora do Git e backups criptografados.
- Preservacao de dados: atualizacoes, instalacoes e auditorias nao devem executar `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, remocao de `database.sqlite` ou `DROP TABLE` no banco real. Use migrations incrementais e bancos temporarios isolados para testes destrutivos.
