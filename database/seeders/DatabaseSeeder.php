<?php

namespace Database\Seeders;
use App\Models\Productmodel;
use App\Models\Category;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       

        $cat1 = Category::create(['name' => 'Electronics']);
        $cat2 = Category::create(['name' => 'Books']);

        Product::create(['name' => 'Laptop', 'price' => 1000.00, 'category_id' => $cat1->id]);
        Product::create(['name' => 'Phone', 'price' => 500.00, 'category_id' => $cat1->id]);
        Product::create(['name' => 'Book1', 'price' => 20.00, 'category_id' => $cat2->id]);
        Product::create(['name' => 'Book2', 'price' => 30.00, 'category_id' => $cat2->id]);
    }
    
}
