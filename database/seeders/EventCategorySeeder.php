<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EventCategory;
use Illuminate\Support\Str;

class EventCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'General Meeting',
                'color' => '#0ea5e9',
                'icon' => 'users',
                'description' => 'Regular membership meetings for organization updates and planning'
            ],
            [
                'name' => 'Training Workshop',
                'color' => '#10b981',
                'icon' => 'academic-cap',
                'description' => 'Skills development and capacity building sessions'
            ],
            [
                'name' => 'Community Event',
                'color' => '#8b5cf6',
                'icon' => 'heart',
                'description' => 'Outreach programs and community engagement activities'
            ],
            [
                'name' => 'Fundraiser',
                'color' => '#f59e0b',
                'icon' => 'currency-dollar',
                'description' => 'Fundraising events to support organization initiatives'
            ],
            [
                'name' => 'Social Gathering',
                'color' => '#ec4899',
                'icon' => 'cake',
                'description' => 'Social events for team building and networking'
            ],
            [
                'name' => 'Board Meeting',
                'color' => '#6366f1',
                'icon' => 'office-building',
                'description' => 'Leadership and board committee meetings'
            ],
            [
                'name' => 'Health & Wellness',
                'color' => '#14b8a6',
                'icon' => 'heart',
                'description' => 'Health awareness and wellness programs'
            ],
            [
                'name' => 'Youth Program',
                'color' => '#f97316',
                'icon' => 'user-group',
                'description' => 'Activities focused on youth empowerment'
            ],
        ];

        foreach ($categories as $category) {
            EventCategory::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'color' => $category['color'],
                'icon' => $category['icon'],
                'description' => $category['description'],
            ]);
        }
    }
}