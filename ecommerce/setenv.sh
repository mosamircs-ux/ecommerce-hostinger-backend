#!/bin/bash
if [ "$1" == "local" ]; then
    cp .env.example .env.local
elif [ "$1" == "staging" ]; then
    cp .env.staging .env
elif [ "$1" == "production" ]; then
    cp .env.production .env
else
    echo "Usage: ./setenv.sh [local|staging|production]"
    exit 1
fi
if [ "$1" == "local" ]; then
    composer install
    php artisan key:generate
    php artisan l5-swagger:generate 
    php artisan migrate
    php artisan db:seed
    php artisan config:clear
    php artisan config:cache
    echo "Switched to $1 environment"
fi
