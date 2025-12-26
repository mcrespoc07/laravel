<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,        // Título aleatorio
            'content' => $this->faker->paragraph(3),  // Contenido con 3 párrafos
        ];
    }
}

