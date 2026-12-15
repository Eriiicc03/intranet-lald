<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade el título de la publicación científica.
     * Nullable para no romper filas antiguas; en el formulario es obligatorio.
     */
    public function up(): void
    {
        Schema::table('publication', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id_pub');
        });
    }

    public function down(): void
    {
        Schema::table('publication', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
