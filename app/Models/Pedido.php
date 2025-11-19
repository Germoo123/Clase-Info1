<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable =['Pedido','Cliente','Fecha','Total','Estado'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    //Relacion N:M(util para consutar/reportes)
    public function productos()
    {
        return $this->belongsToMany(Producto::class,'Pedido')
        ->withPivot(['cantidad'])
        ->withTimestamps();
    }    




}
