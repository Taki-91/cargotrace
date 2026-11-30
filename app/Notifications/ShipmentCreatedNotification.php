<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Shipment $shipment
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'shipment_created',
            'title' => 'New Shipment Created',
            'message' => 'A new shipment has been created with tracking number ' .
                $this->shipment->tracking_number . '.',
            'shipment_id' => $this->shipment->id,
            'tracking_number' => $this->shipment->tracking_number,
        ];
    }
}
