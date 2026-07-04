<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{
    protected $table = 'recruitments';

    protected $fillable = [
        'part_id',
        'position_id',
        'number',
        'prioritize',
        'deadline',
        'user_id',
        'social',
        'result',
        'status',
        'obstacle',
        'solution'
    ];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function candidates()
    {
        return $this->hasMany(ListRecruitment::class, 'recruitment_id');
    }
}
