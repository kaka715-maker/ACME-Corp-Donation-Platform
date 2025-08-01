<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Education',
                'slug' => 'education',
                'description' => 'Supporting educational initiatives and scholarships',
                'icon' => 'academic-cap',
                'color' => '#3B82F6',
                'sort_order' => 1,
            ],
            [
                'name' => 'Healthcare',
                'slug' => 'healthcare',
                'description' => 'Medical research, patient care, and health initiatives',
                'icon' => 'heart',
                'color' => '#EF4444',
                'sort_order' => 2,
            ],
            [
                'name' => 'Environment',
                'slug' => 'environment',
                'description' => 'Environmental conservation and sustainability projects',
                'icon' => 'leaf',
                'color' => '#10B981',
                'sort_order' => 3,
            ],
            [
                'name' => 'Poverty Relief',
                'slug' => 'poverty-relief',
                'description' => 'Supporting communities in need and poverty alleviation',
                'icon' => 'hand-holding-heart',
                'color' => '#F59E0B',
                'sort_order' => 4,
            ],
            [
                'name' => 'Animal Welfare',
                'slug' => 'animal-welfare',
                'description' => 'Animal rescue, protection, and welfare organizations',
                'icon' => 'paw',
                'color' => '#8B5CF6',
                'sort_order' => 5,
            ],
            [
                'name' => 'Disaster Relief',
                'slug' => 'disaster-relief',
                'description' => 'Emergency response and disaster recovery efforts',
                'icon' => 'shield-exclamation',
                'color' => '#F97316',
                'sort_order' => 6,
            ],
            [
                'name' => 'Arts & Culture',
                'slug' => 'arts-culture',
                'description' => 'Supporting arts, culture, and creative initiatives',
                'icon' => 'paint-brush',
                'color' => '#EC4899',
                'sort_order' => 7,
            ],
            [
                'name' => 'Community Development',
                'slug' => 'community-development',
                'description' => 'Local community improvement and development projects',
                'icon' => 'home',
                'color' => '#06B6D4',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
} 