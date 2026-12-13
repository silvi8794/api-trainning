<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'dni' => ['required', 'string'],
        ], [
            'dni.required' => 'Ingresá el DNI del socio.',
        ]);

        $student = Student::where('dni', preg_replace('/[^0-9]/', '', $request->input('dni')))->first();

        if (! $student) {
            return back()->withErrors(['dni' => 'No se encontró ningún socio con ese DNI.']);
        }

        $alreadyCheckedIn = Attendance::where('student_id', $student->id)
            ->whereDate('check_in_at', today())
            ->exists();

        if ($alreadyCheckedIn) {
            return back()->with('success', "{$student->given_name} {$student->family_name} ya había registrado su asistencia hoy.");
        }

        Attendance::create([
            'student_id' => $student->id,
            'check_in_at' => now(),
        ]);

        return back()->with('success', "Asistencia registrada: {$student->given_name} {$student->family_name}.");
    }
}
