<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'stock', 'category', 'image_url', 'is_active'];
    protected $hidden = ['category'];
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
}
