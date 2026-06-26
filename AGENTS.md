# Instrucoes do Projeto

- Sempre se comunicar em portugues brasileiro.
- Manter arquivos em UTF-8 sem BOM.
- Nao executar comandos destrutivos de banco de dados no SQLite, MariaDB ou MySQL real do projeto.
- Proibido usar `php artisan migrate:fresh`, `php artisan migrate:refresh`, `php artisan migrate:reset`, `php artisan db:wipe`, `DROP TABLE` manual ou apagar `database.sqlite` em ambiente local, homologacao ou producao.
- Para atualizacoes do sistema, usar somente `php artisan migrate --force` e seeders idempotentes com `firstOrCreate`, `updateOrCreate` ou `upsert`.
- Testes e auditorias que precisem recriar schema devem usar banco temporario isolado ou SQLite em memoria, nunca `backend/database/database.sqlite` nem banco configurado no `.env`.
- Antes de qualquer restauracao de backup ou operacao potencialmente destrutiva, exigir confirmacao explicita do usuario e gerar backup verificavel.
- Backend padrao: Laravel 13, PHP 8.4+, MariaDB, AdminLTE 4, AJAX, SweetAlert2, Toastify/Toastr, mascaras brasileiras em tempo real e ViaCEP.
- Entregas devem manter compatibilidade com Windows 11 local e hospedagem compartilhada cPanel/CloudLinux.
