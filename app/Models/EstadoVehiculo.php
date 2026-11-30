<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoVehiculo extends Model
{
    protected $table = 'estado_vehiculo';
    protected $primaryKey = 'id_estado';
    public $timestamps = false;

    protected $fillable = [
        'estado'
    ];

    public function Vehiculo()
    {
        return $this->hasMany(Vehiculo::class);
    }
}
