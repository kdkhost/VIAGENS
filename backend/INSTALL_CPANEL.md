# Instalação no cPanel/WHM

## Requisitos
- PHP 8.4 ou superior (selecionável no cPanel)
- MySQL 5.7 ou superior / MariaDB 10.3 ou superior
- Composer 2.x (via SSH ou Terminal do cPanel)
- Node.js 18.x ou superior (via SSH ou Terminal do cPanel)
- Apache (padrão no cPanel)

## Passo 1: Upload dos Arquivos
1. Acesse o File Manager do cPanel
2. Vá para o diretório `public_html` ou subdomínio desejado
3. Faça upload de todos os arquivos do projeto
4. Certifique-se de que o diretório `public` seja a raiz do site (ou mova o conteúdo de `public` para `public_html`)

## Passo 2: Configuração do Banco de Dados
1. No cPanel, acesse "MySQL Database Wizard"
2. Crie um novo banco de dados
3. Crie um novo usuário de banco de dados
4. Associe o usuário ao banco de dados com todos os privilégios
5. Anote o nome do banco, usuário e senha

## Passo 3: Configuração do Arquivo .env
1. No File Manager, renomeie `.env.cpanel` para `.env`
2. Edite o arquivo `.env` com suas configurações:
   ```bash
   APP_URL=https://seu-dominio.com
   DB_DATABASE=nome_do_banco
   DB_USERNAME=usuario_banco
   DB_PASSWORD=senha_banco
   FRONTEND_URL=https://seu-dominio.com
   MAIL_HOST=mail.seu-dominio.com
   MAIL_FROM_ADDRESS=seu-email@dominio.com
   ```
3. Gere a chave da aplicação via SSH:
   ```bash
   php artisan key:generate
   ```

## Passo 4: Instalação das Dependências via SSH
1. Acesse o servidor via SSH
2. Navegue até o diretório do projeto:
   ```bash
   cd ~/public_html
   ```
3. Instale as dependências PHP:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```
4. Instale as dependências Node.js:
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
1. No File Manager, configure as permissões:
   - Clique com o botão direito no diretório `storage`
   - Selecione "Change Permissions"
   - Defina como 755
   - Faça o mesmo para `bootstrap/cache`
2. Via SSH, você também pode executar:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

## Passo 8: Configuração do Apache
No cPanel, o Apache já está configurado. Certifique-se de que:
1. O arquivo `.htaccess` está presente no diretório raiz
2. O módulo `mod_rewrite` está ativado (geralmente ativado por padrão)

## Passo 9: Configuração do Cron Job
1. No cPanel, acesse "Cron Jobs"
2. Adicione um novo cron job:
   ```
   * * * * * cd /home/usuario/public_html && php artisan schedule:run >> /dev/null 2>&1
   ```
3. Substitua `usuario` pelo seu usuário do cPanel

## Passo 10: Configuração do Supervisor (para filas)
Nota: O cPanel geralmente não tem Supervisor instalado por padrão. Você pode usar uma alternativa:

### Opção A: Usar Cron Job para filas
1. Adicione este cron job (executa a cada minuto):
   ```
   * * * * * cd /home/usuario/public_html && php artisan queue:work --stop-if-empty --max-time=60 >> /dev/null 2>&1
   ```

### Opção B: Solicitar instalação do Supervisor ao provedor
1. Entre em contato com o suporte do provedor de hospedagem
2. Solicite a instalação do Supervisor
3. Siga as instruções do aaPanel para configurar o worker

## Passo 11: Configuração de SSL (Let's Encrypt)
1. No cPanel, acesse "SSL/TLS Status"
2. Ative o SSL gratuito Let's Encrypt para o domínio
3. Configure o redirecionamento HTTP para HTTPS em "Domains"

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

## Passo 14: Configuração de Email
No cPanel, configure o email:
1. Acesse "Email Accounts"
2. Crie uma conta de email
3. Use as credenciais no arquivo `.env`:
   ```bash
   MAIL_MAILER=smtp
   MAIL_SCHEME=tls
   MAIL_HOST=mail.seu-dominio.com
   MAIL_PORT=587
   MAIL_USERNAME=seu-email@dominio.com
   MAIL_PASSWORD=sua-senha
   ```

## Passo 15: Configuração de Domínio/Subdomínio
1. No cPanel, acesse "Subdomains" ou "Domains"
2. Crie o subdomínio se necessário
3. Aponte para o diretório correto (geralmente `public_html`)

## Troubleshooting

### Erro 500
- Verifique as permissões do diretório `storage` (755)
- Verifique o arquivo `storage/logs/laravel.log` para erros
- Verifique se o PHP 8.4 está selecionado no cPanel

### Erro de Banco de Dados
- Verifique as credenciais no arquivo `.env`
- Certifique-se de que o banco de dados existe no cPanel
- Verifique se o usuário tem permissões no banco

### Assets não carregando
- Execute `npm run build` novamente
- Verifique se o diretório `public/build` existe
- Limpe o cache do navegador

### Filas não funcionando
- Verifique se o cron job está configurado corretamente
- Verifique o log em `storage/logs/laravel.log`
- Use a opção de cron job para filas se não tiver Supervisor

### Erro de Memória
- Aumente o limite de memória do PHP no cPanel (Select PHP Version → Options)
- Adicione ao `.htaccess`:
   ```apache
   php_value memory_limit 256M
   ```

### Erro de Timeout
- Aumente o tempo de execução no cPanel
- Adicione ao `.htaccess`:
   ```apache
   php_value max_execution_time 300
   php_value max_input_time 300
   ```

## Dicas Adicionais

### Backup Automático
1. No cPanel, configure backups automáticos
2. Use o plugin "JetBackup" se disponível
3. Configure backups do banco de dados regularmente

### Monitoramento
1. Use o "Resource Usage" no cPanel para monitorar recursos
2. Configure alertas de uso de CPU/memória
3. Monitore os logs regularmente

### Segurança
1. Ative o mod_security no cPanel
2. Configure firewall se disponível
3. Use senhas fortes
4. Mantenha o PHP e dependências atualizados
