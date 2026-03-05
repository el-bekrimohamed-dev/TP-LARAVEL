<?php
namespace App\Models; // [cite: 91]
use Illuminate\Database\Eloquent\Model; // [cite: 92]

class Product extends Model { // [cite: 93]
    protected $fillable = [ // [cite: 95]
        'name', // [cite: 96]
        'description', // [cite: 97]
        'price', // [cite: 98]
        'stock', // [cite: 99]
        'category', // [cite: 100]
    ];
}