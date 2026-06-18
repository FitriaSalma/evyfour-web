<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsorship extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
