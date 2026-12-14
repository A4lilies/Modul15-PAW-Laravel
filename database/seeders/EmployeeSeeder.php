<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;


class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
        {
            DB::table('employees')->insert([
                [
                    'firstname' => 'Ary',
                    'lastname' => 'Julie',
                    'email'=> 'arjuliee09@gmail.com',
                    'age' => 19,
                    'position_id' => 1
                ],
                [
                    'firstname' => 'Rama',
                    'lastname' => 'Deniswara',
                    'email'=> 'cacingkrye@gmail.com',
                    'age' => 19,
                    'position_id' => 2
                ],
                [
                    'firstname' => 'Calista',
                    'lastname' => 'Loviani',
                    'email'=> 'lovedovey@gmail.com',
                    'age' => 18,
                    'position_id' => 3
                ],
        ]);
        // FACTORY
        Employee::factory()
            ->count(200)
            ->recycle(Position::all())
            ->create();
    }
}
