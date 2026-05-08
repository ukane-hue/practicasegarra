<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DadesController;
use App\Http\Controllers\CalculadoraController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\LlibreController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PantallaController;
use App\Http\Controllers\Admin\DiapositivaController;
use App\Http\Middleware\VerificaEdat;

// Inici
Route::get('/', function () {
    return view('welcome');
})->name('inici');

// Perfil
Route::get('/usuari/perfil', [DadesController::class, 'perfil'])->name('usuari.perfil');

// Ping
Route::get('/ping', [DadesController::class, 'ping'])->name('ping');

// Calculadora - pàgina d'inici amb formulari senzill
Route::get('/calculadora', function () {
    return redirect()->route('calcula', ['tipus' => 'suma', 'a' => 0, 'b' => 0]);
})->name('calculadora');

Route::get('/calcula/{tipus}/{a}/{b}', [CalculadoraController::class, 'operar'])->name('calcula');

// Zona VIP
Route::get('/zona-vip', function () {
    return "Benvingut a la zona VIP, tens permís per estar aquí!";
})->middleware(VerificaEdat::class)->name('zona.vip');

// Articles (accés públic per a l'índex de la pràctica)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// Admin (resource + middleware)
Route::group(['prefix' => 'admin', 'middleware' => VerificaEdat::class], function () {
    Route::resource('articles', ArticleController::class);
});

// Llibres (Eloquent)
Route::get('/llibres', [LlibreController::class, 'index']);
Route::get('/llibres/disponibles', [LlibreController::class, 'disponibles']);
Route::get('/llibres/ordenats/any', [LlibreController::class, 'ordenats']);
Route::get('/llibres/crear/prova', [LlibreController::class, 'store']);
Route::get('/llibres/actualitzar/{id}', [LlibreController::class, 'update']);
Route::get('/llibres/eliminar/{id}', [LlibreController::class, 'destroy']);
Route::get('/llibres/{id}', [LlibreController::class, 'show']);

// =====================================================
// DIGITAL SIGNAGE - ADMIN PANEL
// =====================================================

// Autenticació
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Panel d'administració (protegit amb middleware)
Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pantalles CRUD
    Route::get('/pantalles', [PantallaController::class, 'index'])->name('pantalles.index');
    Route::get('/pantalles/create', [PantallaController::class, 'create'])->name('pantalles.create');
    Route::post('/pantalles', [PantallaController::class, 'store'])->name('pantalles.store');
    Route::get('/pantalles/{id}/edit', [PantallaController::class, 'edit'])->name('pantalles.edit');
    Route::put('/pantalles/{id}', [PantallaController::class, 'update'])->name('pantalles.update');
    Route::delete('/pantalles/{id}', [PantallaController::class, 'destroy'])->name('pantalles.destroy');
    Route::patch('/pantalles/{id}/toggle-bloqueig', [PantallaController::class, 'toggleBloqueig'])->name('pantalles.toggleBloqueig');
    Route::patch('/pantalles/{id}/toggle-activa', [PantallaController::class, 'toggleActiva'])->name('pantalles.toggleActiva');

    // Diapositives (nested under pantalles)
    Route::get('/pantalles/{pantallaId}/diapositives', [DiapositivaController::class, 'index'])->name('pantalles.diapositives.index');
    Route::get('/pantalles/{pantallaId}/diapositives/create', [DiapositivaController::class, 'create'])->name('pantalles.diapositives.create');
    Route::post('/pantalles/{pantallaId}/diapositives', [DiapositivaController::class, 'store'])->name('pantalles.diapositives.store');
    Route::get('/pantalles/{pantallaId}/diapositives/{id}/edit', [DiapositivaController::class, 'edit'])->name('pantalles.diapositives.edit');
    Route::put('/pantalles/{pantallaId}/diapositives/{id}', [DiapositivaController::class, 'update'])->name('pantalles.diapositives.update');
    Route::delete('/pantalles/{pantallaId}/diapositives/{id}', [DiapositivaController::class, 'destroy'])->name('pantalles.diapositives.destroy');
    Route::patch('/pantalles/{pantallaId}/diapositives/{id}/toggle-activa', [DiapositivaController::class, 'toggleActiva'])->name('pantalles.diapositives.toggleActiva');
    Route::patch('/pantalles/{pantallaId}/diapositives/{id}/toggle-fixada', [DiapositivaController::class, 'toggleFixada'])->name('pantalles.diapositives.toggleFixada');
});
