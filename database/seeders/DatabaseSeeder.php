<?php

namespace Database\Seeders;

use App\Actions\Teams\CreateTeam;
use App\Actions\Website\CreateWebsite;
use App\Models\User;
use App\Website\WebsiteLook;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(CreateTeam $createTeam, CreateWebsite $createWebsite): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $createWebsite->handle($user->currentTeam, WebsiteLook::Studio);

        $workshop = $createTeam->handle($user, 'Ironwood Workshop');

        $createWebsite->handle($workshop, WebsiteLook::Workshop);

        $user->switchTeam($user->personalTeam());
    }
}
