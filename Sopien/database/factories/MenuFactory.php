<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Menu;
use Faker\Generator as Faker;

$factory->define(Menu::class, function (Faker $faker) {
    return [
        //
        'food_name' => $faker->word,
        'menu_category' => $faker->menu_category,
        'description' =>  $faker->sentence,
        'price' => $faker->price,
        'image' =>  $faker->image('images',400,300)
    ];
});
