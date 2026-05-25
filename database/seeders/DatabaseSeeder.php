<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Invite;
use App\Models\MediaFile;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'bio' => 'Community host sharing updates, events, and media.',
            'avatar_path' => 'avatars/test-user.jpg',
            'audio_path' => 'audio/test-user-intro.mp3',
        ]);

        $users = User::factory(14)->create();
        $allUsers = Collection::make([$admin])->merge($users);

        Invite::factory(10)->create([
            'created_by' => $admin->id,
        ]);

        Invite::factory(6)
            ->used()
            ->create([
                'created_by' => $allUsers->random()->id,
            ]);

        $allUsers->each(function (User $user) use ($allUsers): void {
            Post::factory(rand(2, 5))->create([
                'user_id' => $user->id,
            ]);

            MediaFile::factory(rand(1, 4))->create([
                'user_id' => $user->id,
            ]);

            $events = Event::factory(rand(1, 3))->create([
                'user_id' => $user->id,
            ]);

            $events->each(function (Event $event) use ($allUsers): void {
                $commenters = $allUsers
                    ->shuffle()
                    ->take(rand(1, min(4, $allUsers->count())));

                foreach ($commenters as $commenter) {
                    $event->comments()->create([
                        'user_id' => $commenter->id,
                        'content' => fake()->sentences(rand(1, 2), true),
                    ]);
                }

                $reactors = $allUsers
                    ->where('id', '!=', $event->user_id)
                    ->shuffle()
                    ->take(rand(0, 5));

                foreach ($reactors as $reactor) {
                    $event->reactions()->create([
                        'user_id' => $reactor->id,
                        'type' => 'like',
                        'created_at' => fake()->dateTimeBetween($event->created_at, 'now'),
                    ]);
                }
            });
        });
    }
}
