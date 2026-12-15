<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_pres', 'type', 'name', 'path'])]
class DocumentPre extends Model
{
    protected $table = 'document_pre';

    protected $primaryKey = 'id_doc';

    // Tipos del desplegable: clave que se guarda => texto que se ve.
    // Se usa en el formulario (select) y en la validación (in:...).
    public const TYPES = [
        'presentation' => 'Presentación (PDF)',
        'minutes' => 'Acta',
        'agenda' => 'Orden del día',
        'other' => 'Otro',
    ];

    public function presentation(): BelongsTo
    {
        return $this->belongsTo(Presentation::class, 'id_pres', 'id_pres');
    }

    // $document->type_label devuelve el texto del tipo ("Acta", "Orden del día"...)
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
