<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Services\StudentService;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index(Request $request)
    {
        $query = Student::with('payments');

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('given_name', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%")
                  ->orWhere('dni', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('family_name')->orderBy('given_name')->get();

        $upToDateIds = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->where('is_paid', true)
            ->pluck('student_id')
            ->all();

        return view('socios.index', compact('students', 'upToDateIds'));
    }

    public function create()
    {
        return view('socios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dni' => ['required', 'digits_between:7,8', 'unique:students,dni'],
            'given_name' => ['required', 'string', 'max:255'],
            'family_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'birthdate' => ['required', 'date', 'before:today'],
        ], [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits_between' => 'El DNI debe tener entre 7 y 8 dígitos.',
            'dni.unique' => 'Ya existe un socio con ese DNI.',
            'given_name.required' => 'El nombre es obligatorio.',
            'family_name.required' => 'El apellido es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Ingresá un email válido.',
            'email.unique' => 'Ya existe un socio con ese email.',
            'birthdate.required' => 'La fecha de nacimiento es obligatoria.',
            'birthdate.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        $data['state'] = $request->boolean('state', true);

        $student = $this->studentService->createStudent($data);

        if (! $student) {
            return back()->withInput()->withErrors(['general' => 'No se pudo registrar el socio. Revisá los logs.']);
        }

        return redirect()
            ->route('students.index')
            ->with('success', "Socio {$student->given_name} {$student->family_name} registrado correctamente.");
    }
}
