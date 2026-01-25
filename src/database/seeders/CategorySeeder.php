<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'ファッション', '家電', 'インテリア', 'レディース', 'メンズ', 
            'コスメ', '本', 'ゲーム', 'おもちゃ', 'ベビー・キッズ', 
            'スポーツ', 'ハンドメイド', 'キッチン', 'レジャー'
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}