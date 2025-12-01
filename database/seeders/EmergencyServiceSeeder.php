<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmergencyServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $emergencyServices = [
            [
                'name' => 'Malaybalay General Hospital',
                'type' => 'hospital',
                'description' => 'General hospital providing emergency medical services',
                'phone' => '+63 88 813 2000',
                'address' => 'Fortich Street, Malaybalay City, Bukidnon',
                'latitude' => 8.1572,
                'longitude' => 125.1278,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Bukidnon Provincial Hospital',
                'type' => 'hospital',
                'description' => 'Provincial hospital serving Bukidnon residents',
                'phone' => '+63 88 813 3000',
                'address' => 'Malaybalay City, Bukidnon',
                'latitude' => 8.1542,
                'longitude' => 125.1292,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Valencia City Hospital',
                'type' => 'hospital',
                'description' => 'City hospital in Valencia providing emergency care',
                'phone' => '+63 88 828 1000',
                'address' => 'Poblacion, Valencia City, Bukidnon',
                'latitude' => 7.9064,
                'longitude' => 125.0948,
                'city' => 'Valencia',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Bukidnon Provincial Fire Station',
                'type' => 'fire_department',
                'description' => 'Fire department providing firefighting and rescue services',
                'phone' => '+63 88 813 4000',
                'address' => 'Malaybalay City, Bukidnon',
                'latitude' => 8.1545,
                'longitude' => 125.1285,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Valencia City Fire Station',
                'type' => 'fire_department',
                'description' => 'City fire station for Valencia area',
                'phone' => '+63 88 828 2000',
                'address' => 'Valencia City, Bukidnon',
                'latitude' => 7.9072,
                'longitude' => 125.0952,
                'city' => 'Valencia',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Malaybalay City Police Station',
                'type' => 'police',
                'description' => 'City police station for law enforcement and security',
                'phone' => '+63 88 813 5000',
                'address' => 'Malaybalay City, Bukidnon',
                'latitude' => 8.1550,
                'longitude' => 125.1270,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Valencia City Police Station',
                'type' => 'police',
                'description' => 'City police station providing security services',
                'phone' => '+63 88 828 3000',
                'address' => 'Poblacion, Valencia City, Bukidnon',
                'latitude' => 7.9068,
                'longitude' => 125.0942,
                'city' => 'Valencia',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Manolo Fortich Municipal Health Office',
                'type' => 'health_center',
                'description' => 'Municipal health office providing basic medical services',
                'phone' => '+63 88 813 6000',
                'address' => 'Poblacion, Manolo Fortich, Bukidnon',
                'latitude' => 8.3694,
                'longitude' => 124.8644,
                'city' => 'Manolo Fortich',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Hotline - Bukidnon',
                'type' => 'emergency_hotline',
                'description' => 'Provincial emergency hotline for immediate assistance',
                'phone' => '911',
                'address' => 'Malaybalay City, Bukidnon',
                'latitude' => 8.1542,
                'longitude' => 125.1292,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
            [
                'name' => 'Philippine Coast Guard - Bukidnon Station',
                'type' => 'coast_guard',
                'description' => 'Coast guard station for water-related emergencies',
                'phone' => '+63 88 813 7000',
                'address' => 'Malaybalay City, Bukidnon',
                'latitude' => 8.1530,
                'longitude' => 125.1300,
                'city' => 'Malaybalay',
                'province' => 'Bukidnon',
                'is_active' => true,
            ],
        ];

        foreach ($emergencyServices as $service) {
            \App\Models\EmergencyService::create($service);
        }
    }
}
