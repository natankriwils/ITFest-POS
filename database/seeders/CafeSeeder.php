<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('categories')->truncate();
        DB::table('products')->truncate();
        DB::table('shifts')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Manajer Cafe']);
        $cashierRole = Role::create(['name' => 'kasir', 'display_name' => 'Kasir Utama']);

        User::create([
            'role_id' => $adminRole->id,
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);

        User::create([
            'role_id' => $cashierRole->id,
            'name' => 'Nathan Admin',
            'email' => 'tristanathanaurell@gmail.com',
            'password' => Hash::make('Admin310'),
            'is_active' => true,
        ]);

        DB::table('shifts')->insert([
            'id' => 1,
            'user_id' => 1, 
            'start_time' => now(),
            'end_time' => null,
            'starting_cash' => 500000.00, 
            'ending_cash' => null,
            'difference' => null,
            'status' => 'open',
            'notes' => 'Shift pagi dimulai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $mie = Category::create(['name' => 'Mie', 'slug' => 'mie', 'is_active' => true]);
        $minuman = Category::create(['name' => 'Minuman', 'slug' => 'minuman', 'is_active' => true]);
        $cemilan = Category::create(['name' => 'Cemilan', 'slug' => 'cemilan', 'is_active' => true]);

        Product::create([
            'category_id' => $mie->id,
            'name' => 'Pop Mie',
            'slug' => 'pop-mie',
            'base_price' => 8000,
            'image' => 'popmie.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $mie->id,
            'name' => 'Telur Rebus',
            'slug' => 'telur-rebus',
            'base_price' => 5000,
            'image' => 'telur.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Minuman Sachet',
            'slug' => 'minuman-sachet',
            'base_price' => 5000,
            'image' => 'sachet.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'name' => 'Air Putih',
            'slug' => 'air-putih',
            'base_price' => 3000,
            'image' => 'airputih.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cemilan->id,
            'name' => 'Rolls',
            'slug' => 'rolls',
            'base_price' => 8000,
            'image' => 'rolls.jpg',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cemilan->id,
            'name' => 'Pilus',
            'slug' => 'pilus',
            'base_price' => 5000,
            'image' => 'pilus.jpg',
            'is_active' => true,
        ]);
    }
}