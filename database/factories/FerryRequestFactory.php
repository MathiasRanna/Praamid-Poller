<?php

namespace Database\Factories;

use App\Models\FerryRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FerryRequest>
 */
class FerryRequestFactory extends Factory
{
    protected $model = FerryRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $timeFrom = fake()->time('H:i');
        $timeTo = fake()->time('H:i');
        
        // Ensure time_to is after time_from
        if ($timeTo <= $timeFrom) {
            $timeTo = date('H:i', strtotime($timeFrom . ' +' . fake()->numberBetween(1, 6) . ' hours'));
        }

        return [
            'user_id' => User::factory(),
            'ferry_date' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'route' => fake()->randomElement([
                'Heltermaa (Hiiumaa) → Rohuküla (Mandri-Eesti)',
                'Rohuküla (Mandri-Eesti) → Heltermaa (Hiiumaa)',
                'Kuivastu (Muhu ja Saaremaa) → Virtsu (Mandri-Eesti)',
                'Virtsu (Mandri-Eesti) → Kuivastu (Muhu ja Saaremaa)',
            ]),
            'time_from' => $timeFrom,
            'time_to' => $timeTo,
            'vehicle_type' => fake()->randomElement(['car', 'truck']),
            'locale' => fake()->randomElement(['en', 'et']),
            'notified' => false,
        ];
    }
}

