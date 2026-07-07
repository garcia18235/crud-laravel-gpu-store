<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarjetaGrafica extends Model
{
    protected $fillable = [
         'marca',
         'modelo',
         'memoria',
         'precio',
         'stock',
         ];
}
