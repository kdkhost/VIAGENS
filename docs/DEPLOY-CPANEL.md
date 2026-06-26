# Deploy em cPanel/CloudLinux

1. Envie o ZIP do projeto para a conta cPanel.
2. Extraia na raiz desejada.
3. Configure o dominio para a raiz do projeto ou para `backend/public`.
4. Se usar a raiz do projeto, mantenha o `.htaccess` raiz para ocultar `backend/public`.
5. Crie banco MariaDB 11+ e usuario no cPanel.
6. Ajuste `backend/.env`.
7. Execute via Terminal cPanel:

```bash
cd backend
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan system:install
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

8. Para o frontend Next.js, use Node no cPanel quando disponivel:

```bash
cd frontend
npm install
npm run build
npm run start
```

Em hospedagem compartilhada sem processo Node persistente, exporte o frontend estatico ou publique o site publico em ambiente Node separado e mantenha o Laravel como backend/API.
