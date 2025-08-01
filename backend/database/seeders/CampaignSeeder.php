<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'employee')->get();
        $categories = Category::all();

        $campaigns = [
            [
                'title' => 'Support Local School Libraries',
                'description' => 'Help us provide books and educational resources to underfunded school libraries in our community. Every donation will go towards purchasing new books, digital resources, and learning materials for students who need them most.',
                'short_description' => 'Providing books and educational resources to local schools',
                'goal_amount' => 15000,
                'current_amount' => 8750,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(30),
                'end_date' => now()->addDays(60),
                'beneficiary_info' => 'Local elementary and middle schools in the community',
                'tags' => ['education', 'books', 'schools', 'children'],
                'is_featured' => true,
                'category_id' => $categories->where('slug', 'education')->first()->id,
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Cancer Research Fund',
                'description' => 'Support groundbreaking cancer research that could save lives. Your donations will fund innovative treatments and early detection methods that could make a real difference in the fight against cancer.',
                'short_description' => 'Funding innovative cancer research and treatments',
                'goal_amount' => 25000,
                'current_amount' => 18250,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(45),
                'end_date' => now()->addDays(45),
                'beneficiary_info' => 'Local cancer research institute',
                'tags' => ['healthcare', 'cancer', 'research', 'medical'],
                'is_featured' => true,
                'category_id' => $categories->where('slug', 'healthcare')->first()->id,
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Community Garden Project',
                'description' => 'Help us create sustainable community gardens that will provide fresh produce to local families and teach sustainable gardening practices. This project will benefit the entire community.',
                'short_description' => 'Creating sustainable community gardens',
                'goal_amount' => 8000,
                'current_amount' => 5200,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(20),
                'end_date' => now()->addDays(70),
                'beneficiary_info' => 'Community members and local families',
                'tags' => ['environment', 'garden', 'sustainability', 'community'],
                'is_featured' => false,
                'category_id' => $categories->where('slug', 'environment')->first()->id,
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Homeless Shelter Support',
                'description' => 'Provide essential support to our local homeless shelter. Your donations will help provide meals, shelter, and support services to those in need during these challenging times.',
                'short_description' => 'Supporting local homeless shelter services',
                'goal_amount' => 12000,
                'current_amount' => 8900,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(15),
                'end_date' => now()->addDays(75),
                'beneficiary_info' => 'Local homeless shelter and support services',
                'tags' => ['poverty-relief', 'homeless', 'shelter', 'community'],
                'is_featured' => true,
                'category_id' => $categories->where('slug', 'poverty-relief')->first()->id,
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Animal Rescue Center',
                'description' => 'Help us support our local animal rescue center that provides care and shelter for abandoned and injured animals. Your donations will help with medical care, food, and shelter.',
                'short_description' => 'Supporting local animal rescue and care',
                'goal_amount' => 10000,
                'current_amount' => 6500,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(25),
                'end_date' => now()->addDays(65),
                'beneficiary_info' => 'Local animal rescue center',
                'tags' => ['animal-welfare', 'rescue', 'pets', 'care'],
                'is_featured' => false,
                'category_id' => $categories->where('slug', 'animal-welfare')->first()->id,
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Youth Arts Program',
                'description' => 'Support our local youth arts program that provides creative opportunities for young people. Your donations will fund art supplies, workshops, and exhibition opportunities.',
                'short_description' => 'Supporting youth arts and creativity',
                'goal_amount' => 6000,
                'current_amount' => 3800,
                'status' => 'active',
                'visibility' => 'public',
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(80),
                'beneficiary_info' => 'Local youth arts program',
                'tags' => ['arts-culture', 'youth', 'creativity', 'education'],
                'is_featured' => false,
                'category_id' => $categories->where('slug', 'arts-culture')->first()->id,
                'user_id' => $users->random()->id,
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::create($campaign);
        }
    }
} 