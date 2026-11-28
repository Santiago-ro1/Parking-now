<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as AuthenticatableS;
use Override;

class Cuenta extends AuthenticatableS
{
    protected $table = 'cuenta';
    protected $primaryKey = 'id_cuenta';
    public $timestamps = false;

    protected $fillable = [
        'correo_electronico',
        'contrasena'
    ];

    protected $hidden = [
        'contrasena'
    ];

    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed', // <-- ¡Esto encripta la contraseña automáticamente!
        ];
    }

    #[Override]
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'id_cuenta', 'id_cuenta');
    }
}
