<?php
// database/factories/ComplaintFactory.php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplaintFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'proses', 'selesai', 'ditolak']);

        $isFinished = in_array($status, ['selesai', 'ditolak']);

        return [
            'user_id' => User::where('role', 'user')->inRandomOrder()->first()?->id
                ?? User::factory(),
            'category_id' => Category::where('is_sensitive', false)->inRandomOrder()->first()?->id
                ?? Category::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(3),
            'photo' => null,
            'status' => $status,
            'admin_response' => $isFinished
                ? fake()->randomElement([
                    'Terima kasih atas laporannya, masalah sudah ditindaklanjuti oleh petugas.',
                    'Pengaduan tidak dapat diproses karena tidak menyertakan bukti/lokasi yang jelas.',
                    'Sudah kami perbaiki, mohon dicek kembali kondisinya.',
                ])
                : null,
            'responded_at' => $isFinished ? fake()->dateTimeBetween('-2 weeks', 'now') : null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => 'pending',
            'admin_response' => null,
            'responded_at' => null,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'status' => 'selesai',
            'admin_response' => 'Terima kasih atas laporannya, sudah ditindaklanjuti.',
            'responded_at' => now(),
        ]);
    }
}