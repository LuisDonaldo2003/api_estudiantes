<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StudentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now()->toDateTimeString();

        $students = [
            ['name' => 'María Fernanda Ríos', 'email' => 'maria.rios@example.com', 'age' => 21, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Carlos Eduardo Vargas', 'email' => 'carlos.vargas@example.com', 'age' => 23, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Lucía Fernández Gómez', 'email' => 'lucia.fernandez@example.com', 'age' => 20, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Diego Alejandro Morales', 'email' => 'diego.morales@example.com', 'age' => 24, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Valentina Castro Pérez', 'email' => 'valentina.castro@example.com', 'age' => 22, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Mateo Ignacio López', 'email' => 'mateo.lopez@example.com', 'age' => 25, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Isabella Martínez Ruiz', 'email' => 'isabella.martinez@example.com', 'age' => 19, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Santiago Ramírez Ortega', 'email' => 'santiago.ramirez@example.com', 'age' => 26, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Adriana Beltrán Silva', 'email' => 'adriana.beltran@example.com', 'age' => 22, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Andrés Felipe Torres', 'email' => 'andres.torres@example.com', 'age' => 23, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('students')->insert($students);
    }
}
