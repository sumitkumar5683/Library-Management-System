<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Setting;
use App\Models\Category;
use App\Models\FeeType;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin user
        User::firstOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // Create default settings
        $defaultSettings = [
            ['key' => 'library_name', 'value' => 'My Private Library', 'type' => 'string'],
            ['key' => 'fine_per_day', 'value' => '5', 'type' => 'number'],
            ['key' => 'default_loan_days', 'value' => '14', 'type' => 'number'],
            ['key' => 'max_books_standard', 'value' => '5', 'type' => 'number'],
            ['key' => 'max_books_premium', 'value' => '10', 'type' => 'number'],
            ['key' => 'max_books_student', 'value' => '3', 'type' => 'number'],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type']]
            );
        }

        // Create default categories
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction', 'description' => 'Novels, short stories, and imaginative literature'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction', 'description' => 'Factual books, biographies, and educational content'],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Scientific books covering physics, chemistry, biology, etc.'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Computer science, programming, and tech-related books'],
            ['name' => 'History', 'slug' => 'history', 'description' => 'Books about historical events and eras'],
            ['name' => 'Philosophy', 'slug' => 'philosophy', 'description' => 'Philosophical texts and thought-provoking literature'],
            ['name' => 'Self-Help', 'slug' => 'self-help', 'description' => 'Personal development and motivational books'],
            ['name' => 'Children', 'slug' => 'children', 'description' => 'Books for children and young readers'],
            ['name' => 'Reference', 'slug' => 'reference', 'description' => 'Dictionaries, encyclopedias, and reference materials'],
            ['name' => 'Magazines', 'slug' => 'magazines', 'description' => 'Periodicals and magazine collections'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Create default fee types
        $feeTypes = [
            ['name' => 'Library Membership Fee', 'slug' => 'library-membership', 'amount' => 500.00, 'frequency' => 'yearly', 'description' => 'Annual membership fee for library access'],
            ['name' => 'Registration Fee', 'slug' => 'registration', 'amount' => 100.00, 'frequency' => 'one_time', 'description' => 'One-time registration fee for new members'],
            ['name' => 'Lost Book Penalty', 'slug' => 'lost-book', 'amount' => 0.00, 'frequency' => 'one_time', 'description' => 'Penalty for lost or damaged books'],
            ['name' => 'Late Return Fine', 'slug' => 'late-return', 'amount' => 0.00, 'frequency' => 'one_time', 'description' => 'Fine for books returned after due date'],
            ['name' => 'Magazine Subscription', 'slug' => 'magazine-subscription', 'amount' => 200.00, 'frequency' => 'monthly', 'description' => 'Monthly magazine subscription fee'],
            ['name' => 'Premium Membership', 'slug' => 'premium-membership', 'amount' => 1000.00, 'frequency' => 'yearly', 'description' => 'Premium membership with extended borrowing limits'],
        ];

        foreach ($feeTypes as $feeType) {
            FeeType::firstOrCreate(
                ['slug' => $feeType['slug']],
                $feeType
            );
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Default admin credentials:');
        $this->command->info('Email: admin@library.com');
        $this->command->info('Password: password');
    }
}

