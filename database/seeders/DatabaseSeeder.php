<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
public function run(): void
{
    \App\Models\Category::factory()
        ->count(5)
        ->hasProducts(10)
        ->create();
        
    // Tạo users và profiles
    $users = User::factory(5)->create();
    foreach($users as $user) {
        \App\Models\Profile::create([
            'user_id' => $user->id,
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
        ]);
    }
    
    // Test user
    $testUser = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);
    \App\Models\Profile::create([
        'user_id' => $testUser->id,
        'address' => '123 Test Street, Test City',
        'phone' => '0123456789',
    ]);
    
    $this->call(StudentCourseSeeder::class);
}
}
