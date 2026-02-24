<?php

namespace Database\Seeders;

use App\Models\{ User, WebSettings, Blog, Testimoni, Product };
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PHPUnit\Event\Code\Test;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'atmin',
            'email' => 'test@example.com',
            'password' => bcrypt('atmin123'), // password
            'role' => 'admin',
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode('atmin') . '&background=random',
            'phone' => '1234567890',
            'bio' => 'i am nigga',
        ]);

        Blog::factory(5)->create();

        Product::factory(2)->create();
        Testimoni::factory(2)->create();


        $data = [
            'site_title' => config('app.name'),
            'site_description' => 'The best site for awesome content',
            'site_logo' => config('app.icon'),
            'site_keywords' => 'awesome, content, website',
            'site_author' => 'My Awesome Website',
            'site_landing_img' => '/img/icon/anime.png',
            'contact_name' => 'John Doe',
            'contact_email' => 'contact@myawesomewebsite.com',
            'support_email' => 'support@myawesomewebsite.com',
            'address' => '1234 Awesome Street, Web City, WWW',
            'phone' => '555-555-5555',
            'telegram' => 'c0del1ar',
            'telegram_channel' => 'c0del1ar',
            'telegram_group' => 'c0del1ar',
        ];
        
        foreach($data as $key => $value) {
            WebSettings::factory()->create([
                'key' => $key,
                'value' => $value,
            ]);
        }
    }
}
