<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Services\PaymentService;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $query = Payment::with('student');

        if ($request->input('estado') === 'pendiente') {
            $query->where(function ($q) {
                $q->where('is_paid', false)->orWhereNull('payment_date');
            });
        }

        $payments = $query->orderByDesc('due_date')->orderByDesc('id')->get();

        return view('pagos.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $students = Student::where('state', true)->orderBy('family_name')->get();

        return view('pagos.create', [
            'students' => $students,
            'selectedStudentId' => $request->input('student_id'),
            'dueDateDefault' => now()->startOfMonth()->addDays(9)->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['required', 'date'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['required', 'in:efectivo,transferencia,tarjeta'],
        ], [
            'student_id.required' => 'Seleccioná un socio.',
            'student_id.exists' => 'El socio seleccionado no existe.',
            'amount.required' => 'El monto es obligatorio.',
            'amount.min' => 'El monto debe ser mayor a cero.',
            'due_date.required' => 'La fecha de vencimiento es obligatoria.',
            'payment_method.required' => 'Seleccioná un método de pago.',
        ]);

        $data['is_paid'] = $request->boolean('is_paid');
        $data['amount'] = (float) $data['amount'];

        if (! $data['is_paid']) {
            $data['payment_date'] = null;
        }

        $payment = $this->paymentService->create($data);

        if (! $payment) {
            return back()->withInput()->withErrors(['general' => 'No se pudo registrar el pago. Revisá los logs.']);
        }

        return redirect()
            ->route('payments.web.index')
            ->with('success', $data['is_paid']
                ? 'Pago registrado correctamente.'
                : 'Cuota pendiente registrada correctamente.');
    }
}
