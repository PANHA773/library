<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['icon' => 'science', 'name' => 'វិទ្យាសាស្ត្រ'],
            ['icon' => 'history_edu', 'name' => 'ប្រវត្តិសាស្ត្រ'],
            ['icon' => 'business_center', 'name' => 'ធុរកិច្ច'],
            ['icon' => 'terminal', 'name' => 'បច្ចេកវិទ្យា'],
            ['icon' => 'palette', 'name' => 'សិល្បៈ'],
            ['icon' => 'language', 'name' => 'ភាសា'],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::create($cat);
        }
    }
}
