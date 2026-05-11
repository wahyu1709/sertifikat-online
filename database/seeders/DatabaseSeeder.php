<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Language;
use App\Models\ParticipantRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin Users
        User::create([
            'name' => 'Administrator FIK',
            'email' => 'admin@fik.ui.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Admin Sertifikat',
            'email' => 'sertifikat@fik.ui.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Languages
        Language::create(['name' => 'Indonesia', 'code' => 'id', 'is_active' => true]);
        Language::create(['name' => 'English', 'code' => 'en', 'is_active' => true]);

        // Create Participant Roles
        ParticipantRole::create(['name' => 'Peserta', 'code' => 'peserta', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Ketua', 'code' => 'ketua', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Sekretaris', 'code' => 'sekretaris', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Narasumber', 'code' => 'narasumber', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Pembicara', 'code' => 'pembicara', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Panitia', 'code' => 'panitia', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Moderator', 'code' => 'moderator', 'is_active' => true]);
        ParticipantRole::create(['name' => 'Fasilitator', 'code' => 'fasilitator', 'is_active' => true]);
    }
}
