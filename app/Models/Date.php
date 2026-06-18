<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Date extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function sponsorTimetable()
    {
        return $this->hasMany(SponsorTimetable::class);
    }
}
