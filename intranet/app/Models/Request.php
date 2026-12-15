<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'id_service', 'status', 'observations'])]
class Request extends Model
{
    protected $table = 'request';

    // Estados de una solicitud: valor que se guarda => texto que se ve
    public const STATUSES = [
        'pending' => 'Pendiente',
        'processed' => 'Tramitada al profesional',
        'closed' => 'Cerrada',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'user_id', 'user_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }

    // $req->status_label devuelve el texto del estado
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
