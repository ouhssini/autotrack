<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleFactory> */
    use HasFactory;


    protected $fillable = [
        'category_id',
        'plate_number',
        'brand',
        'model',
        'year',
        'owner_name',
        'owner_phone'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function papers()
    {
        return $this->hasMany(Paper::class);
    }
}
