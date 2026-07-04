<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sell extends Model
{
    protected $table = 'sells';

    protected $fillable = [
        'shipment_id',
        'status',
        'name',
        'shipment_revenue',
        'profit',
        'storage'
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function sellProducts()
    {
        return $this->hasMany(SellProduct::class, 'sell_id');
    }
}
