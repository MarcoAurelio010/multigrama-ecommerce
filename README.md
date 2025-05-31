## IMPORTANT

- Clonar o projeto
- composer install
- php artisan migrate
- php artisan db:seed

# Para o livewire funcionar certinho, colocar a APP_URL exata de onde ta rodando o projeto na .env

## Just in case
### Caso neccessite instalar o google merchant na hostinger, e não fuincione com um simples "composer install":
php -d memory_limit=-1 /usr/local/bin/composer1.phar require google/apiclient
