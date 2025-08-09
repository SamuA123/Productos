<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorias extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Productos::class);
    }
}
