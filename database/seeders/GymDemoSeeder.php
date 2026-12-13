<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Database\Seeder;

class GymDemoSeeder extends Seeder
{
    private const MONTHLY_FEE = 35000;

    private const GIVEN_NAMES = [
        'Mateo', 'Valentino', 'Santiago', 'Bruno', 'Thiago', 'Lautaro', 'Joaquín', 'Franco',
        'Lucas', 'Ramiro', 'Nicolás', 'Federico', 'Tomás', 'Ignacio', 'Gonzalo', 'Facundo',
        'Martina', 'Delfina', 'Camila', 'Valentina', 'Sofía', 'Isabella', 'Micaela',
        'Julieta', 'Agustina', 'Milagros', 'Rocío', 'Abril', 'Antonella', 'Luana',
    ];

    private const FAMILY_NAMES = [
        'García', 'Fernández', 'Rodríguez', 'González', 'López', 'Martínez', 'Díaz',
        'Pérez', 'Romero', 'Sánchez', 'Álvarez', 'Torres', 'Ruiz', 'Ramírez', 'Flores',
        'Acosta', 'Benítez', 'Medina', 'Herrera', 'Aguirre', 'Molina', 'Ojeda',
        'Ferreyra', 'Cabrera', 'Ríos', 'Juárez', 'Peralta', 'Sosa',
    ];

    public function run(): void
    {
        $students = $this->seedStudents();
        $this->seedPayments($students);
        $this->seedAttendances($students);
    }

    private function seedStudents()
    {
        $usedNames = [];
        $students = collect();

        while ($students->count() < 28) {
            $givenName = self::GIVEN_NAMES[array_rand(self::GIVEN_NAMES)];
            $familyName = self::FAMILY_NAMES[array_rand(self::FAMILY_NAMES)];
            $key = "{$givenName} {$familyName}";

            if (isset($usedNames[$key])) {
                continue;
            }
            $usedNames[$key] = true;

            $slug = mb_strtolower($givenName) . '.' . mb_strtolower($familyName);
            $email = $slug . random_int(1, 99) . '@gmail.com';

            $dni = (string) random_int(24000000, 47000000);
            if (Student::where('dni', $dni)->exists() || Student::where('email', $email)->exists()) {
                continue;
            }

            $students->push(Student::create([
                'dni' => $dni,
                'given_name' => $givenName,
                'family_name' => $familyName,
                'email' => $email,
                'birthdate' => now()->subYears(random_int(18, 55))->subDays(random_int(0, 364))->toDateString(),
                'state' => random_int(1, 100) <= 92,
            ]));
        }

        return $students;
    }

    private function seedPayments($students): void
    {
        foreach ($students as $index => $student) {
            // Historial: últimos 3 meses completos, todos pagos
            foreach ([3, 2, 1] as $monthsAgo) {
                Payment::create([
                    'student_id' => $student->id,
                    'amount' => self::MONTHLY_FEE - $monthsAgo * 2000,
                    'due_date' => now()->subMonths($monthsAgo)->startOfMonth()->addDays(9),
                    'payment_date' => now()->subMonths($monthsAgo)->startOfMonth()->addDays(random_int(2, 14)),
                    'is_paid' => true,
                    'payment_method' => $this->randomMethod(),
                ]);
            }

            // Mes actual: deja deudores (~25%)
            $paidThisMonth = $index % 4 !== 3 && $student->state;
            if (! $paidThisMonth) {
                Payment::create([
                    'student_id' => $student->id,
                    'amount' => self::MONTHLY_FEE,
                    'due_date' => now()->startOfMonth()->addDays(9),
                    'payment_date' => null,
                    'is_paid' => false,
                    'payment_method' => null,
                ]);

                continue;
            }

            $maxDay = max(1, min(now()->day - 1, 20));
            Payment::create([
                'student_id' => $student->id,
                'amount' => self::MONTHLY_FEE,
                'due_date' => now()->startOfMonth()->addDays(9),
                'payment_date' => now()->startOfMonth()->addDays(random_int(0, $maxDay)),
                'is_paid' => true,
                'payment_method' => $this->randomMethod(),
            ]);
        }
    }

    private function seedAttendances($students): void
    {
        // Últimas dos semanas: asistencia aleatoria por día
        foreach ($students as $student) {
            for ($daysAgo = 13; $daysAgo >= 1; $daysAgo--) {
                if (random_int(1, 100) > 45) {
                    continue;
                }

                Attendance::create([
                    'student_id' => $student->id,
                    'check_in_at' => now()->subDays($daysAgo)->setTime(random_int(7, 21), [0, 15, 30, 45][random_int(0, 3)]),
                ]);
            }
        }

        // Hoy: un grupo variable ya hizo check-in
        $maxHour = max(8, (int) now()->format('H'));
        $active = $students->filter(fn ($s) => $s->state);

        $active->shuffle()->take(random_int(max(5, (int) ($active->count() * 0.35)), max(6, (int) ($active->count() * 0.45))))
            ->each(function ($student) use ($maxHour) {
                Attendance::create([
                    'student_id' => $student->id,
                    'check_in_at' => today()->setTime(random_int(7, $maxHour), [0, 15, 30, 45][random_int(0, 3)]),
                ]);
            });
    }

    private function randomMethod(): string
    {
        return ['efectivo', 'transferencia', 'transferencia', 'tarjeta'][random_int(0, 3)];
    }
}
