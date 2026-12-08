<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'tracking_number',
        'user_id',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'status',
        'shipping_cost',
        'currency_code',
        'weight',
        'estimated_delivery_at',
        'actual_delivery_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'weight' => 'decimal:2',
            'estimated_delivery_at' => 'datetime',
            'actual_delivery_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }

    public function originLocation()
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destinationLocation()
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents()
    {
        return $this->hasMany(TrackingEvent::class)->orderByDesc('event_time');
    }

    public function exceptions()
    {
        return $this->hasMany(ShipmentException::class);
    }
}
