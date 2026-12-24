<?php

namespace Database\Seeders;

use App\Models\CalendarCategory;
use Illuminate\Database\Seeder;

class CalendarCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Reception', 'slug' => 'reception'],
            ['name' => 'Year 1-9', 'slug' => 'year-1-9'],
            ['name' => 'Year 10-11', 'slug' => 'year-10-11'],
            ['name' => 'Pre-IGCSE', 'slug' => 'pre-igcse'],
        ];

        foreach ($categories as $category) {
            CalendarCategory::updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }
    }
}
