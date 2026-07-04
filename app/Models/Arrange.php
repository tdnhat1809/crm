<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arrange extends Model
{
    protected $table = 'arranges';

    protected $fillable = [
        'day',
        'name_arrange',
        'name_customer',
        'address',
        'phone_customer',
        'sale_user_id',
        'part_id',
        'team_id',
        'user_id',
        'support_user_id',
        'type_arrange',
        'result',
        'reason_fail',
        'total_arrange'
    ];

    public function saleUser()
    {
        return $this->belongsTo(User::class, 'sale_user_id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function supportUser()
    {
        return $this->belongsTo(User::class, 'support_user_id');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'arrange_id');
    }
}
