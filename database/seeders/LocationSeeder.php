<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [

            // INDONESIA
            [
                'name' => 'Soekarno-Hatta International Airport',
                'city' => 'Tangerang',
                'state' => 'Banten',
                'country' => 'Indonesia',
                'postal_code' => '19120',
                'latitude' => -6.1256,
                'longitude' => 106.6559,
                'address' => 'Soekarno-Hatta International Airport, Tangerang',
            ],
            [
                'name' => 'Kualanamu International Airport',
                'city' => 'Deli Serdang',
                'state' => 'North Sumatra',
                'country' => 'Indonesia',
                'postal_code' => '20552',
                'latitude' => 3.6422,
                'longitude' => 98.8853,
                'address' => 'Kualanamu International Airport, Deli Serdang',
            ],
            [
                'name' => 'Juanda International Airport',
                'city' => 'Sidoarjo',
                'state' => 'East Java',
                'country' => 'Indonesia',
                'postal_code' => '61253',
                'latitude' => -7.3798,
                'longitude' => 112.7870,
                'address' => 'Juanda International Airport, Sidoarjo',
            ],
            [
                'name' => 'Lhokseumawe Distribution Center',
                'city' => 'Lhokseumawe',
                'state' => 'Aceh',
                'country' => 'Indonesia',
                'postal_code' => '24300',
                'latitude' => 5.1801,
                'longitude' => 97.1507,
                'address' => 'Lhokseumawe, Aceh, Indonesia',
            ],

            // SOUTHEAST ASIA
            [
                'name' => 'Changi Airport',
                'city' => 'Singapore',
                'state' => null,
                'country' => 'Singapore',
                'postal_code' => '819643',
                'latitude' => 1.3644,
                'longitude' => 103.9915,
                'address' => 'Singapore Changi Airport, Singapore',
            ],
            [
                'name' => 'Kuala Lumpur International Airport',
                'city' => 'Sepang',
                'state' => 'Selangor',
                'country' => 'Malaysia',
                'postal_code' => '64000',
                'latitude' => 2.7456,
                'longitude' => 101.7072,
                'address' => 'Kuala Lumpur International Airport, Sepang',
            ],
            [
                'name' => 'Suvarnabhumi Airport',
                'city' => 'Bang Phli',
                'state' => 'Samut Prakan',
                'country' => 'Thailand',
                'postal_code' => null,
                'latitude' => 13.6900,
                'longitude' => 100.7501,
                'address' => 'Suvarnabhumi Airport, Thailand',
            ],

            // EAST ASIA
            [
                'name' => 'Hong Kong International Airport',
                'city' => 'Hong Kong',
                'state' => null,
                'country' => 'China',
                'postal_code' => null,
                'latitude' => 22.3080,
                'longitude' => 113.9185,
                'address' => 'Hong Kong International Airport, Hong Kong',
            ],
            [
                'name' => 'Incheon International Airport',
                'city' => 'Incheon',
                'state' => null,
                'country' => 'South Korea',
                'postal_code' => null,
                'latitude' => 37.4602,
                'longitude' => 126.4407,
                'address' => 'Incheon International Airport, South Korea',
            ],
            [
                'name' => 'Haneda Airport',
                'city' => 'Tokyo',
                'state' => 'Tokyo',
                'country' => 'Japan',
                'postal_code' => null,
                'latitude' => 35.5494,
                'longitude' => 139.7798,
                'address' => 'Haneda Airport, Tokyo, Japan',
            ],
            [
                'name' => 'Shanghai Pudong International Airport',
                'city' => 'Shanghai',
                'state' => 'Shanghai',
                'country' => 'China',
                'postal_code' => null,
                'latitude' => 31.1443,
                'longitude' => 121.8083,
                'address' => 'Shanghai Pudong International Airport, China',
            ],

            // MIDDLE EAST
            [
                'name' => 'Dubai International Airport',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'country' => 'United Arab Emirates',
                'postal_code' => null,
                'latitude' => 25.2532,
                'longitude' => 55.3657,
                'address' => 'Dubai International Airport, Dubai, UAE',
            ],
            [
                'name' => 'Hamad International Airport',
                'city' => 'Doha',
                'state' => 'Doha',
                'country' => 'Qatar',
                'postal_code' => null,
                'latitude' => 25.2731,
                'longitude' => 51.6081,
                'address' => 'Hamad International Airport, Doha, Qatar',
            ],

            // EUROPE
            [
                'name' => 'London Heathrow Airport',
                'city' => 'London',
                'state' => 'England',
                'country' => 'United Kingdom',
                'postal_code' => null,
                'latitude' => 51.4700,
                'longitude' => -0.4543,
                'address' => 'Heathrow Airport, London, United Kingdom',
            ],
            [
                'name' => 'Amsterdam Schiphol Airport',
                'city' => 'Amsterdam',
                'state' => 'North Holland',
                'country' => 'Netherlands',
                'postal_code' => null,
                'latitude' => 52.3105,
                'longitude' => 4.7683,
                'address' => 'Schiphol Airport, Amsterdam, Netherlands',
            ],
            [
                'name' => 'Frankfurt Airport',
                'city' => 'Frankfurt',
                'state' => 'Hesse',
                'country' => 'Germany',
                'postal_code' => null,
                'latitude' => 50.0379,
                'longitude' => 8.5622,
                'address' => 'Frankfurt Airport, Germany',
            ],
            [
                'name' => 'Berlin Brandenburg Airport',
                'city' => 'Berlin',
                'state' => 'Berlin',
                'country' => 'Germany',
                'postal_code' => null,
                'latitude' => 52.3667,
                'longitude' => 13.5033,
                'address' => 'Berlin Brandenburg Airport, Germany',
            ],

            // RUSSIA
            [
                'name' => 'Sheremetyevo International Airport',
                'city' => 'Moscow',
                'state' => 'Moscow Oblast',
                'country' => 'Russia',
                'postal_code' => null,
                'latitude' => 55.9726,
                'longitude' => 37.4146,
                'address' => 'Sheremetyevo International Airport, Moscow, Russia',
            ],
            [
                'name' => 'Pulkovo Airport',
                'city' => 'Saint Petersburg',
                'state' => 'Saint Petersburg',
                'country' => 'Russia',
                'postal_code' => null,
                'latitude' => 59.8003,
                'longitude' => 30.2625,
                'address' => 'Pulkovo Airport, Saint Petersburg, Russia',
            ],

            // NORTH AMERICA
            [
                'name' => 'John F. Kennedy International Airport',
                'city' => 'New York',
                'state' => 'New York',
                'country' => 'United States',
                'postal_code' => null,
                'latitude' => 40.6413,
                'longitude' => -73.7781,
                'address' => 'JFK Airport, New York, United States',
            ],
            [
                'name' => 'Los Angeles International Airport',
                'city' => 'Los Angeles',
                'state' => 'California',
                'country' => 'United States',
                'postal_code' => null,
                'latitude' => 33.9416,
                'longitude' => -118.4085,
                'address' => 'LAX Airport, Los Angeles, United States',
            ],

            // OCEANIA
            [
                'name' => 'Sydney Kingsford Smith Airport',
                'city' => 'Sydney',
                'state' => 'New South Wales',
                'country' => 'Australia',
                'postal_code' => null,
                'latitude' => -33.9399,
                'longitude' => 151.1753,
                'address' => 'Sydney Airport, Sydney, Australia',
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                [
                    'name' => $location['name'],
                    'city' => $location['city'],
                ],
                $location
            );
        }
    }
}
