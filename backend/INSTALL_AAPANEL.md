# Instalação no aaPanel

## Requisitos
- PHP 8.4 ou superior
- MySQL 5.7 ou superior / MariaDB 10.3 ou superior
- Composer 2.x
- Node.js 18.x ou superior
- Nginx ou Apache

## Passo 1: Upload dos Arquivos
1. Faça upload de todos os arquivos do projeto para o diretório `/www/wwwroot/seu-dominio.com`
2. Certifique-se de que o diretório `public` seja a raiz do site

## Passo 2: Configuração do Banco de Dados
1. No aaPanel, crie um banco de dados MySQL/MariaDB
2. Anote o nome do banco, usuário e senha
3. Importe o arquivo de dump do banco (se houver)

## Passo 3: Configuração do Arquivo .env
1. Renomeie `.env.aapanel` para `.env`
2. Edite o arquivo `.env` com suas configurações:
   ```bash
   APP_URL=https://seu-dominio.com
   DB_DATABASE=nome_do_banco
   DB_USERNAME=usuario_banco
   DB_PASSWORD=senha_banco
   FRONTEND_URL=https://seu-dominio.com
   ```
3. Gere a chave da aplicação:
   ```bash
   php artisan key:generate
   ```

## Passo 4: Instalação das Dependências
1. Instale as dependências PHP:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```
2. Instale as dependências Node.js:
   ```bash
   npm install
   ```

## Passo 5: Build dos Assets
1. Compile os assets do frontend:
   ```bash
   npm run build
   ```

## Passo 6: Configuração do Banco de Dados
1. Execute as migrações:
   ```bash
   php artisan migrate --force
   ```
2. Execute os seeders (se necessário):
   ```bash
   php artisan db:seed --force
   ```

## Passo 7: Configuração de Permissões
1. Configure as permissões corretas:
   ```bash
   chown -R www-data:www-data storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   ```

## Passo 8: Configuração do Nginx (se usar Nginx)
No aaPanel, configure o Nginx com o seguinte:

```nginx
server {
    listen 80;
    listen 443 ssl http2;
    server_name seu-dominio.com www.seu-dominio.com;
    root /www/wwwroot/seu-dominio.com/public;
    index index.php index.html;

    # SSL Configuration (se usar HTTPS)
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/tmp/php-cgi.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Passo 9: Configuração do Apache (se usar Apache)
No aaPanel, o Apache já deve estar configurado corretamente. Certifique-se de que o `.htaccess` está presente no diretório `public`.

## Passo 10: Configuração do Cron Job
No aaPanel, adicione o seguinte cron job:
```
* * * * * cd /www/wwwroot/seu-dominio.com && php artisan schedule:run >> /dev/null 2>&1
```

## Passo 11: Configuração do Supervisor (para filas)
1. Instale o Supervisor se não estiver instalado
2. Crie um arquivo de configuração em `/etc/supervisor/conf.d/role-carioca-worker.conf`:
   ```ini
   [program:role-carioca-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /www/wwwroot/seu-dominio.com/artisan queue:work --sleep=3 --tries=3
   autostart=true
   autorestart=true
   user=www-data
   numprocs=1
   redirect_stderr=true
   stdout_logfile=/www/wwwroot/seu-dominio.com/storage/logs/worker.log
   ```
3. Reinicie o Supervisor:
   ```bash
   supervisorctl reread
   supervisorctl update
   supervisorctl start role-carioca-worker:*
   ```

## Passo 12: Limpeza de Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## Passo 13: Otimização
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Troubleshooting

### Erro 500
- Verifique as permissões do diretório `storage`
- Verifique o arquivo `storage/logs/laravel.log` para erros

### Erro de Banco de Dados
- Verifique as credenciais no arquivo `.env`
- Certifique-se de que o banco de dados existe

### Assets não carregando
- Execute `npm run build` novamente
- Verifique se o diretório `public/build` existe

### Filas não funcionando
- Verifique se o Supervisor está rodando
- Verifique o log do worker em `storage/logs/worker.log`
