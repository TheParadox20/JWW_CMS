<?php

namespace Database\Seeders;

use App\Models\FocusArea;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

class FocusAreaSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        foreach ($this->seedData('focus_areas') as $position => $area) {
            FocusArea::updateOrCreate(
                ['title' => $area['title']],
                ['description' => $area['description'], 'sort_order' => $position + 1],
            );
        }
    }
}
