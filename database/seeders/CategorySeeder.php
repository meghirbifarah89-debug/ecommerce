<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development', 'description' => 'Laravel, React, PHP, JavaScript development'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design', 'description' => 'Figma, Adobe XD, user interface design'],
            ['name' => 'Technical Writing', 'slug' => 'technical-writing', 'description' => 'Documentation, API docs, tutorials'],
            ['name' => 'Technical Translation', 'slug' => 'technical-translation', 'description' => 'Translate technical content'],
            ['name' => 'WordPress Maintenance', 'slug' => 'wordpress-maintenance', 'description' => 'WordPress support and updates'],
            ['name' => 'SEO Technical', 'slug' => 'seo-technical', 'description' => 'Technical SEO optimization'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}