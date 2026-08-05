<?php
// database/seeders/ComplaintSeeder.php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada minimal 5 user siswa untuk demo
        if (User::where('role', 'user')->count() < 5) {
            User::factory()->count(5)->create();
        }

        Complaint::factory()->count(15)->create();

        // Tambahan yang pasti pending untuk uji alur admin
        Complaint::factory()->count(3)->pending()->create();
    }
}