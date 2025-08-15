<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;

class ReviewsSeeder extends Seeder
{
    public function run()
    {
        Review::insert([
            ['user_name'=>'John Doe','comment'=>'Amazing bus service, very comfortable!','rating'=>5],
            ['user_name'=>'Jane Smith','comment'=>'On time and friendly staff.','rating'=>4],
            ['user_name'=>'Ali Khan','comment'=>'Great Wi-Fi on the bus!','rating'=>5],
        ]);
    }
}

