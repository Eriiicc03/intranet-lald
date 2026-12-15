<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'author', 'year', 'url', 'journal'])]
class Publication extends Model
{
    protected $table = 'publication';

    protected $primaryKey = 'id_pub';

    /**
     * Filtros del listado (los usan el administrador y el médico).
     * Se llama así: Publication::filtrar($request->all())->get()
     * Cada filtro solo se aplica si viene relleno.
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        // Texto libre: busca en el título, el investigador y la revista
        if (!empty($filtros['q'])) {
            $texto = '%' . $filtros['q'] . '%';
            $query->where(function ($q) use ($texto) {
                $q->where('title', 'like', $texto)
                    ->orWhere('author', 'like', $texto)
                    ->orWhere('journal', 'like', $texto);
            });
        }

        if (!empty($filtros['year'])) {
            $query->where('year', $filtros['year']);
        }

        if (!empty($filtros['journal'])) {
            $query->where('journal', $filtros['journal']);
        }

        // Las más recientes primero
        return $query->orderByDesc('year')->orderBy('title');
    }
}
