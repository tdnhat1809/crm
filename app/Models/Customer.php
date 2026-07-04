<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'fullname',
        'phone',
        'address',
        'source',
        'classify',
        'product_sale',
        'scale',
        'care_customer_id',
        'information',
        'potential',
        'note'
    ];

    public function careUser()
    {
        return $this->belongsTo(User::class, 'care_customer_id');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'customer_id');
    }
}
