<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// se implementa esta linea para poder hacer referencia a los factorys
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    // aqui se usa la variable para la mencion a los factory
    use HasFactory;
    protected $fillable = ['nombre', 'descripcion', 'precio', 'marca', 'stock'];
}
