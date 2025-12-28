<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GradeSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('grades')->insert([
            ['id' => 1,  'name' => 'Grade 1',  'level' => 'Primary',   'order_no' => 1,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 2,  'name' => 'Grade 2',  'level' => 'Primary',   'order_no' => 2,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 3,  'name' => 'Grade 3',  'level' => 'Primary',   'order_no' => 3,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 4,  'name' => 'Grade 4',  'level' => 'Primary',   'order_no' => 4,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 5,  'name' => 'Grade 5',  'level' => 'Primary',   'order_no' => 5,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 6,  'name' => 'Grade 6',  'level' => 'Primary',   'order_no' => 6,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 7,  'name' => 'Grade 7',  'level' => 'Primary',   'order_no' => 7,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 8,  'name' => 'Grade 8',  'level' => 'Primary',   'order_no' => 8,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 9,  'name' => 'Grade 9',  'level' => 'Secondary', 'order_no' => 9,  'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'name' => 'Grade 10', 'level' => 'Secondary', 'order_no' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'name' => 'Grade 11', 'level' => 'Secondary', 'order_no' => 11, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'name' => 'Grade 12', 'level' => 'Secondary', 'order_no' => 12, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
