<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'seller_id' => 2, // Sarah Developer
                'category_id' => 1, // Web Development
                'title' => 'Laravel E-commerce Website',
                'description' => 'Complete Laravel e-commerce website with shopping cart, payment integration, and admin panel.',
                'price' => 1500.00,
                'delivery_days' => 14,
                'status' => 'active',
            ],
            [
                'seller_id' => 2,
                'category_id' => 1,
                'title' => 'React Dashboard Development',
                'description' => 'Modern React dashboard with charts, user management, and API integration.',
                'price' => 800.00,
                'delivery_days' => 10,
                'status' => 'active',
            ],
            [
                'seller_id' => 3, // John Designer
                'category_id' => 2, // UI/UX Design
                'title' => 'Mobile App UI Design',
                'description' => 'Complete UI design for mobile apps including wireframes and prototypes.',
                'price' => 500.00,
                'delivery_days' => 7,
                'status' => 'active',
            ],
            [
                'seller_id' => 3,
                'category_id' => 2,
                'title' => 'Website Redesign',
                'description' => 'Modern website redesign with responsive layout and user-friendly interface.',
                'price' => 1200.00,
                'delivery_days' => 12,
                'status' => 'active',
            ],
            [
                'seller_id' => 4, // Mike Writer
                'category_id' => 3, // Technical Writing
                'title' => 'API Documentation',
                'description' => 'Complete API documentation with examples and interactive elements.',
                'price' => 400.00,
                'delivery_days' => 5,
                'status' => 'active',
            ],
            [
                'seller_id' => 4,
                'category_id' => 4, // Technical Translation
                'title' => 'Technical Translation Service',
                'description' => 'Translate technical documentation from English to French/Arabic.',
                'price' => 300.00,
                'delivery_days' => 4,
                'status' => 'active',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}