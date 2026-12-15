<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade el título de la presentación.
     * Es nullable para que las presentaciones que ya existen no den error;
     * en el formulario es obligatorio.
     */
    public function up(): void
    {
        Schema::table('presentation', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id_pres');
        });
    }

    public function down(): void
    {
        Schema::table('presentation', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
