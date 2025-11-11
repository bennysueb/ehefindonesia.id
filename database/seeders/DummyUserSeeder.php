<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Spatie\Permission\Models\Role; // <-- Kita tidak perlu ini lagi
use Carbon\Carbon;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. (Dihapus) Ambil role 'user'
        // $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // 2. Password default
        $defaultPassword = Hash::make('password');

        // 3. Path ke file CSV
        $csvPath = database_path('seeders/csv/dummy_users.csv');
        if (!file_exists($csvPath) || !is_readable($csvPath)) {
            $this->command->error("File CSV tidak ditemukan di $csvPath");
            return;
        }

        // 4. Buka file CSV
        $handle = fopen($csvPath, 'r');
        fgetcsv($handle); // Lewati header

        // 5. Loop setiap baris data
        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {

            $email = $row[1];

            // 6. Cek apakah pengguna sudah ada
            if (!User::where('email', $email)->exists()) {

                // 7. Kumpulkan data negara tujuan
                $destinations = [];
                for ($i = 9; $i <= 13; $i++) {
                    if (!empty($row[$i])) {
                        $destinations[] = $row[$i];
                    }
                }

                // 8. Buat array untuk data profil JSON
                $profileData = [
                    'date_of_birth' => $row[3],
                    'gender' => $row[4],
                    'country' => $row[5],
                    'city' => $row[6],
                    'is_in_indonesia' => ($row[5] == 'Indonesia'),
                    'last_education' => $row[7],
                    'study_plan' => $row[8],
                    'study_destination' => $destinations,
                    'info_source' => 'Social Media',
                    'info_source_other' => '',
                    'consents' => [
                        'ehef' => true,
                        'embassy' => true,
                        'sponsor' => true,
                    ]
                ];

                // 9. Buat pengguna baru TANPA role
                User::create([
                    'name' => $row[0],
                    'email' => $email,
                    'password' => $defaultPassword,
                    'email_verified_at' => now(),
                    'phone_number' => $row[2],
                    'profile_data' => $profileData,
                ]); // <-- HAPUS BAGIAN ->assignRole($userRole); DARI SINI

                $this->command->info("Berhasil membuat user: {$row[0]} ($email) (tanpa role)");
            } else {
                $this->command->warn("User dengan email $email sudah ada, dilewati.");
            }
        }

        fclose($handle);
    }
}
