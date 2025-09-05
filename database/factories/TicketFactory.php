<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $statuses = ['open', 'pending', 'resolved'];
        $categories = ['billing', 'technical', 'sales', 'general', null];
        
        return [
            'subject' => $this->faker->sentence(),
            'body' => $this->faker->paragraphs(3, true),
            'status' => $this->faker->randomElement($statuses),
            'category' => $this->faker->randomElement($categories),
            'explanation' => $this->faker->optional(0.7)->sentence(),
            'confidence' => $this->faker->optional(0.7)->randomFloat(2, 0.5, 0.99),
            'note' => $this->faker->optional(0.4)->paragraph(),
        ];
    }
}