<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    /**
     * الأعمدة اللي ينفع نعمل لها mass assignment
     */
    protected $fillable = [
        'name',
        'image',
        'status',
        'description',
    ];

    /**
     * الـ casts
     */
    protected $casts = [
        'status' => 'boolean', // لو عايزها 0/1
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

   
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
