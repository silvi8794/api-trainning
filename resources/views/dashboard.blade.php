@extends('layouts.app')

@section('title', 'GymSystem | Dashboard Prémium')

@section('content')
    <!-- Header -->
    <header class="flex justify-between items-center mb-12">
        <div>
            <h2 class="text-3xl font-bold mb-2">Bienvenido, Admin</h2>
            <p class="text-gray-400">Aquí tienes el resumen de hoy, <span class="text-indigo-400">{{ date('d M, Y') }}</span></p>
        </div>
        <div class="flex gap-4">
            <button class="glass p-2 rounded-xl border border-white/10 relative">
                <i data-lucide="bell" class="w-6 h-6 text-gray-400"></i>
                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-purple-600"></div>
        </div>
    </header>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="glass p-6 rounded-3xl border border-white/5 card-hover transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-indigo-500/10 rounded-2xl">
                    <i data-lucide="users" class="w-6 h-6 text-indigo-500"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium mb-1">Socios Activos</h3>
            <p class="text-3xl font-bold">{{ $stats['total_students'] }}</p>
        </div>

        <div class="glass p-6 rounded-3xl border border-white/5 card-hover transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-emerald-500/10 rounded-2xl">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-emerald-500"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium mb-1">Pagos este Mes</h3>
            <p class="text-3xl font-bold">${{ number_format($stats['month_payments_total'], 0, ',', '.') }}</p>
        </div>

        <div class="glass p-6 rounded-3xl border border-white/5 card-hover transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-fuchsia-500/10 rounded-2xl">
                    <i data-lucide="check-circle" class="w-6 h-6 text-fuchsia-500"></i>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium mb-1">Asistencia Hoy</h3>
            <p class="text-3xl font-bold">{{ $stats['today_attendances'] }}</p>
        </div>
    </div>

    <!-- Recent Activity & Debtors -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Debtors List -->
        <section class="glass p-8 rounded-[2rem] border border-white/5">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Alumnos con Deuda</h3>
                <a href="{{ route('payments.web.index', ['estado' => 'pendiente']) }}" class="text-sm text-indigo-400 hover:underline">Ver todos</a>
            </div>
            <div class="space-y-4">
                @forelse ($debtors as $debtor)
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center font-bold text-xs">
                                {{ mb_strtoupper(mb_substr($debtor->given_name, 0, 1) . mb_substr($debtor->family_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium">{{ $debtor->given_name }} {{ $debtor->family_name }}</p>
                                <p class="text-xs text-gray-400">DNI: {{ number_format($debtor->dni, 0, '.', '.') }}</p>
                            </div>
                        </div>
                        <span class="text-red-400 text-sm font-semibold">Pendiente</span>
                    </div>
                @empty
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5">
                        <p class="text-sm italic text-gray-500">Todos los socios están al día</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Shortcuts -->
        <section class="space-y-6">
            <div class="glass p-8 rounded-[2rem] border border-white/5 bg-gradient-to-br from-indigo-600/10 to-transparent">
                <h3 class="text-xl font-bold mb-4">Acciones Rápidas</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('students.create') }}" class="p-4 bg-white/5 hover:bg-white/10 rounded-2xl transition-all text-left block">
                        <i data-lucide="user-plus" class="w-6 h-6 mb-2 text-indigo-400"></i>
                        <p class="font-medium text-sm">Nuevo Socio</p>
                    </a>
                    <a href="{{ route('payments.web.create') }}" class="p-4 bg-white/5 hover:bg-white/10 rounded-2xl transition-all text-left block">
                        <i data-lucide="plus-circle" class="w-6 h-6 mb-2 text-emerald-400"></i>
                        <p class="font-medium text-sm">Registrar Pago</p>
                    </a>
                </div>
            </div>

            <div class="glass p-8 rounded-[2rem] border border-white/5">
                <h3 class="text-xl font-bold mb-4">Check-in de Asistencia</h3>
                <form action="{{ route('attendance.checkin') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="dni" placeholder="DNI del Alumno..." class="form-input" required>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition-all shrink-0">OK</button>
                </form>
            </div>
        </section>
    </div>
@endsection
