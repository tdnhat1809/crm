<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TotalFee extends Model
{
    protected $table = 'total_fees';

    protected $fillable = [
        'day',
        'content',
        'money',
        'type_fee_id',
        'atm_id'
    ];

    public function typeFee()
    {
        return $this->belongsTo(TypeFee::class, 'type_fee_id');
    }

    public function atm()
    {
        return $this->belongsTo(Atm::class, 'atm_id');
    }
}
