<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    protected $fillable = [
        'shipment_id',
        'item_name',
        'description',
        'quantity',
        'unit_price',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
