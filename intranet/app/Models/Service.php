<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['type'])]
class Service extends Model
{
    protected $table = 'service';

    // Servicios que pueden pedir las familias: valor que se guarda => texto que se ve
    public const TYPES = [
        'psychological_support' => 'Soporte psicológico',
        'social_support' => 'Soporte social',
        'clinical_advice' => 'Asesoramiento clínico',
    ];

    protected $primaryKey = 'id_service';

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class, 'id_service', 'id_service');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}