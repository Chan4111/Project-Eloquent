<?php

namespace Database\Seeders;

use App\Models\user;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json =File::get(path:'database/json/students.json');
        $students =collect(json_decode($json));

        $students->each(function($students){
            user::create([
                'name' => $students->name,
                'email' => $students->email,
                'age' => $students->age,
                'city' => $students->city,

            ]);
        });
    }
}
