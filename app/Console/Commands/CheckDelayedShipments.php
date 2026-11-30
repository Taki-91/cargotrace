<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Shipment;
use App\Models\User;
use App\Notifications\ShipmentDelayedNotification;

class CheckDelayedShipments extends Command
{
    protected $signature = 'shipments:check-delayed';

    protected $description = 'Check delayed shipments and send notifications to their owners';

    public function handle(): int
    {
        $shipments = Shipment::whereNotNull('estimated_delivery_at')
            ->where('estimated_delivery_at', '<', now())
            ->where('status', '!=', 'DELIVERED')
            ->get();

        $notificationCount = 0;

        foreach ($shipments as $shipment) {

            $user = User::find($shipment->user_id);

            if (!$user) {
                continue;
            }

            $alreadyNotified = $user->notifications()
                ->where('data->type', 'shipment_delayed')
                ->where('data->shipment_id', $shipment->id)
                ->exists();

            if ($alreadyNotified) {
                continue;
            }

            $user->notify(
                new ShipmentDelayedNotification($shipment)
            );

            $notificationCount++;
        }

        $this->info('Delayed shipments checked: ' . $shipments->count());

        $this->info('Notifications sent: ' . $notificationCount);

        return self::SUCCESS;
    }
}
