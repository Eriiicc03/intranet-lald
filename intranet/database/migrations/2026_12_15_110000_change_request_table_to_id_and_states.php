<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Antes la clave primaria era (user_id, id_service), así una familia
     * solo podía pedir UNA vez cada servicio. Ahora cada solicitud tiene su id
     * y una familia puede pedir el mismo servicio varias veces.
     *
     * También cambiamos los estados a los del documento:
     * pending (Pendiente), processed (Tramitada al profesional), closed (Cerrada).
     */
    public function up(): void
    {
        // 1. Índice propio para user_id. La clave foránea usaba la clave primaria
        //    como índice y MySQL no deja borrarla si no tiene otro.
        Schema::table('request', function (Blueprint $table) {
            $table->index('user_id');
        });

        // 2. Quitamos la clave primaria doble
        Schema::table('request', function (Blueprint $table) {
            $table->dropPrimary();
        });

        // 3. Nueva clave primaria autoincremental, como primera columna
        Schema::table('request', function (Blueprint $table) {
            $table->id()->first();
        });

        // 4. El estado pasa de enum a texto para poder usar los nuevos valores
        Schema::table('request', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->change();
        });

        // 5. Pasamos los estados antiguos a los nuevos
        DB::table('request')->where('status', 'accepted')->update(['status' => 'processed']);
        DB::table('request')->where('status', 'rejected')->update(['status' => 'closed']);
    }

    public function down(): void
    {
        DB::table('request')->where('status', 'processed')->update(['status' => 'accepted']);
        DB::table('request')->where('status', 'closed')->update(['status' => 'rejected']);

        Schema::table('request', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending')->change();
            $table->dropColumn('id');
        });

        Schema::table('request', function (Blueprint $table) {
            $table->primary(['user_id', 'id_service']);
            $table->dropIndex(['user_id']);
        });
    }
};
