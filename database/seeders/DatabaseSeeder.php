<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Settings;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        //Settings
        Settings::truncate();
        foreach (SETTINGS as $key => $value)
        {
            $model = new Settings();
            $model->name = $key;
            $model->value = $value;
            $model->save();
        }

        //Super Admin
        Role::truncate();
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::create([
            'name' => 'admin',
            'email' => 'superadmin@pronero.in',
            'mobile' => '7828796979',
            'user_type' => User::USER_TYPE_ADMIN,
            'status' => '1',
            'password' => bcrypt('Meta@190712'),
            'email_verified_at' => NOW(),
        ]);
        $admin->roles()->attach($adminRole);

        //Country-state-city seeder
        DB::table('city')->truncate();
        DB::table('state')->truncate();
        DB::table('country')->truncate();
        $sqlFilePath = base_path('sql/country-state-city.sql');
        $sqlContent = file_get_contents($sqlFilePath);
        DB::unprepared($sqlContent);

        //Email Templates
        DB::table('email_template')->truncate();
        $sqlFilePath = base_path('sql/email_template.sql');
        $sqlContent = file_get_contents($sqlFilePath);
        DB::unprepared($sqlContent);

        //Category
        $categories = [
            "Retail and Shops" => [
                "Grocery Stores",
                "Clothing Stores",
                "Electronics Retailers",
                "Footwear Shops",
                "Hardware Stores",
                "Mobile Phone Shops",
                "Stationery Stores",
                "Toy Stores",
                "Jewelry Shops",
                "Furniture Stores",
                "Cosmetics Shops",
                "Bookstores"
            ],
            "Food and Hospitality" => [
                "Restaurants",
                "Cafes",
                "Hotels",
                "Fast-Food Chains",
                "Bakeries",
                "Catering Services",
                "Food Delivery Services",
                "Event Venues",
                "Sweet Shops",
                "Ice Cream Parlors"
            ],
            "Professional Services" => [
                "Hospitals",
                "Clinics",
                "Doctors' Practices",
                "Dental Clinics",
                "Law Firms",
                "Accounting Firms",
                "IT Companies",
                "Marketing Agencies",
                "Advertising Agencies",
                "Consultancy Firms",
                "Financial Services Providers"
            ],
            "Educational Institutions" => [
                "Schools",
                "Colleges",
                "Coaching Centers",
                "Training Institutes",
                "Universities",
                "Libraries"
            ],
            "Manufacturing and Industry" => [
                "Automobile Manufacturers",
                "Textile Mills",
                "Chemical Plants",
                "Construction Companies",
                "Mining Operations",
                "Steel Mills",
                "Electronics Manufacturing",
                "Pharmaceutical Manufacturers",
                "Renewable Energy"
            ],
            "Transportation and Logistics" => [
                "Transport Companies",
                "Freight Forwarders",
                "Warehousing Services",
                "Courier and Delivery Services",
                "Taxi Services",
                "Logistics Providers",
                "Shipping Companies"
            ]
        ];

        Category::truncate();
        SubCategory::truncate();
        foreach ($categories as $categoryName => $subScategories)
        {
            $category = Category::create(
                [
                    'name' => $categoryName,
                    'slug' => Str::slug($categoryName),
                    'status' => '1',
                ]
            );

            foreach ($subScategories as $subcategoryName)
            {
                SubCategory::create(
                    [
                        'category_id' => $category->id,
                        'name' => $subcategoryName,
                        'slug' => Str::slug($categoryName),
                    ]
                );
            }
        }
    }
}
