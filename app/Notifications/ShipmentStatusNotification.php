<?php

namespace App\Notifications;

use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Shipment $shipment,
        public string $oldStatus,
        public string $newStatus
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isDelivered = $this->newStatus === 'DELIVERED';

        return [
            'type' => $isDelivered
                ? 'shipment_delivered'
                : 'shipment_status_updated',

            'title' => $isDelivered
                ? 'Shipment Delivered Successfully'
                : 'Shipment Status Updated',

            'message' => $isDelivered
                ? 'Shipment ' . $this->shipment->tracking_number .
                    ' has been successfully delivered.'
                : 'Shipment ' . $this->shipment->tracking_number .
                    ' changed from ' . $this->oldStatus .
                    ' to ' . $this->newStatus . '.',

            'shipment_id' => $this->shipment->id,
            'tracking_number' => $this->shipment->tracking_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}
