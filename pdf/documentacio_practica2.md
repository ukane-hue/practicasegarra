# Pràctica 2: Laravel - Blade i Layouts
**Alumne:** Usman Kane · **Curs:** M7 · **Data:** Abril 2026

---

## PART 1 — Captures de les comprovacions

---

### Tasca 1 — Layout principal

He creat el fitxer `app.blade.php` dins de `resources/views/layouts/`. Bàsicament és l'estructura HTML que compartiran totes les pàgines. Hi he posat el menú de navegació amb els quatre enllaços que demanava la pràctica (Inici, Perfil, Calculadora i Articles), i al body hi he afegit el `@yield('contingut')` que és on cada pàgina posarà el seu contingut. També hi ha un footer al final.

Per l'estil he fet un CSS propi en mode fosc, sense cap framework.

> **URL:** `http://localhost:9999/`

El layout es pot veure en qualsevol pàgina, per exemple aquí al perfil:

![Captura del layout base - menú, contingut i footer visibles](./captures/02_perfil_1776256402446.png)

---

### Tasca 2 — Vista de perfil

He modificat el mètode `perfil()` del `DadesController` perquè en comptes de retornar l'array directament, el guardi en una variable i cridi a una vista. La vista `usuari/perfil.blade.php` estén el layout base i mostra les dades en una taula.

> **URL:** `http://localhost:9999/usuari/perfil`

![Captura de la pàgina de perfil amb nom, cognom i curs](./captures/02_perfil_1776256402446.png)

---

### Tasca 3 — Calculadora amb colors

He fet que el resultat canviï de color depenent de si és positiu, zero o negatiu, usant `@if`, `@elseif` i `@else` de Blade.

**Resultat positiu → color verd** (`/calcula/suma/15/7`)

![Captura suma 15+7, resultat 22 en verd](./captures/03_calc_positiu_1776256413844.png)

**Resultat negatiu → color vermell** (`/calcula/resta/5/10`)

![Captura resta 5-10, resultat -5 en vermell](./captures/04_calc_negatiu_1776256417729.png)

**Resultat zero → color gris** (`/calcula/resta/5/5`)

![Captura resta 5-5, resultat 0 en gris](./captures/05_calc_zero_1776256427880.png)

---

### Tasca 4 — Llistat d'articles

He afegit un array d'articles al mètode `index()` de l'`ArticleController` i l'he passat a la vista. A la vista he fet servir `@forelse` per mostrar cada article, i el `@empty` per si l'array estigués buit.

> **URL:** `http://localhost:9999/articles`

![Captura del llistat de 4 articles](./captures/articles_page_full_1776256747385.png)

---

### Tasca 5 — Rutes amb nom

He afegit `->name()` a totes les rutes del `web.php` i he canviat els `href` del menú perquè usin `{{ route('nom') }}` en comptes de la URL directament. Així si algun dia canvio la URL no he de tocar el menú.

Els noms que he posat són: `inici`, `usuari.perfil`, `calculadora`, `articles.index` i `calcula`. Es pot comprovar que tots els enllaços del menú funcionen a qualsevol de les captures anteriors.

---

## PART 2 — Codi dels fitxers

---

### `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DadesController;
use App\Http\Controllers\CalculadoraController;
use App\Http\Controllers\ArticleController;
use App\Http\Middleware\VerificaEdat;

Route::get('/', function () {
    return view('welcome');
})->name('inici');

Route::get('/usuari/perfil', [DadesController::class, 'perfil'])->name('usuari.perfil');

Route::get('/ping', [DadesController::class, 'ping'])->name('ping');

Route::get('/calculadora', function () {
    return redirect()->route('calcula', ['tipus' => 'suma', 'a' => 0, 'b' => 0]);
})->name('calculadora');

Route::get('/calcula/{tipus}/{a}/{b}', [CalculadoraController::class, 'operar'])->name('calcula');

Route::get('/zona-vip', function () {
    return "Benvingut a la zona VIP, tens permís per estar aquí!";
})->middleware(VerificaEdat::class)->name('zona.vip');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::group(['prefix' => 'admin', 'middleware' => VerificaEdat::class], function () {
    Route::resource('articles', ArticleController::class);
});
```

Aquí hi ha totes les rutes de l'aplicació. He afegit `->name()` a cada una per poder usar `route('nom')` al Blade. D'aquesta manera si canvio la URL a `web.php` els enllaços del menú no es trenquen.

---

### `resources/views/layouts/app.blade.php`

```blade
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titol', 'La meva App Laravel')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #0f1117;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            background: #1a1d2e;
            border-bottom: 1px solid #2d3152;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 0;
            height: 60px;
        }

        nav .brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: #818cf8;
            margin-right: auto;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        nav a {
            color: #94a3b8;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
        }

        nav a:hover {
            background: #2d3152;
            color: #e2e8f0;
        }

        main {
            flex: 1;
            max-width: 900px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }

        footer {
            background: #1a1d2e;
            border-top: 1px solid #2d3152;
            text-align: center;
            padding: 1rem 2rem;
            font-size: 0.8rem;
            color: #475569;
        }
    </style>
