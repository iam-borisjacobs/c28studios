<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'project_id' => null,
            'author_name' => $this->faker->name(),
            'author_role' => $this->faker->jobTitle(),
            'company' => $this->faker->company(),
            'quote' => $this->faker->paragraph(),
            'is_verified' => true,
            'is_published' => true,
            'sort_order' => 1,
        ];
    }
}
