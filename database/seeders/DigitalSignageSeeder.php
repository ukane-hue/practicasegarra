<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DigitalSignageSeeder extends Seeder
{
    /**
     * Seed de pantalles, diapositives i usuari admin.
     */
    public function run(): void
    {
        // Crear usuari admin
        DB::table('users')->insertOrIgnore([
            'name' => 'Administrador',
            'email' => 'admin@edificih.cat',
            'password' => Hash::make('admin'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Pantalles
        $pantallaVestibul = DB::table('pantalles')->insertGetId([
            'nom' => 'Vestíbul Principal',
            'ubicacio' => 'Planta Baixa - Entrada',
            'descripcio' => 'Pantalla principal del vestíbul de l\'Edifici H, visible per a tots els visitants.',
            'activa' => true,
            'bloquejada' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pantallaPassadis = DB::table('pantalles')->insertGetId([
            'nom' => 'Passadís 1er Pis',
            'ubicacio' => '1er Pis - Passadís Central',
            'descripcio' => 'Pantalla informativa al passadís del primer pis.',
            'activa' => true,
            'bloquejada' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pantallaCafeteria = DB::table('pantalles')->insertGetId([
            'nom' => 'Cafeteria',
            'ubicacio' => 'Planta Baixa - Cafeteria',
            'descripcio' => 'Pantalla de la cafeteria amb menú i informació.',
            'activa' => true,
            'bloquejada' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Diapositives per al Vestíbul
        DB::table('diapositives')->insert([
            [
                'pantalla_id' => $pantallaVestibul,
                'titol' => 'Benvinguts a l\'Edifici H',
                'contingut' => '<h1>Benvinguts!</h1><p>Institut de l\'Educació Secundària - Edifici H</p><p>Horari d\'atenció: Dilluns a Divendres, 8:00 - 20:00</p>',
                'imatge_url' => 'https://images.unsplash.com/photo-1562774053-701939374585?w=1920&q=80',
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 1,
                'duracio' => 8,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pantalla_id' => $pantallaVestibul,
                'titol' => 'Calendari Acadèmic',
                'contingut' => '<h2>Dates Importants</h2><ul><li>📅 Exàmens finals: 15-20 Juny</li><li>📅 Lliurament projectes: 10 Juny</li><li>📅 Graduació: 25 Juny</li></ul>',
                'imatge_url' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=1920&q=80',
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 2,
                'duracio' => 10,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pantalla_id' => $pantallaVestibul,
                'titol' => 'Últimes Notícies de l\'IES Mollerussa',
                'contingut' => '<h2>📰 Notícies del Centre</h2><p>Carregant les últimes novetats...</p>',
                'imatge_url' => null,
                'tipus' => 'api',
                'font_url' => 'https://agora.xtec.cat/ies-mollerussa/wp-json/wp/v2/posts?per_page=5&_embed',
                'ordre' => 3,
                'duracio' => 15,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Diapositives per al Passadís
        DB::table('diapositives')->insert([
            [
                'pantalla_id' => $pantallaPassadis,
                'titol' => 'Horaris de Classe',
                'contingut' => '<h2>📚 Horari Setmanal</h2><table><tr><th>Hora</th><th>Dilluns</th><th>Dimarts</th></tr><tr><td>8:00-9:00</td><td>M7 - Desenvolupament Web</td><td>M8 - Bases de Dades</td></tr><tr><td>9:00-10:00</td><td>M7 - Desenvolupament Web</td><td>M6 - Interfícies</td></tr></table>',
                'imatge_url' => null,
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 1,
                'duracio' => 15,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pantalla_id' => $pantallaPassadis,
                'titol' => 'Activitats Extraescolars',
                'contingut' => '<h2>🎯 Activitats</h2><ul><li>🏀 Bàsquet - Dimarts i Dijous 17:00</li><li>🎨 Taller d\'Art - Dimecres 16:00</li><li>💻 Club de Programació - Divendres 15:00</li></ul>',
                'imatge_url' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=1920&q=80',
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 2,
                'duracio' => 10,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Diapositives per a la Cafeteria
        DB::table('diapositives')->insert([
            [
                'pantalla_id' => $pantallaCafeteria,
                'titol' => 'Menú del Dia',
                'contingut' => '<h2>🍽️ Menú del Dia - 8,50€</h2><h3>Primer Plat</h3><p>Amanida mediterrània / Sopa de verdures</p><h3>Segon Plat</h3><p>Pollastre al forn / Filet de lluç</p><h3>Postres</h3><p>Fruita del temps / Iogurt</p>',
                'imatge_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1920&q=80',
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 1,
                'duracio' => 12,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pantalla_id' => $pantallaCafeteria,
                'titol' => 'Promocions Cafeteria',
                'contingut' => '<h2>☕ Ofertes Especials</h2><ul><li>Cafè + Entrepà: 3,50€</li><li>Menú complet estudiant: 6,50€</li><li>Beguda gran: 2,00€</li></ul><p><strong>Wi-Fi Gratuït</strong> per a clients!</p>',
                'imatge_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=1920&q=80',
                'tipus' => 'manual',
                'font_url' => null,
                'ordre' => 2,
                'duracio' => 8,
                'activa' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
