#!/bin/bash

# Comprovem si no hi ha Laravel instal·lat (busca l'arxiu artisan)
if [ ! -f "artisan" ]; then
    echo "No s'ha detectat cap projecte Laravel. En crearem un des de zero..."
    # Creem el projecte dins d'una carpeta temporal temporal_app
    composer create-project laravel/laravel temp_app --prefer-dist --no-interaction
    
    # Movem tots els arxius de temp_app a la carpeta actual (fins i tot els ocults com .env)
    shopt -s dotglob
    mv temp_app/* .
    rm -rf temp_app
    echo "S'ha completat l'estructura base del projecte Laravel!"
fi

# Si l'estructura hi és però falta la carpeta vendor, la descarreguem
if [ ! -d "vendor" ]; then
    echo "Instal·lant dependències de Composer..."
    composer install --no-interaction
fi

# Creem l'arxiu .env si falta
if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    echo "Creant l'arxiu .env..."
    cp .env.example .env
    php artisan key:generate
fi

echo "Iniciant el servidor web de Laravel al port 8000 intern..."
exec php artisan serve --host=0.0.0.0 --port=8000
