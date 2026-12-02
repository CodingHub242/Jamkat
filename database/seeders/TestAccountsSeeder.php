<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\TrainingCourse;
use App\Models\TrainingModule;
use App\Models\TrainingVideo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // ========== ADMIN ACCOUNT ==========
        $admin = User::firstOrCreate(
            ['email' => 'admin@jamkat.com'],
            [
                'name' => 'Jamkat Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($adminRole);

        // ========== CUSTOMER ACCOUNT ==========
        $customerUser = User::firstOrCreate(
            ['email' => 'customer@jamkat.com'],
            [
                'name' => 'Ama Mensah',
                'password' => Hash::make('customer123'),
                'email_verified_at' => now(),
            ]
        );
        $customerUser->assignRole($customerRole);

        $customer = Customer::firstOrCreate(
            ['email' => 'customer@jamkat.com'],
            [
                'user_id' => $customerUser->id,
                'name' => 'Ama Mensah',
                'email' => 'customer@jamkat.com',
                'phone' => '+233 24 111 2222',
                'address' => 'Accra, Ghana',
                'date_of_birth' => '1990-05-15',
                'gender' => 'female',
                'status' => 'active',
                'preferences' => ['newsletter' => true, 'sms_notifications' => true],
            ]
        );

        // ========== STUDENT ACCOUNT ==========
        $studentUser = User::firstOrCreate(
            ['email' => 'student@jamkat.com'],
            [
                'name' => 'Kofi Boateng',
                'password' => Hash::make('student123'),
                'email_verified_at' => now(),
            ]
        );
        $studentUser->assignRole($studentRole);

        // ========== SAMPLE DATA ==========
        // Categories
        $accessoriesCat = Category::firstOrCreate(['slug' => 'phone-accessories'], [
            'name' => 'Phone Accessories',
            'description' => 'Chargers, cables, cases, and more',
            'icon' => '⌁',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $phonesCat = Category::firstOrCreate(['slug' => 'pre-owned-phones'], [
            'name' => 'Pre-owned Phones',
            'description' => 'Quality checked second-hand phones',
            'icon' => '▤',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $repairCat = Category::firstOrCreate(['slug' => 'repair-services'], [
            'name' => 'Repair Services',
            'description' => 'Phone and laptop repair services',
            'icon' => '⚒',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $trainingCat = Category::firstOrCreate(['slug' => 'training'], [
            'name' => 'Training',
            'description' => 'Repair training courses',
            'icon' => '⚙',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        // Products
        Product::firstOrCreate(['sku' => 'ACC-001'], [
            'name' => 'USB-C Fast Charger 30W',
            'slug' => 'usb-c-fast-charger-30w',
            'sku' => 'ACC-001',
            'description' => '30W USB-C Power Delivery fast charger with 1m cable',
            'short_description' => 'Fast charge your phone in 30 minutes',
            'price' => 89.00,
            'sale_price' => 79.00,
            'category_id' => $accessoriesCat->id,
            'type' => 'physical',
            'unit' => 'piece',
            'stock_quantity' => 50,
            'low_stock_threshold' => 10,
            'track_inventory' => true,
            'is_active' => true,
            'is_featured' => true,
            'attributes' => ['color' => 'White', 'power' => '30W', 'cable_length' => '1m'],
        ]);

        Product::firstOrCreate(['sku' => 'ACC-002'], [
            'name' => 'Tempered Glass Screen Protector',
            'slug' => 'tempered-glass-screen-protector',
            'sku' => 'ACC-002',
            'description' => '9H hardness tempered glass, oleophobic coating',
            'short_description' => 'Protect your screen from scratches',
            'price' => 25.00,
            'category_id' => $accessoriesCat->id,
            'type' => 'physical',
            'unit' => 'piece',
            'stock_quantity' => 100,
            'low_stock_threshold' => 20,
            'track_inventory' => true,
            'is_active' => true,
            'attributes' => ['hardness' => '9H', 'coating' => 'Oleophobic'],
        ]);

        Product::firstOrCreate(['sku' => 'PHN-001'], [
            'name' => 'iPhone 12 (Pre-owned) - 128GB Blue',
            'slug' => 'iphone-12-preowned-128gb-blue',
            'sku' => 'PHN-001',
            'description' => 'Grade A condition, battery health 92%, comes with 6-month warranty',
            'short_description' => 'Excellent condition iPhone 12',
            'price' => 2800.00,
            'category_id' => $phonesCat->id,
            'type' => 'physical',
            'unit' => 'piece',
            'stock_quantity' => 3,
            'low_stock_threshold' => 1,
            'track_inventory' => true,
            'is_active' => true,
            'is_featured' => true,
            'attributes' => ['storage' => '128GB', 'color' => 'Blue', 'condition' => 'Grade A', 'battery_health' => '92%'],
        ]);

        // Services
        Service::firstOrCreate(['slug' => 'phone-screen-replacement'], [
            'name' => 'Phone Screen Replacement',
            'slug' => 'phone-screen-replacement',
            'description' => 'Professional screen replacement for all major phone brands using OEM-quality parts',
            'short_description' => 'Cracked screen? We fix it same day.',
            'price' => 150.00,
            'duration' => '45 minutes',
            'category_id' => $repairCat->id,
            'type' => 'repair',
            'requires_appointment' => true,
            'is_active' => true,
            'is_featured' => true,
            'included_items' => ['New screen (OEM quality)', 'Installation', '30-day warranty'],
            'requirements' => ['Device must power on', 'Bring device and charger'],
            'sort_order' => 1,
        ]);

        Service::firstOrCreate(['slug' => 'battery-replacement'], [
            'name' => 'Battery Replacement',
            'slug' => 'battery-replacement',
            'description' => 'Replace worn-out battery with new high-capacity cell',
            'short_description' => 'Phone dying fast? New battery in 30 mins.',
            'price' => 80.00,
            'duration' => '30 minutes',
            'category_id' => $repairCat->id,
            'type' => 'repair',
            'requires_appointment' => true,
            'is_active' => true,
            'included_items' => ['New battery (Grade A)', 'Installation', 'Battery health test'],
            'requirements' => ['Device must power on'],
            'sort_order' => 2,
        ]);

        Service::firstOrCreate(['slug' => 'dstv-installation'], [
            'name' => 'DStv Installation & Setup',
            'slug' => 'dstv-installation',
            'description' => 'Complete DStv dish installation, alignment, and decoder setup',
            'short_description' => 'Professional DStv installation',
            'price' => 200.00,
            'duration' => '2 hours',
            'category_id' => $repairCat->id,
            'type' => 'installation',
            'requires_appointment' => true,
            'is_active' => true,
            'included_items' => ['Dish installation', 'Signal alignment', 'Decoder setup', 'Channel scan'],
            'requirements' => ['Clear line of sight to satellite', 'Access to roof/balcony'],
            'sort_order' => 3,
        ]);

        // Training Course
        $course = TrainingCourse::firstOrCreate(['slug' => 'iphone-screen-repair-masterclass'], [
            'title' => 'iPhone Screen Repair Masterclass',
            'slug' => 'iphone-screen-repair-masterclass',
            'description' => 'Learn to professionally replace iPhone screens from iPhone 8 to 15 Pro Max. Hands-on practice with real devices.',
            'thumbnail' => null,
            'price' => 500.00,
            'level' => 'beginner',
            'duration_minutes' => 0,
            'is_published' => true,
            'is_free' => false,
            'category_id' => $trainingCat->id,
            'prerequisites' => ['Basic phone knowledge', 'Steady hands', 'Good eyesight'],
            'learning_outcomes' => [
                'Identify iPhone models and screen types',
                'Safely disassemble iPhone 8 through 15 Pro Max',
                'Replace LCD/OLED screens professionally',
                'Apply adhesive and waterproof seals correctly',
                'Test and calibrate replaced screens',
                'Troubleshoot common post-repair issues'
            ],
        ]);

        // Modules
        $module1 = TrainingModule::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Introduction & Tools'],
            [
                'course_id' => $course->id,
                'title' => 'Module 1: Introduction & Tools',
                'description' => 'Overview of iPhone repair, required tools, and safety procedures',
                'sort_order' => 1,
                'is_free_preview' => true,
            ]
        );

        $module2 = TrainingModule::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Screen Replacement Fundamentals'],
            [
                'course_id' => $course->id,
                'title' => 'Module 2: Screen Replacement Fundamentals',
                'description' => 'Step-by-step screen replacement for iPhone 8-11',
                'sort_order' => 2,
                'is_free_preview' => false,
            ]
        );

        $module3 = TrainingModule::firstOrCreate(
            ['course_id' => $course->id, 'title' => 'Advanced Models (12-15 Pro Max)'],
            [
                'course_id' => $course->id,
                'title' => 'Module 3: Advanced Models (12-15 Pro Max)',
                'description' => 'Face ID calibration, ceramic shield, and dynamic island repairs',
                'sort_order' => 3,
                'is_free_preview' => false,
            ]
        );

        // Videos
        TrainingVideo::firstOrCreate(
            ['module_id' => $module1->id, 'title' => 'Welcome & Course Overview'],
            [
                'module_id' => $module1->id,
                'title' => 'Welcome & Course Overview',
                'description' => 'Introduction to the course, what you\'ll learn, and certification details',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 600,
                'sort_order' => 1,
                'is_free_preview' => true,
                'resources' => [],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module1->id, 'title' => 'Essential Tools for iPhone Repair'],
            [
                'module_id' => $module1->id,
                'title' => 'Essential Tools for iPhone Repair',
                'description' => 'Pentalobe, tri-point, spudgers, suction cups, heat gun - what you need and why',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 900,
                'sort_order' => 2,
                'is_free_preview' => true,
                'resources' => [
                    ['name' => 'Tool List PDF', 'url' => '#'],
                    ['name' => 'Supplier Links', 'url' => '#'],
                ],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module1->id, 'title' => 'Safety & ESD Protection'],
            [
                'module_id' => $module1->id,
                'title' => 'Safety & ESD Protection',
                'description' => 'Anti-static precautions, battery safety, and workspace setup',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 480,
                'sort_order' => 3,
                'is_free_preview' => true,
                'resources' => [],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module2->id, 'title' => 'iPhone 8/SE Screen Replacement'],
            [
                'module_id' => $module2->id,
                'title' => 'iPhone 8/SE Screen Replacement',
                'description' => 'Complete walkthrough: removal, transfer, installation, testing',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 1800,
                'sort_order' => 1,
                'is_free_preview' => false,
                'resources' => [],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module2->id, 'title' => 'iPhone X/XS/11 Screen Replacement'],
            [
                'module_id' => $module2->id,
                'title' => 'iPhone X/XS/11 Screen Replacement',
                'description' => 'OLED screen handling, Face ID transfer, waterproof seal application',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 2100,
                'sort_order' => 2,
                'is_free_preview' => false,
                'resources' => [],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module3->id, 'title' => 'iPhone 12/13 Ceramic Shield Repair'],
            [
                'module_id' => $module3->id,
                'title' => 'iPhone 12/13 Ceramic Shield Repair',
                'description' => 'Stronger glass requires different technique - heat management and pressure',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 1500,
                'sort_order' => 1,
                'is_free_preview' => false,
                'resources' => [],
            ]
        );

        TrainingVideo::firstOrCreate(
            ['module_id' => $module3->id, 'title' => 'iPhone 14/15 Pro Max & Dynamic Island'],
            [
                'module_id' => $module3->id,
                'title' => 'iPhone 14/15 Pro Max & Dynamic Island',
                'description' => 'Pill-shaped cutout, sensor alignment, and back glass considerations',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => null,
                'duration_seconds' => 1800,
                'sort_order' => 2,
                'is_free_preview' => false,
                'resources' => [],
            ]
        );

        // Enroll student in course
        \App\Models\TrainingEnrollment::firstOrCreate(
            ['user_id' => $studentUser->id, 'course_id' => $course->id],
            [
                'user_id' => $studentUser->id,
                'course_id' => $course->id,
                'status' => 'active',
                'payment_status' => 'paid',
                'amount_paid' => 500.00,
                'payment_reference' => 'TRN-TEST-' . strtoupper(uniqid()),
                'enrolled_at' => now(),
            ]
        );

        $this->command->info('Test accounts created successfully!');
        $this->command->info('Admin: admin@jamkat.com / admin123');
        $this->command->info('Customer: customer@jamkat.com / customer123');
        $this->command->info('Student: student@jamkat.com / student123');
    }
}