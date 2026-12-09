<?php

namespace Database\Factories;

use App\Models\AppointmentRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AppointmentRequest>
 */
class AppointmentRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'prospect_name' => fake()->name(),
            'prospect_email' => fake()->unique()->safeEmail(),
            'prospect_phone' => '06 12 34 56 78',
            'message' => 'Nous souhaitons une démonstration de la suite InfoTools.',
            'preferred_at' => now()->addWeek()->setTime(10, 0),
            'status' => AppointmentRequest::STATUS_REQUESTED,
        ];
    }
}
