<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $laravelCat = Category::where('slug', 'laravel-projects')->first();
        $flutterCat = Category::where('slug', 'flutter-apps')->first();
        $pythonCat = Category::where('slug', 'python-ml')->first();
        $javaCat = Category::where('slug', 'java-android')->first();
        $uiCat = Category::where('slug', 'ui-templates')->first();

        $projects = [
            [
                'category_id' => $laravelCat?->id ?? 1,
                'title' => 'SaaS Multi-Tenant Boilerplate with Stripe & Roles',
                'slug' => 'saas-multi-tenant-boilerplate-laravel',
                'technology' => 'Laravel 12, Bootstrap 5, MySQL, jQuery',
                'project_type' => 'Full-Stack Web App',
                'short_description' => 'A production-ready SaaS starter kit with multi-tenancy support, user subscription management, role permissions, and clean modular Blade templates.',
                'description' => '## SaaS Multi-Tenant Boilerplate\n\nThis project provides an enterprise-ready foundation for launching your SaaS product in hours. Built with **Laravel 12**, **Bootstrap 5**, and clean architecture.\n\n### Key Features:\n- Multi-tenant architecture with tenant database isolation\n- Custom Domain & Subdomain routing\n- User authentication with email verification & password reset\n- Role-based Access Control (RBAC)\n- Responsive Admin Dashboard with dark mode\n- Rest API endpoints built-in\n- Complete setup guide and video tutorial included.',
                'price' => 49.00,
                'discount_price' => 29.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80'
                ],
                'project_file' => 'projects/saas-boilerplate-v1.zip',
                'documentation' => 'projects/docs/saas-boilerplate-guide.pdf',
                'features' => [
                    'Multi-Tenant Tenant Isolation',
                    'Bootstrap 5 Responsive UI',
                    'Dark & Light Mode Support',
                    'Role & Permission System',
                    'Database Migration Scripts & Seeders'
                ],
                'requirements' => 'PHP >= 8.2, MySQL >= 8.0, Composer, Node.js',
                'demo_url' => 'https://demo.projecthub.test/saas',
                'github_url' => 'https://github.com/projecthub/saas-boilerplate',
                'video_url' => 'https://youtube.com/watch?v=demo-saas',
                'tags' => ['laravel', 'saas', 'multi-tenant', 'boilerplate', 'starter-kit'],
                'status' => 'published',
                'featured' => true,
            ],
            [
                'category_id' => $flutterCat?->id ?? 2,
                'title' => 'E-Commerce Mobile App Template (iOS & Android)',
                'slug' => 'e-commerce-flutter-mobile-app',
                'technology' => 'Flutter 3, Dart, Provider, REST API',
                'project_type' => 'Mobile App',
                'short_description' => 'Complete Flutter E-Commerce starter app featuring product catalog, cart management, checkout UI, order tracking, and clean state management.',
                'description' => '## Flutter E-Commerce Mobile App\n\nBuild cross-platform e-commerce applications for iOS and Android with this beautifully crafted Flutter UI kit.\n\n### Features:\n- 30+ Pixel-perfect screen designs\n- Dark and light theme support\n- Smooth animations & cart drawer\n- Product details, search & filter screens\n- Clean architecture with Provider state management',
                'price' => 39.00,
                'discount_price' => 24.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1526498460520-4c246339dccb?auto=format&fit=crop&w=800&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=800&q=80'
                ],
                'project_file' => 'projects/flutter-ecommerce-v1.zip',
                'documentation' => 'projects/docs/flutter-ecommerce-guide.pdf',
                'features' => [
                    'Flutter 3.x Support',
                    'Android & iOS Compatible',
                    '30+ Mobile Screen Screens',
                    'State Management with Provider',
                    'Easy REST API Integration'
                ],
                'requirements' => 'Flutter SDK >= 3.19.0, Dart SDK >= 3.3',
                'demo_url' => 'https://demo.projecthub.test/flutter-ecommerce',
                'tags' => ['flutter', 'mobile', 'ecommerce', 'android', 'ios'],
                'status' => 'published',
                'featured' => true,
            ],
            [
                'category_id' => $pythonCat?->id ?? 3,
                'title' => 'AI Customer Sentiment Analysis API & Dashboard',
                'slug' => 'ai-sentiment-analysis-python',
                'technology' => 'Python 3.11, FastAPI, PyTorch, Transformers',
                'project_type' => 'AI / Machine Learning',
                'short_description' => 'Real-time text sentiment classifier built with FastAPI and HuggingFace Transformers, including a responsive web dashboard for batch analytics.',
                'description' => '## AI Sentiment Analysis System\n\nPerform high-accuracy sentiment analysis on product reviews, social media posts, and customer feedback.\n\n### Key Features:\n- Pre-trained BERT / RoBERTa sentiment model\n- FastAPI asynchronous endpoints\n- Batch CSV upload and reporting\n- Real-time chart visualization',
                'price' => 29.00,
                'discount_price' => 19.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=800&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80'
                ],
                'project_file' => 'projects/python-sentiment-v1.zip',
                'documentation' => 'projects/docs/sentiment-ai-guide.pdf',
                'features' => [
                    'FastAPI Asynchronous Backend',
                    'HuggingFace Transformers Model',
                    'Docker Containerization Ready',
                    'Swagger API Docs Included'
                ],
                'requirements' => 'Python 3.10+, pip, PyTorch',
                'demo_url' => 'https://demo.projecthub.test/sentiment-api',
                'tags' => ['python', 'fastapi', 'machine-learning', 'ai', 'nlp'],
                'status' => 'published',
                'featured' => false,
            ],
            [
                'category_id' => $javaCat?->id ?? 4,
                'title' => 'Hospital Management System (Spring Boot & MySQL)',
                'slug' => 'hospital-management-system-spring-boot',
                'technology' => 'Java 17, Spring Boot 3, Thymeleaf, MySQL',
                'project_type' => 'Enterprise System',
                'short_description' => 'Comprehensive hospital operations management application covering patient registration, doctor appointments, billing, and lab reports.',
                'description' => '## Hospital Management System\n\nA full enterprise Java project designed for final-year college submissions and commercial hospital automation.\n\n### Key Features:\n- Doctor & Patient Scheduling System\n- Prescription & Pharmacy Inventory Tracking\n- Role-based Access (Admin, Doctor, Receptionist, Patient)\n- Report generation in PDF format',
                'price' => 35.00,
                'discount_price' => 25.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=800&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'
                ],
                'project_file' => 'projects/hospital-system-v1.zip',
                'documentation' => 'projects/docs/hospital-system-srs.pdf',
                'features' => [
                    'Spring Boot 3 Security',
                    'PDF Prescription Generator',
                    'Complete SRS & Project Report Included',
                    'MySQL Database Schema Included'
                ],
                'requirements' => 'JDK 17+, Maven 3.8+, MySQL 8',
                'demo_url' => 'https://demo.projecthub.test/hospital',
                'tags' => ['java', 'spring-boot', 'hospital-management', 'college-project'],
                'status' => 'published',
                'featured' => true,
            ],
            [
                'category_id' => $uiCat?->id ?? 5,
                'title' => 'Modern Admin Dashboard UI Kit (Bootstrap 5 & Dark Mode)',
                'slug' => 'modern-admin-dashboard-bootstrap-5',
                'technology' => 'Bootstrap 5, HTML5, CSS3, JavaScript, Chart.js',
                'project_type' => 'UI Kit / Template',
                'short_description' => 'A clean, responsive admin dashboard template with 20+ page layouts, dark mode toggle, DataTables integration, and modular CSS components.',
                'description' => '## Modern Admin Dashboard UI Kit\n\nSpeed up your front-end development with a clean, fully responsive Bootstrap 5 admin template.\n\n### Features:\n- 20+ Ready-to-use page templates\n- Dark and Light mode switcher included\n- Integrated Chart.js, DataTables, Select2\n- Modular CSS & JavaScript code structure',
                'price' => 19.00,
                'discount_price' => 12.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                'gallery_images' => [
                    'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80'
                ],
                'project_file' => 'projects/admin-ui-kit-v1.zip',
                'documentation' => 'projects/docs/admin-ui-kit-docs.pdf',
                'features' => [
                    'Bootstrap 5.3 Framework',
                    'Responsive Mobile Layout',
                    'Dark & Light Mode Toggle',
                    'DataTables & Chart.js Pre-configured'
                ],
                'requirements' => 'Any Modern Browser',
                'demo_url' => 'https://demo.projecthub.test/admin-ui',
                'tags' => ['bootstrap5', 'admin-template', 'dashboard', 'ui-kit'],
                'status' => 'published',
                'featured' => false,
            ]
        ];

        foreach ($projects as $proj) {
            Project::updateOrCreate(['slug' => $proj['slug']], $proj);
        }
    }
}
