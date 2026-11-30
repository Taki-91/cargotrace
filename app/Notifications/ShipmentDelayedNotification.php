<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentDelayedNotification extends Notification
{
    use Queueable;

    public function __construct(public Shipment $shipment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'shipment_delayed',
            'title' => 'Shipment Delayed',
            'message' => 'Shipment ' . $this->shipment->tracking_number . ' has passed its estimated delivery time.',
            'shipment_id' => $this->shipment->id,
            'tracking_number' => $this->shipment->tracking_number,
            'status' => $this->shipment->status,
            'estimated_delivery_at' => $this->shipment->estimated_delivery_at,
        ];
    }
}
