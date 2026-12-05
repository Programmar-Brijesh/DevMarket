<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laravel Projects',
                'slug' => 'laravel-projects',
                'icon' => 'bi-code-slash',
                'description' => 'Full-stack Web Applications, Boilerplates, and SaaS starters built with Laravel.',
            ],
            [
                'name' => 'Flutter Apps',
                'slug' => 'flutter-apps',
                'icon' => 'bi-phone',
                'description' => 'Cross-platform Mobile Applications for Android and iOS built with Flutter & Dart.',
            ],
            [
                'name' => 'Python & ML',
                'slug' => 'python-ml',
                'icon' => 'bi-cpu',
                'description' => 'Data Science, Machine Learning models, Django/FastAPI applications and AI scripts.',
            ],
            [
                'name' => 'Java & Android',
                'slug' => 'java-android',
                'icon' => 'bi-android2',
                'description' => 'Native Android Apps, Spring Boot REST APIs, and Java desktop/web projects.',
            ],
            [
                'name' => 'UI Templates & Kits',
                'slug' => 'ui-templates',
                'icon' => 'bi-palette',
                'description' => 'Bootstrap 5, HTML5, Admin Dashboards, and Front-end starter kits.',
            ],
            [
                'name' => 'Documentation & Notes',
                'slug' => 'documentation-notes',
                'icon' => 'bi-journal-code',
                'description' => 'College project reports, SRS documents, synopsis, and technical ebooks.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
