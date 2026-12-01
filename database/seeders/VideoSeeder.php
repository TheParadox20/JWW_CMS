<?php

namespace Database\Seeders;

use App\Models\Video;
use Database\Seeders\Concerns\SeedsContent;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    use SeedsContent;

    public function run(): void
    {
        foreach ($this->seedData('videos') as $position => $data) {
            $video = Video::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'duration_label' => $data['duration_label'],
                    'description' => $data['description'],
                    'video_asset_id' => $this->seedAsset($data['video'], 'videos')->id,
                    'poster_asset_id' => $data['poster'] ? $this->seedAsset($data['poster'], 'videos/posters', $data['title'])->id : null,
                    'accessible_label' => $data['accessible_label'],
                    'sort_order' => $position + 1,
                    'is_published' => true,
                ],
            );

            if ($video->wasRecentlyCreated) {
                $this->seedComments($video, $data['comments']);
            }
        }
    }
}
