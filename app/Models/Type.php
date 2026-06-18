<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Type extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
    public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }
}
