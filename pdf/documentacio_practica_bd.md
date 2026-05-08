# Pràctica: Migracions, seeders i rollback de BDs amb Laravel

A continuació es detalla la resolució pas a pas de la pràctica, amb el codi de les migracions, el seeder i els comandaments executats. Pots exportar aquest document a PDF o fer captures de pantalla d'aquest codi des del teu editor.

---

## Part 1. Crear la migració inicial

**Comanda executada:**
```bash
docker compose exec laravel php artisan make:migration create_llibres_table
```

**Codi completat de la migració (`database/migrations/..._create_llibres_table.php`):**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('llibres', function (Blueprint $table) {
            $table->id();
            $table->string('titol');
            $table->string('autor');
            $table->integer('any_publicacio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('llibres');
    }
};
```

**Execució de migrate:**
```bash
docker compose exec laravel php artisan migrate
```

---

## Part 2. Crear un seeder amb dades de prova

**Comanda executada:**
```bash
docker compose exec laravel php artisan make:seeder LlibresTableSeeder
```

**Codi completat del seeder (`database/seeders/LlibresTableSeeder.php`):**
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LlibresTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('llibres')->insert([
            [
                'titol' => 'El Quixot',
                'autor' => 'Miguel de Cervantes',
                'any_publicacio' => 1605,
                'created_at' => now(),
                'updated_at' => now()
            ],
            // ... (altres llibres)
        ]);
    }
}
```

**Modificació de `DatabaseSeeder.php`:**
```php
    public function run(): void
    {
        $this->call([
            LlibresTableSeeder::class,
        ]);
    }
```

**Execució del seeder:**
```bash
docker compose exec laravel php artisan db:seed
```

---

## Part 3. Modificar l’estructura de la taula

**Comanda executada:**
```bash
docker compose exec laravel php artisan make:migration add_genere_preu_stock_to_llibres_table --table=llibres
```

**Codi completat de la migració:**
```php
    public function up(): void
    {
        Schema::table('llibres', function (Blueprint $table) {
            $table->string('genere')->nullable()->after('any_publicacio');
            $table->decimal('preu', 8, 2)->nullable()->after('genere');
            $table->integer('stock')->nullable()->after('preu');
        });
    }

    public function down(): void
    {
        Schema::table('llibres', function (Blueprint $table) {
            $table->dropColumn(['genere', 'preu', 'stock']);
        });
    }
```

---

## Part 4. Afegir un nou camp booleà

**Comanda executada:**
```bash
docker compose exec laravel php artisan make:migration add_disponible_to_llibres_table --table=llibres
```

**Codi completat de la migració:**
```php
    public function up(): void
    {
        Schema::table('llibres', function (Blueprint $table) {
            $table->boolean('disponible')->default(true)->after('stock');
        });
    }

    public function down(): void
    {
        Schema::table('llibres', function (Blueprint $table) {
            $table->dropColumn('disponible');
        });
    }
```

---

## Part 5. Actualitzar el seeder i carregar dades

S'han afegit els camps `genere`, `preu`, `stock` i `disponible` als llibres del `LlibresTableSeeder`.

**Codi actualitzat d'exemple al Seeder:**
```php
            [
                'titol' => '1984',
                'autor' => 'George Orwell',
                'any_publicacio' => 1949,
                'genere' => 'Ciència-ficció',
                'preu' => 12.99,
                'stock' => 25,
                'disponible' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
```

**Refrescar la base de dades i executar seeders de nou:**
```bash
docker compose exec laravel php artisan migrate:refresh --seed
```

---

## Part 6. Fer rollback dels canvis

1. **Primer rollback:**
```bash
docker compose exec laravel php artisan migrate:rollback
```
*Quin camp ha desaparegut?* El camp **disponible**, corresponent a l'última migració (`add_disponible_to_llibres_table`).

2. **Segon rollback:**
```bash
docker compose exec laravel php artisan migrate:rollback
```
*Quins camps han desaparegut ara?* Els camps **genere**, **preu** i **stock**, de la penúltima migració (`add_genere_preu_stock_to_llibres_table`).

3. **Tornar a l'estructura final:**
```bash
docker compose exec laravel php artisan migrate
```
Això torna a executar les migracions pendents, deixant la taula completa.

---

### Què s'ha d'entregar?
L'entregable requereix un PDF amb captures. Pots:
1. Obrir els fitxers de migració i el seeder a VS Code i fer-hi captures de pantalla.
2. Executar manualment `docker compose exec laravel php artisan migrate:rollback` al teu terminal i fer-li una captura per mostrar-ho al professor.
3. Utilitzar una eina de base de dades (com DBeaver, o bé `php artisan tinker`) per fer captura de l'estructura final de la taula `llibres`. També pots exportar aquest Markdown directament a PDF per entregar part de la informació teòrica!
