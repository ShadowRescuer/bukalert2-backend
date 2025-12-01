@servers(['web' => 'your-laravel-cloud-server'])

@setup
    $repository = 'git@github.com:yourusername/bukalert2-backend.git';
    $branch = 'main';
@endsetup

@task('deploy', ['on' => 'web'])
    cd /home/laravel/bukalert2-backend
    git pull origin {{ $branch }}
    composer install --no-dev --optimize-autoloader
    php artisan migrate --force
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan storage:link
    sudo systemctl restart php8.2-fpm
@endtask

@task('rollback', ['on' => 'web'])
    cd /home/laravel/bukalert2-backend
    php artisan migrate:rollback
@endtask

@task('seed', ['on' => 'web'])
    cd /home/laravel/bukalert2-backend
    php artisan db:seed
@endtask
