<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Service extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // public function types()
    // {
    //     return $this->hasMany(Type::class);
    // }
    public function type()
    {
        return $this->belongsTo(Type::class);
    }
    public function order()
    {
        return $this->hasMany(Order::class);
    }
}
