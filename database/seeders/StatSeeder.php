<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stats = [
            ['value' => '250,000+', 'label' => 'Total Books', 'icon' => 'menu_book'],
            ['value' => '15,000+', 'label' => 'Students', 'icon' => 'school'],
            ['value' => '1,200+', 'label' => 'Researchers', 'icon' => 'biotech'],
            ['value' => '50,000+', 'label' => 'សៀវភៅសរុប', 'icon' => 'book'],
            ['value' => '10,000+', 'label' => 'និស្សិតសកម្ម', 'icon' => 'group'],
            ['value' => '500+', 'label' => 'ឯកសារស្រាវជ្រាវ', 'icon' => 'description'],
            ['value' => '24/7', 'label' => 'ការចូលប្រើប្រាស់', 'icon' => 'access_time'],
        ];

        foreach ($stats as $stat) {
            \App\Models\Stat::create($stat);
        }
    }
}
