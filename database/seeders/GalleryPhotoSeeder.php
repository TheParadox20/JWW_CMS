<?php

namespace Database\Seeders;

use App\Models\GalleryPhoto;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

class GalleryPhotoSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        foreach ($this->seedData('gallery_photos') as $position => $photo) {
            GalleryPhoto::updateOrCreate(
                ['image_asset_id' => $this->seedAsset($photo['image'], 'gallery', $photo['alt'])->id],
                [
                    'alt' => $photo['alt'],
                    'caption' => $photo['caption'],
                    'sort_order' => $position + 1,
                    'is_published' => true,
                ],
            );
        }
    }
}
