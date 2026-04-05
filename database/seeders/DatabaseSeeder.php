<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('roles')->insert([
            [

                'nama_role' => 'super_admin',

            ],
        ]);
        DB::table('roles')->insert([
            [

                'nama_role' => 'admin',

            ],
        ]);
        DB::table('roles')->insert([
            [

                'nama_role' => 'kasir',

            ],
        ]);
        DB::table('tb_user')->insert([
            [
                'id_role' => 1,
                'username' => 'superamin',
                'password' => Hash::make('admin123'),
                'nama_lengkap' => 'Super Admin',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        DB::table('tb_sekolah')->insert([
            [

                'kode_sekolah' => 'kjks',
                'nama_sekolah' => 'SMKN 2 TASIK',

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
