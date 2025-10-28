<?php

namespace Database\Factories;

use Doctrine\Inflector\Rules\Word;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $words = fake()->unique()->words(2);
        $name = implode('', $words);
        return [
            'name' => $name ,
            'slug' => Str::slug($name),
        ];
    }
}
