<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrera;
use App\Models\Estudiante;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $carrera1 = Carrera::create([
            'nombre' => 'Ingeniería en Sistemas',
            'codigo' => 'INF01',
            'descripcion' => 'Programa académico enfocado en desarrollo de software y tecnologías de la información.'
        ]);

        $carrera2 = Carrera::create([
            'nombre' => 'Ingeniería Industrial',
            'codigo' => 'IND02',
            'descripcion' => 'Carrera dedicada a la optimización de procesos y recursos en empresas.'
        ]);

        $carrera3 = Carrera::create([
            'nombre' => 'Administración de Empresas',
            'codigo' => 'ADM03',
            'descripcion' => 'Formación en gestión empresarial, finanzas y recursos humanos.'
        ]);

        Estudiante::create([
            'nombre' => 'Juan Pérez García',
            'correo' => 'juan.perez@example.com',
            'carrera_id' => $carrera1->id,
            'semestre' => 3
        ]);

        Estudiante::create([
            'nombre' => 'María López Martínez',
            'correo' => 'maria.lopez@example.com',
            'carrera_id' => $carrera1->id,
            'semestre' => 5
        ]);

        Estudiante::create([
            'nombre' => 'Carlos Rodríguez Sánchez',
            'correo' => 'carlos.rodriguez@example.com',
            'carrera_id' => $carrera1->id,
            'semestre' => 4
        ]);

        Estudiante::create([
            'nombre' => 'Ana González Ruiz',
            'correo' => 'ana.gonzalez@example.com',
            'carrera_id' => $carrera2->id,
            'semestre' => 2
        ]);

        Estudiante::create([
            'nombre' => 'Diego Ramírez Torres',
            'correo' => 'diego.ramirez@example.com',
            'carrera_id' => $carrera2->id,
            'semestre' => 6
        ]);

        Estudiante::create([
            'nombre' => 'Laura Fernández López',
            'correo' => 'laura.fernandez@example.com',
            'carrera_id' => $carrera3->id,
            'semestre' => 1
        ]);

        Estudiante::create([
            'nombre' => 'Roberto Jiménez Díaz',
            'correo' => 'roberto.jimenez@example.com',
            'carrera_id' => $carrera3->id,
            'semestre' => 3
        ]);
    }
}
