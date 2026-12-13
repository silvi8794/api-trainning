@extends('layouts.app')

@section('title', 'GymSystem | Pagos')

@section('content')
    <header class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-12">
        <div>
            <h2 class="text-3xl font-bold mb-2">Pagos</h2>
            <p class="text-gray-400">{{ $payments->count() }} cuota(s) {{ request()->input('estado') === 'pendiente' ? 'pendientes' : 'registradas' }}</p>
        </div>
        <div class="flex gap-3 items-center">
            <a href="{{ route('payments.web.index') }}"
               class="glass {{ !request()->input('estado') ? 'border-indigo-600/40 text-indigo-400' : 'border-white/10 text-gray-400 hover:text-white' }} px-4 py-2.5 rounded-xl text-sm transition-all">
                Todos
            </a>
            <a href="{{ route('payments.web.index', ['estado' => 'pendiente']) }}"
               class="glass {{ request()->input('estado') === 'pendiente' ? 'border-red-500/40 text-red-400' : 'border-white/10 text-gray-400 hover:text-white' }} px-4 py-2.5 rounded-xl text-sm transition-all flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                Pendientes
            </a>
            <a href="{{ route('payments.web.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
                Registrar Pago
            </a>
        </div>
    </header>

    <section class="glass rounded-[2rem] border border-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[780px]">
                <thead>
                    <tr class="text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-8 py-5 font-medium">Socio</th>
                        <th class="px-6 py-5 font-medium">Monto</th>
                        <th class="px-6 py-5 font-medium">Vencimiento</th>
                        <th class="px-6 py-5 font-medium">Fecha de pago</th>
                        <th class="px-6 py-5 font-medium">Método</th>
                        <th class="px-8 py-5 font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr class="border-b border-white/5 last:border-0 hover:bg-white/5 transition-colors">
                            <td class="px-8 py-4">
                                @if ($payment->student)
                                    <p class="font-medium">{{ $payment->student->given_name }} {{ $payment->student->family_name }}</p>
                                    <p class="text-xs text-gray-500">DNI: {{ number_format($payment->student->dni, 0, '.', '.') }}</p>
                                @else
                                    <span class="text-gray-500 italic text-sm">Socio eliminado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold">${{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $payment->due_date ? \Carbon\Carbon::parse($payment->due_date)->format('d/m/Y') : '—' }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') : '—' }}</td>
                            <td class="px-6 py-4">
                                @if ($payment->payment_method)
                                    <span class="text-xs glass border border-white/10 text-gray-300 px-2.5 py-1 rounded-lg capitalize">{{ $payment->payment_method }}</span>
                                @else
                                    <span class="text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-8 py-4">
                                @if ($payment->is_paid)
                                    <span class="text-xs text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-lg">Pagada</span>
                                @else
                                    <span class="text-xs text-red-400 bg-red-500/10 px-2.5 py-1 rounded-lg">Pendiente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-16 text-center">
                                <p class="text-gray-500 italic">No hay pagos registrados todavía.</p>
                                <a href="{{ route('payments.web.create') }}" class="inline-block mt-4 text-indigo-400 hover:underline text-sm">Registrar el primero →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
