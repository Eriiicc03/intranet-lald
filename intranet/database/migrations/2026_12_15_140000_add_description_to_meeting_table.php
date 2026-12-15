<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade la descripción de la trobada de familias (meeting).
     */
    public function up(): void
    {
        Schema::table('meeting', function (Blueprint $table) {
            $table->text('description')->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('meeting', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
