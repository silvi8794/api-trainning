@extends('layouts.app')

@section('title', 'GymSystem | Registrar Pago')

@section('content')
    <header class="mb-12">
        <a href="{{ route('payments.web.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors mb-4">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Volver a pagos
        </a>
        <h2 class="text-3xl font-bold mb-2">Registrar Pago</h2>
        <p class="text-gray-400">Registrá el pago de la mensualidad de un socio</p>
    </header>

    @include('partials.errors')

    <section class="glass p-8 rounded-[2rem] border border-white/5 max-w-3xl">
        <form action="{{ route('payments.web.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="student_id" class="form-label">Socio *</label>
                <select id="student_id" name="student_id" class="form-input" required autofocus>
                    <option value="" disabled {{ old('student_id', $selectedStudentId) ? '' : 'selected' }}>Seleccioná un socio...</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id', $selectedStudentId) == $student->id ? 'selected' : '' }}>
                            {{ $student->family_name }}, {{ $student->given_name }} — DNI {{ number_format($student->dni, 0, '.', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="amount" class="form-label">Monto (ARS) *</label>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', 35000) }}" step="any" min="1" class="form-input" placeholder="Ej: 35000 o 35000.50" required>
                </div>
                <div>
                    <label for="payment_method" class="form-label">Método de pago *</label>
                    <select id="payment_method" name="payment_method" class="form-input" required>
                        @foreach (['efectivo', 'transferencia', 'tarjeta'] as $method)
                            <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ ucfirst($method) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="due_date" class="form-label">Vencimiento *</label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $dueDateDefault) }}" class="form-input" required>
                </div>
                <div>
                    <label for="payment_date" class="form-label">Fecha de pago (si ya pagó)</label>
                    <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" class="form-input">
                </div>
            </div>

            <label class="flex items-center gap-3 cursor-pointer select-none w-fit">
                <input type="checkbox" id="is_paid" name="is_paid" value="1" {{ old('is_paid', true) ? 'checked' : '' }}
                       class="w-4 h-4 accent-indigo-600"
                       onchange="document.getElementById('payment_date').disabled = !this.checked;">
                <span class="text-sm text-gray-300">¿Pago realizado?</span>
            </label>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                <a href="{{ route('payments.web.index') }}" class="glass hover:bg-white/10 px-6 py-3 rounded-xl text-gray-300 transition-all">Cancelar</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition-all flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    Registrar Pago
                </button>
            </div>
        </form>
    </section>
@endsection
