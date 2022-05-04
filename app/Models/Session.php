<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'session',
        'date',
        'time',
        'mentor_profile_id',
        'link',
        'channel',
        'description',
    ];

    public function mentorProfile()
    {
        return $this->belongsTo(MentorProfile::class);
    }


    public function attendants()
    {
        return $this->hasMany(MyEvent::class);
    }
}
