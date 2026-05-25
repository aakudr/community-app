<?php

namespace Database\Factories;

use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MediaFileFactory extends Factory
{
    public function definition(): array
    {
        $folder = fake()->randomElement(['root', 'events', 'posts', 'profiles']);
        $extension = fake()->randomElement(['jpg', 'png', 'webp', 'mp3', 'm4a', 'pdf']);
        $filename = Str::uuid().'.'.$extension;

        return [
            'user_id' => User::factory(),
            'filename' => $filename,
            'original_name' => fake()->words(2, true).'.'.$extension,
            'mime_type' => fake()->randomElement([
                'image/jpeg',
                'image/png',
                'image/webp',
                'audio/mpeg',
                'audio/mp4',
                'application/pdf',
            ]),
            'size' => fake()->numberBetween(12_000, 8_000_000),
            'path' => $folder.'/'.$filename,
            'folder' => $folder,
        ];
    }
}
