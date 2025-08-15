<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

namespace Database\Seeders;

use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UsersAndPostsSeeder::class);
    }
}

use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class UsersAndPostsSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            $user = User::create([
                'name' => 'user'.$i,
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password123'),
            ]);

            Post::create([
                'title'   => "post{$i}",
                'content' => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Post {$i} content lorem.",
                'user_id' => $user->id,
            ]);
        }
    }
}


{
    

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }

