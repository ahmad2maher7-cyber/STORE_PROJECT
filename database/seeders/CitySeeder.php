<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'غزة', 'status' => 'vailable'],
            ['name' => 'خانيونس', 'status' => 'vailable'],
            ['name' => 'رفح', 'status' => 'vailable'],
            ['name' => 'شمال غزة', 'status' => 'vailable'],
            ['name' => 'جباليا', 'status' => 'vailable'],
            ['name' => 'بيت لاهيا', 'status' => 'vailable'],
            ['name' => 'بيت حانون', 'status' => 'vailable'],
            ['name' => 'دير البلح', 'status' => 'vailable'],
            ['name' => 'النصيرات', 'status' => 'vailable'],
            ['name' => 'البريج', 'status' => 'vailable'],
            ['name' => 'المغازي', 'status' => 'vailable'],
            ['name' => 'الزوائدة', 'status' => 'vailable'],
            ['name' => 'بني سهيلا', 'status' => 'vailable'],
            ['name' => 'عبسان الكبيرة', 'status' => 'vailable'],
            ['name' => 'عبسان الصغيرة', 'status' => 'vailable'],
            ['name' => 'القرارة', 'status' => 'vailable'],
            ['name' => 'خزاعة', 'status' => 'vailable'],
            ['name' => 'الفخاري', 'status' => 'vailable'],
            ['name' => 'الشوكة', 'status' => 'vailable'],
            ['name' => 'وادي غزة (جحر الديك)', 'status' => 'vailable'],
        ];

        foreach ($cities as $city) {

            City::updateOrCreate(
                ['name' => $city['name']],
                ['status' => $city['status']]
            )};
    }
}