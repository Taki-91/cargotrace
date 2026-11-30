<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'DHL Express',
                'code' => 'DHL',
                'contact_email' => 'support@dhl.com',
                'phone' => '+18002255345',
                'website' => 'https://www.dhl.com',
                'service_type' => 'International Express',
                'is_active' => true,
            ],
            [
                'name' => 'FedEx',
                'code' => 'FDX',
                'contact_email' => 'support@fedex.com',
                'phone' => '+18004633339',
                'website' => 'https://www.fedex.com',
                'service_type' => 'International Shipping',
                'is_active' => true,
            ],
            [
                'name' => 'JNE Express',
                'code' => 'JNE',
                'contact_email' => 'customercare@jne.co.id',
                'phone' => '02129278888',
                'website' => 'https://www.jne.co.id',
                'service_type' => 'Domestic Shipping',
                'is_active' => true,
            ],
            [
                'name' => 'UPS',
                'code' => 'UPS',
                'contact_email' => 'support@ups.com',
                'phone' => '+18007425877',
                'website' => 'https://www.ups.com',
                'service_type' => 'International Shipping',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }
    }
}