</head>
<body>

    <nav>
        <a class="brand" href="{{ route('inici') }}">🚀 Laravel App</a>
        <a href="{{ route('inici') }}">Inici</a>
        <a href="{{ route('usuari.perfil') }}">Perfil</a>
        <a href="{{ route('calculadora') }}">Calculadora</a>
        <a href="{{ route('articles.index') }}">Articles</a>
    </nav>

    <main>
        @yield('contingut')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} La meva App Laravel &mdash; Pràctica 2 Blade &amp; Layouts</p>
    </footer>

</body>
</html>
```

Aquest és el layout principal. Al `<title>` he posat `@yield('titol', 'La meva App Laravel')` perquè cada pàgina pugui canviar el títol de la pestanya, i si no en posa cap el valor per defecte és "La meva App Laravel". Al menú els `href` van amb `{{ route('...') }}` per la tasca 5. El `@yield('contingut')` és on s'injecta el contingut de cada vista filla. El CSS l'he fet jo, sense Tailwind ni Bootstrap.

---

### `app/Http/Controllers/DadesController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DadesController extends Controller
{
    public function ping()
    {
        return "pong";
    }

    public function perfil()
    {
        $dadesUsuari = [
            'nom'    => 'Usman',
            'cognom' => 'Kane',
            'curs'   => 'M7'
        ];

        return view('usuari.perfil', ['usuari' => $dadesUsuari]);
    }
}
```

He modificat el mètode `perfil()` per guardar l'array en `$dadesUsuari` i passar-lo a la vista amb la clau `'usuari'`. Dins de la vista podré accedir-hi com `$usuari`.

---

### `resources/views/usuari/perfil.blade.php`

```blade
@extends('layouts.app')

@section('titol', 'Perfil d\'Usuari')

