#!/bin/sh
set -eu

php artisan migrate --force --no-ansi

user_count="$(php artisan tinker --execute='echo App\Models\User::count();' --no-ansi)"
if [ "$user_count" = "0" ]; then
    php artisan db:seed --class=AdminSeeder --force --no-ansi
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
