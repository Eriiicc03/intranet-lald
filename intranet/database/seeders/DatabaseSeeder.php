<?php

namespace Database\Seeders;

use App\Models\Administrator;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos mínimos para poder usar la intranet: php artisan db:seed
     *
     * - Un administrador para poder entrar la primera vez
     *   (usuario "admin", contraseña la de ADMIN_PASSWORD en el .env o "lald1234").
     *   ¡Cambiad la contraseña después de entrar!
     * - Los tres servicios que pueden pedir las familias.
     *
     * firstOrCreate no duplica nada si ya existe, así que se puede ejecutar varias veces.
     */
    public function run(): void
    {
        Administrator::firstOrCreate(
            ['user' => 'admin'],
            ['password' => env('ADMIN_PASSWORD', 'lald1234')]
        );

        foreach (array_keys(Service::TYPES) as $type) {
            Service::firstOrCreate(['type' => $type]);
        }
    }
}
