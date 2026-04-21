<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear existing data
        MenuItem::truncate();
        MenuCategory::truncate();
        
        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Curries Category
        $curries = MenuCategory::create([
            'name' => 'Curries',
            'image' => 'img/curry.jpg'
        ]);
        MenuItem::create(['category_id' => $curries->id, 'name' => 'Paneer Butter Masala']);
        MenuItem::create(['category_id' => $curries->id, 'name' => 'Chole Batane']);
        MenuItem::create(['category_id' => $curries->id, 'name' => 'Mixed Veg Curry']);

        // Create Liquid Items Category
        $liquid = MenuCategory::create([
            'name' => 'Liquid Items',
            'image' => 'img/sambar.jpeg'
        ]);
        MenuItem::create(['category_id' => $liquid->id, 'name' => 'Sambar']);
        MenuItem::create(['category_id' => $liquid->id, 'name' => 'Charu']);
        MenuItem::create(['category_id' => $liquid->id, 'name' => 'Rasam']);

        // Create Dal Category
        $dal = MenuCategory::create([
            'name' => 'Dal',
            'image' => 'img/dal.jpg'
        ]);
        MenuItem::create(['category_id' => $dal->id, 'name' => 'Dal Tadka']);
        MenuItem::create(['category_id' => $dal->id, 'name' => 'Pappu Tomata']);
        MenuItem::create(['category_id' => $dal->id, 'name' => 'Mudha Pappu']);

        // Create Fry Category
        $fry = MenuCategory::create([
            'name' => 'Fry',
            'image' => 'img/fry.jpg'
        ]);
        MenuItem::create(['category_id' => $fry->id, 'name' => 'Potato Fry']);
        MenuItem::create(['category_id' => $fry->id, 'name' => 'Paneer Fry']);
        MenuItem::create(['category_id' => $fry->id, 'name' => 'Bhindi Fry']);

        // Create Pickles Category
        $pickles = MenuCategory::create([
            'name' => 'Pickles',
            'image' => 'img/about3.jpeg'
        ]);
        MenuItem::create(['category_id' => $pickles->id, 'name' => 'Mango']);
        MenuItem::create(['category_id' => $pickles->id, 'name' => 'Magaya']);
        MenuItem::create(['category_id' => $pickles->id, 'name' => 'Tomato']);
    }
}