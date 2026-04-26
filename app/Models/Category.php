<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';

    protected $fillable = [
        'name'
    ];

    // ✅ Relasi: 1 Category punya banyak Product
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}