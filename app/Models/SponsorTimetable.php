<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SponsorTimetable extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function date()
    {
        return $this->belongsTo(Date::class);
    }
}
