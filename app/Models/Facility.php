<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $table = 'facilities';

    protected $fillable = [
        'name',
        'number',
        'description',
        'status',
        'position',
        'need_user_id',
        'manager_user_id',
        'day',
        'note'
    ];

    public function needUser()
    {
        return $this->belongsTo(User::class, 'need_user_id');
    }

    public function managerUser()
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }
}
