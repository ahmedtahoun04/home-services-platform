<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Home Plumbing Repair', 'Plumbing', 'Fix leaks, pipe issues, and faucet installations with certified plumbers.', 150, 4.9],
            ['Electrical Repairs', 'Electrical', 'Outlet repairs, wiring inspection, and light fixture installation.', 120, 4.8],
            ['Home Cleaning', 'Cleaning', 'Standard room cleaning, dusting, and vacuuming for your home.', 80, 4.9],
            ['AC & Heating Service', 'HVAC', 'Keep your interior comfortable year-round with expert HVAC maintenance.', 140, 4.7],
            ['Drain & Pipe Cleaning', 'Plumbing', 'Clear stubborn clogs and maintain smooth drainage systems safely.', 110, 4.6],
            ['Deep Home Cleaning', 'Cleaning', 'An extra-thorough clean for hard-to-reach areas and heavy-duty spaces.', 180, 4.9],
            ['Balcony & Garden Landscape Design', 'Landscape Design', 'Garden planning, balcony layouts and planting for Istanbul homes.', 95, 4.8],
            ['Interior Painting & Handyman', 'Painting & Handyman', 'Interior painting and small household repairs.', 100, 4.7],
        ];

        $providers = [[
            'provider' => 'Mira Thistlewood',
            'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 6,
            'experience' => 8,
            'languages' => ['EN', 'TR', 'DE'],
            'areas' => ['All Istanbul'],
        ], [
            'provider' => 'Kemal Kaya',
            'avatar' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 9,
            'experience' => 11,
            'languages' => ['TR', 'EN'],
            'areas' => ['Kağıthane', 'Şişli', 'Beşiktaş', 'Sarıyer', 'Eyüpsultan'],
        ], [
            'provider' => 'Elif Demir',
            'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 5,
            'experience' => 6,
            'languages' => ['TR', 'EN', 'AR'],
            'areas' => ['All Istanbul'],
        ], [
            'provider' => 'Caner Yılmaz',
            'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 12,
            'experience' => 9,
            'languages' => ['TR', 'EN'],
            'areas' => ['Kadıköy', 'Ataşehir', 'Üsküdar', 'Maltepe', 'Kağıthane', 'Beşiktaş'],
        ], [
            'provider' => 'Alexander Grant',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 14,
            'experience' => 7,
            'languages' => ['EN', 'FR', 'TR'],
            'areas' => ['All Istanbul'],
        ], [
            'provider' => 'David Wilson',
            'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=200&q=80',
            'photo' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=800&q=80',
            'response_minutes' => 10,
            'experience' => 10,
            'languages' => ['EN', 'TR'],
            'areas' => ['Beşiktaş', 'Şişli', 'Beyoğlu', 'Fatih', 'Kadıköy', 'Kağıthane'],
        ]];
        $providerIndex = [0, 1, 2, 3, 0, 2, 4, 5];

        foreach ($services as $index => [$name, $category, $description, $price, $rating]) {
            Service::updateOrCreate(
                ['name' => $name],
                $providers[$providerIndex[$index]] + [
                    'category' => $category,
                    'description' => $description,
                    'price' => $price,
                    'rating' => $rating,
                    'is_active' => true,
                ]
            );
        }
    }
}