@section('contingut')
<div style="background: #1a1d2e; border: 1px solid #2d3152; border-radius: 12px;
            padding: 2rem; max-width: 500px;">
    <h1 style="font-size:1.5rem; font-weight:700; color:#818cf8; margin-bottom:1.5rem;">
        👤 Perfil d'Usuari
    </h1>

    <table style="width:100%; border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid #2d3152;">
                <th style="text-align:left; padding:0.75rem 1rem 0.75rem 0;
                           color:#94a3b8; font-weight:600; width:35%;">Nom</th>
                <td style="padding:0.75rem 0; color:#e2e8f0;">{{ $usuari['nom'] }}</td>
            </tr>
            <tr style="border-bottom:1px solid #2d3152;">
                <th style="text-align:left; padding:0.75rem 1rem 0.75rem 0;
                           color:#94a3b8; font-weight:600;">Cognom</th>
                <td style="padding:0.75rem 0; color:#e2e8f0;">{{ $usuari['cognom'] }}</td>
            </tr>
            <tr>
                <th style="text-align:left; padding:0.75rem 1rem 0.75rem 0;
                           color:#94a3b8; font-weight:600;">Curs</th>
                <td style="padding:0.75rem 0; color:#e2e8f0;">{{ $usuari['curs'] }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
```

Amb `@extends('layouts.app')` fa que la vista hereti el layout. Després amb `@section('contingut')` i `@endsection` marco el que s'ha de posar dins del `@yield`. Per mostrar les dades faig servir `{{ $usuari['nom'] }}`, les dobles claus és la sintaxi de Blade per imprimir variables.

---

### `app/Http/Controllers/CalculadoraController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculadoraController extends Controller
{
    public function operar($tipus, $a, $b)
    {
        if ($tipus === 'suma') {
            $resultat = $a + $b;
        } elseif ($tipus === 'resta') {
            $resultat = $a - $b;
        } elseif ($tipus === 'multiplicacio') {
            $resultat = $a * $b;
        } elseif ($tipus === 'divisio') {
            $resultat = ($b != 0) ? $a / $b : 'Error: divisió per zero';
        } else {
            $resultat = 'Operació no suportada';
        }

        return view('calculadora.resultat', compact('tipus', 'resultat'));
    }
}
```

El mètode agafa els paràmetres de la URL, fa el càlcul i retorna la vista passant-li el tipus i el resultat. He usat `compact()` que seria el mateix que fer `['tipus' => $tipus, 'resultat' => $resultat]` però més curt.

---

### `resources/views/calculadora/resultat.blade.php`

```blade
@extends('layouts.app')

@section('titol', 'Resultat Calculadora')

@section('contingut')
<div style="background: #1a1d2e; border: 1px solid #2d3152; border-radius: 12px;
            padding: 2rem; max-width: 500px;">
    <h1 style="font-size:1.5rem; font-weight:700; color:#818cf8; margin-bottom:1.5rem;">
        🧮 Calculadora
    </h1>

    <p style="font-size:1.1rem; color:#94a3b8;">
        El resultat de la <strong style="color:#e2e8f0;">{{ $tipus }}</strong> és:
        <span style="
            font-size: 1.4rem;
            font-weight: 800;
            margin-left: 0.4rem;
            @if($resultat > 0)
                color: #4ade80;
            @elseif($resultat == 0)
                color: #94a3b8;
            @else
                color: #f87171;
            @endif
        ">{{ $resultat }}</span>
    </p>

    <div style="margin-top:1.5rem;">
        @if($resultat > 0)
            <span style="display:inline-block; background:#14532d; color:#4ade80;
                         padding:0.35rem 0.85rem; border-radius:999px;
                         font-size:0.8rem; font-weight:600;">✅ Resultat positiu</span>
        @elseif($resultat == 0)
            <span style="display:inline-block; background:#1e293b; color:#94a3b8;
                         padding:0.35rem 0.85rem; border-radius:999px;
                         font-size:0.8rem; font-weight:600;">⚪ Resultat zero</span>
        @else
            <span style="display:inline-block; background:#450a0a; color:#f87171;
                         padding:0.35rem 0.85rem; border-radius:999px;
                         font-size:0.8rem; font-weight:600;">❌ Resultat negatiu</span>
        @endif
    </div>
</div>
@endsection
```

Aquí he fet servir `@if`, `@elseif` i `@else` per canviar el color del número. Si el resultat és més gran de 0 poso el color verd, si és 0 el poso gris i si és negatiu el poso vermell. Ho he aplicat al `style` del `span` directament. A sota també he afegit una etiqueta que diu si és positiu, zero o negatiu, amb el mateix `@if`.

---

### `app/Http/Controllers/ArticleController.php` — mètode `index()`

```php
public function index()
{
    $articles = [
        [
            'titol' => 'Introducció a Laravel',
            'autor' => 'Usman Kane',
            'data'  => '10/04/2026',
        ],
        [
            'titol' => 'Blade i Layouts: el motor de plantilles',
            'autor' => 'Ada Lovelace',
            'data'  => '11/04/2026',
        ],
        [
            'titol' => 'Eloquent ORM: models i relacions',
            'autor' => 'Alan Turing',
            'data'  => '12/04/2026',
        ],
        [
            'titol' => 'API REST amb Laravel',
            'autor' => 'Grace Hopper',
            'data'  => '13/04/2026',
        ],
    ];

    return view('articles.index', compact('articles'));
}
```

He creat un array amb 4 articles inventats, cadascun amb `titol`, `autor` i `data`. Després el passo a la vista amb `compact()`.

---

### `resources/views/articles/index.blade.php`

```blade
@extends('layouts.app')

@section('titol', 'Llistat d\'Articles')

@section('contingut')
<div>
    <h1 style="font-size:1.5rem; font-weight:700; color:#818cf8; margin-bottom:1.5rem;">
        📰 Articles
    </h1>

    @forelse($articles as $article)
        <div style="background: #1a1d2e; border: 1px solid #2d3152; border-radius: 10px;
                    padding: 1.25rem 1.5rem; margin-bottom: 1rem; transition: border-color 0.2s;">
            <strong style="font-size:1.1rem; color:#e2e8f0; display:block; margin-bottom:0.4rem;">
                {{ $article['titol'] }}
            </strong>
            <span style="color:#94a3b8; font-size:0.85rem;">
                ✍️ {{ $article['autor'] }} &nbsp;·&nbsp; 📅 {{ $article['data'] }}
            </span>
        </div>
    @empty
        <div style="background: #1a1d2e; border: 1px dashed #2d3152; border-radius: 10px;
                    padding: 2rem; text-align: center; color: #475569;">
            <p style="font-size:1rem;">Actualment no hi ha articles disponibles.</p>
        </div>
    @endforelse
</div>
@endsection
```

He fet servir `@forelse` en comptes de `@foreach` perquè permet afegir el `@empty` directament. Quan l'array té articles en mostra un per un amb el títol en negreta i l'autor i data a sota. Si l'array fos buit mostraria el missatge "Actualment no hi ha articles disponibles." que demana la pràctica.

---

## Fitxers que he creat o modificat

| Fitxer | Tasca |
|--------|-------|
| `routes/web.php` | Tasca 5 — afegit `->name()` a totes les rutes |
| `resources/views/layouts/app.blade.php` | Tasca 1 — layout base |
| `app/Http/Controllers/DadesController.php` | Tasca 2 — retorna vista en comptes de l'array |
| `resources/views/usuari/perfil.blade.php` | Tasca 2 — vista del perfil |
| `app/Http/Controllers/CalculadoraController.php` | Tasca 3 — retorna vista amb el resultat |
| `resources/views/calculadora/resultat.blade.php` | Tasca 3 — vista amb els condicionals de color |
| `app/Http/Controllers/ArticleController.php` | Tasca 4 — array d'articles i retorna vista |
| `resources/views/articles/index.blade.php` | Tasca 4 — vista amb @forelse |
