<?php

namespace App\Notifications;

use App\Models\ShipmentException;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentExceptionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ShipmentException $exception
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $shipment = $this->exception->shipment;

        return [
            'type' => 'shipment_exception',
            'title' => 'Shipment Exception Reported',
            'message' => 'A new ' . $this->exception->severity .
                ' severity exception was reported for shipment ' .
                $shipment->tracking_number . '.',
            'shipment_id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'exception_type' => $this->exception->exception_type,
            'severity' => $this->exception->severity,
            'description' => $this->exception->description,
        ];
    }
}
