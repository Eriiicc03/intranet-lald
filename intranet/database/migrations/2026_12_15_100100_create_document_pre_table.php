<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Documentos de una presentación médica (PDF de la presentación,
     * acta, orden del día u otros). Funciona igual que photo_pre:
     * cada fila es un archivo guardado en storage/app/public.
     */
    public function up(): void
    {
        Schema::create('document_pre', function (Blueprint $table) {
            $table->id('id_doc');
            $table->foreignId('id_pres')
                ->constrained('presentation', 'id_pres')
                ->cascadeOnDelete();
            // Tipo elegido en el desplegable: presentation, minutes, agenda u other
            $table->string('type');
            // Nombre original del archivo, para enseñarlo en la lista
            $table->string('name');
            $table->string('path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_pre');
    }
};
