<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $queue = 1;

    public function definition(): array
    {
        return [
            'class_name' => 'Kelas ' . self::$queue++,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
