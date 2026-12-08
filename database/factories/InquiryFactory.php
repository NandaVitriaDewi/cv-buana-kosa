<?php

namespace Database\Factories;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'subject' => fake()->randomElement(['Pengadaan alat lab', 'Penawaran laptop kantor', 'Sewa mesin fotokopi']),
            'message' => fake()->paragraph(),
            'read_at' => null,
        ];
    }
}
