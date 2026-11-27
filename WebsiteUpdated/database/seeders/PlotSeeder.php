<?php

namespace Database\Seeders;

use App\Models\Plot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/layout_coords.json');
        if (! File::exists($jsonPath)) {
            $this->command->error("Layout coords file not found at: {$jsonPath}");
            return;
        }

        $plotsData = json_decode(File::get($jsonPath), true);

        foreach ($plotsData as $plotNo => $data) {
            Plot::updateOrCreate(
                ['plot_no' => (string) $plotNo],
                [
                    'phase' => $data['phase'] ?? 'Phase-1',
                    'area_sqft' => $data['area_sqft'] ?? 1200.00,
                    'price' => $data['price'] ?? 2400000.00,
                    'status' => 'available',
                    'buyer_name' => null,
                    'address' => null,
                    'booking_date' => null,
                    'notes' => null,
                    'map_coords' => $data['map_coords'] ?? null,
                ]
            );
        }

        // Add 2 realistic sample bookings for demonstration so dashboard analytics show live values immediately
        Plot::where('plot_no', '45')->update([
            'status' => 'booked',
            'buyer_name' => 'Rajesh Sharma',
            'address' => 'Flat 402, Royal Palms, Bhopal, MP',
            'booking_date' => '2026-02-15',
            'notes' => 'Advance token received ₹ 2,00,000. Agreement scheduled for next week.',
        ]);

        Plot::where('plot_no', '16')->update([
            'status' => 'booked',
            'buyer_name' => 'Amit Patel',
            'address' => 'B-12 Nilgiri Enclave, Hoshangabad Road, Bhopal',
            'booking_date' => '2026-02-28',
            'notes' => 'Bank loan in progress via SBI.',
        ]);

        Plot::where('plot_no', '66')->update([
            'status' => 'sold',
            'buyer_name' => 'Sunil Verma',
            'address' => '104 Silver Crest, Arera Colony, Bhopal',
            'booking_date' => '2026-01-10',
            'notes' => 'Registry completed. Mutation applied.',
        ]);
    }
}

