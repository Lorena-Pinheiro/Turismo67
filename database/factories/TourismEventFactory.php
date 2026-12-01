<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TourismEvent>
 */
class TourismEventFactory extends Factory
{
    protected $model = TourismEvent::class;

    public function definition(): array
    {
        return [
            'organizer_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'date' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'start_time' => '18:00',
            'end_time' => '21:00',
            'venue' => fake()->company(),
            'address' => fake()->address(),
            'image' => 'https://example.com/event.jpg',
            'ticket_type' => 'free',
            'price' => 0,
            'status' => 'pending',
            'featured' => false,
        ];
    }
}
