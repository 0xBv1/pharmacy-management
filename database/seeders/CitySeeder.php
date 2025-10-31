<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['name' => ['ar' => 'الرياض', 'en' => 'Riyadh']],
            ['name' => ['ar' => 'جدة', 'en' => 'Jeddah']],
            ['name' => ['ar' => 'الدمام', 'en' => 'Dammam']],
            ['name' => ['ar' => 'مكة المكرمة', 'en' => 'Makkah']],
            ['name' => ['ar' => 'المدينة المنورة', 'en' => 'Madinah']],
            ['name' => ['ar' => 'الطائف', 'en' => 'Taif']],
            ['name' => ['ar' => 'أبها', 'en' => 'Abha']],
            ['name' => ['ar' => 'خميس مشيط', 'en' => 'Khamis Mushait']],
            ['name' => ['ar' => 'الخبر', 'en' => 'Khobar']],
            ['name' => ['ar' => 'حائل', 'en' => 'Hail']],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}
