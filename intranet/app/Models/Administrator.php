<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['user', 'password'])]
#[Hidden(['password'])]
// Extiende de Authenticatable (en vez de Model) para poder iniciar sesión con él
class Administrator extends Authenticatable
{
    protected $table = 'administrator';

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
