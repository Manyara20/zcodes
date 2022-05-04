<?php

namespace Database\Seeders;
use App\Models\Company;
use Faker\Factory;
use Illuminate\Database\Seeder;

class CompaniesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Factory::create();

        foreach(range(1, 4) as $id)
        {
            $company = Company::create(['name' => $faker->unique()->company]);
            $company->addMedia(public_path('img/post.png'))->preservingOriginal()->toMediaCollection('logo');
        }
    }
}
