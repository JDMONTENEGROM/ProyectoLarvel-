<?php

namespace Database\Seeders;

use App\Models\IncapacityRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class IncapacityRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usar el admin creado por RolePermissionSeeder
        $user = User::where('email', 'admin@empresa.com')->first();
        if (! $user) {
            $user = User::factory()->create([
                'email' => 'admin@empresa.com',
                'name' => 'Administrador',
            ]);
        }

        $data = [
            [
                'employee_name' => 'Juan Pérez',
                'employee_id' => '1020304050',
                'start_date' => now()->subDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(5)->format('Y-m-d'),
                'incapacity_type' => 'enfermedad_general',
                'diagnosis' => 'Gripe severa con fiebre alta y malestar general.',
                'medical_support_file' => 'dummy_file_1.pdf',
                'additional_observations' => 'Paciente requiere reposo absoluto por 10 días.',
                'status' => 'approved',
                'user_id' => $user->id,
            ],
            [
                'employee_name' => 'María García',
                'employee_id' => '9080706050',
                'start_date' => now()->subDays(10)->format('Y-m-d'),
                'end_date' => now()->subDays(2)->format('Y-m-d'),
                'incapacity_type' => 'accidente_trabajo',
                'diagnosis' => 'Esguince de tobillo grado 2 durante labores de bodega.',
                'medical_support_file' => 'dummy_file_2.pdf',
                'additional_observations' => 'Se recomienda terapia física posterior al reposo.',
                'status' => 'approved',
                'user_id' => $user->id,
            ],
            [
                'employee_name' => 'Carlos Rodríguez',
                'employee_id' => '1122334455',
                'start_date' => now()->format('Y-m-d'),
                'end_date' => now()->addDays(15)->format('Y-m-d'),
                'incapacity_type' => 'enfermedad_profesional',
                'diagnosis' => 'Túnel carpiano bilateral debido a movimientos repetitivos.',
                'medical_support_file' => 'dummy_file_3.pdf',
                'additional_observations' => 'Pendiente de evaluación por especialista en ortopedia.',
                'status' => 'pending',
                'user_id' => $user->id,
            ],
            [
                'employee_name' => 'Ana Martínez',
                'employee_id' => '5544332211',
                'start_date' => now()->subDays(20)->format('Y-m-d'),
                'end_date' => now()->addDays(70)->format('Y-m-d'),
                'incapacity_type' => 'licencia_maternidad',
                'diagnosis' => 'Licencia de maternidad reglamentaria según ley vigente.',
                'medical_support_file' => 'dummy_file_4.pdf',
                'additional_observations' => 'Parto natural sin complicaciones.',
                'status' => 'approved',
                'user_id' => $user->id,
            ],
            [
                'employee_name' => 'Luis Hernández',
                'employee_id' => '6677889900',
                'start_date' => now()->subDays(2)->format('Y-m-d'),
                'end_date' => now()->addDays(1)->format('Y-m-d'),
                'incapacity_type' => 'enfermedad_general',
                'diagnosis' => 'Migraña crónica refractaria al tratamiento oral.',
                'medical_support_file' => 'dummy_file_5.pdf',
                'additional_observations' => 'Incapacidad por 3 días para manejo del dolor.',
                'status' => 'rejected',
                'user_id' => $user->id,
            ],
            [
                'employee_name' => 'Elena Torres',
                'employee_id' => '3344556677',
                'start_date' => now()->addDays(5)->format('Y-m-d'),
                'end_date' => now()->addDays(15)->format('Y-m-d'),
                'incapacity_type' => 'enfermedad_general',
                'diagnosis' => 'Cirugía programada de vesícula biliar.',
                'medical_support_file' => 'dummy_file_6.pdf',
                'additional_observations' => 'Procedimiento laparoscópico programado.',
                'status' => 'pending',
                'user_id' => $user->id,
            ],
        ];

        foreach ($data as $request) {
            IncapacityRequest::create($request);
        }
    }
}
