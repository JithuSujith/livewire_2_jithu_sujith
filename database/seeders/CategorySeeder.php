<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Travel',
                'img' => 'images/categories/Travel.png',
                'description' => 'Discover beautiful destinations and travel experiences.',
            ],
            [
                'name' => 'Environment',
                'img' => 'images/categories/Environment.jpeg',
                'description' => 'Explore nature, climate change, and our planet.',
            ],
            [
                'name' => 'Science',
                'img' => 'images/categories/Science.jpeg',
                'description' => 'Discover scientific discoveries and innovations.',
            ],
            [
                'name' => 'Economics',
                'img' => 'images/categories/Economics.jpeg',
                'description' => 'Understand money, markets, and the global economy.',
            ],
            [
                'name' => 'Business',
                'img' => 'images/categories/Business.jpeg',
                'description' => 'Explore entrepreneurship and business strategies.',
            ],
            [
                'name' => 'Sports',
                'img' => 'images/categories/Sports.jpeg',
                'description' => 'Stay updated with sports, athletes, and competitions.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
