<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSubtypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('role_subtypes')->insert([
            // Supplier subtypes
            ['role_id' => 3, 'subtype' => 'personal'],
            ['role_id' => 3, 'subtype' => 'corporate'],
            ['role_id' => 4, 'subtype' => 'kepala_dapur'],
            ['role_id' => 4, 'subtype' => 'gudang'],
            ['role_id' => 4, 'subtype' => 'admin_dapur'],
        ]);
    }
}
