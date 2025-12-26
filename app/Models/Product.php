<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'price', 'imageUrl', 'rating', 'isPowered', 'category', 'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',      
        'rating' => 'decimal:1',     
        'isPowered' => 'boolean',    
    ];
    
    public function getPriceAttribute($value)
    {
        return number_format($value, 2, '.', ',');  // Return price as a string formatted as currency
    }

    public function setPriceAttribute($value)
    {
        $this->attributes['price'] = number_format((float)$value, 2, '.', '');  
    }

    public function getRatingAttribute($value)
    {
        return number_format($value, 1);  
    }

    public function setRatingAttribute($value)
    {
        $this->attributes['rating'] = round($value, 1);  
    }

    
}
