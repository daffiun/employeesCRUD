<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Jabatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_lengkap' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2006-12-30'),
            'alamat' => $this->faker->address(),
            'tanggal_masuk' => $this->faker->date('Y-m-d', '2025-06-30'),
            'department_id' => Department::inRandomOrder()->value('id'),
            'jabatan_id' => Jabatan::inRandomOrder()->value('id'),
            'status' => 'aktif',
        ];
    }
}
