<?php

namespace App\Notifications;

use App\Models\ShipmentException;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentExceptionStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ShipmentException $exception,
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
        return [
            'type' => 'shipment_exception_status_updated',

            'title' => 'Shipment Exception Status Updated',

            'message' => 'Exception ' .
                $this->exception->exception_type .
                ' for shipment ' .
                $this->exception->shipment->tracking_number .
                ' changed from ' .
                $this->oldStatus .
                ' to ' .
                $this->newStatus . '.',

            'shipment_id' => $this->exception->shipment_id,

            'tracking_number' =>
                $this->exception->shipment->tracking_number,

            'exception_id' => $this->exception->id,

            'exception_type' => $this->exception->exception_type,

            'severity' => $this->exception->severity,

            'description' => $this->exception->description,

            'old_status' => $this->oldStatus,

            'new_status' => $this->newStatus,
        ];
    }
}
