<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

public function definition()
{
    return [
        'name' => $this->faker->word,
        'price' => $this->faker->randomNumber(4),
        'description' => $this->faker->sentence,
        'condition' => '良好',
        'user_id' => \App\Models\User::factory(),
    ];
}
}
