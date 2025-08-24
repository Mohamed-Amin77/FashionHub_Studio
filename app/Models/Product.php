<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'size', 'color', 'price', 'image', 'description',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withPivot(['size', 'color', 'quantity', 'unit_price', 'line_total'])
            ->withTimestamps();
    }
}
