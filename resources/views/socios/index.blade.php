@extends('layouts.app')

@section('title', 'GymSystem | Socios')

@section('content')
    <header class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-12">
        <div>
            <h2 class="text-3xl font-bold mb-2">Socios</h2>
            <p class="text-gray-400">{{ $students->count() }} socio(s) {{ request()->input('q') ? 'encontrados' : 'registrados' }}</p>
        </div>
        <div class="flex gap-3">
            <form method="GET" action="{{ route('students.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ request()->input('q') }}" placeholder="Buscar por nombre o DNI..." class="form-input">
                <button type="submit" class="glass hover:bg-white/10 p-3 rounded-xl border border-white/10 transition-all shrink-0">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                </button>
            </form>
            <a href="{{ route('students.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-bold transition-all flex items-center gap-2 whitespace-nowrap">
                <i data-lucide="user-plus" class="w-5 h-5"></i>
                Nuevo Socio
            </a>
        </div>
    </header>

    <section class="glass rounded-[2rem] border border-white/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[720px]">
                <thead>
                    <tr class="text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-8 py-5 font-medium">Socio</th>
                        <th class="px-6 py-5 font-medium">DNI</th>
                        <th class="px-6 py-5 font-medium">Email</th>
                        <th class="px-6 py-5 font-medium">Edad</th>
                        <th class="px-6 py-5 font-medium">Estado</th>
                        <th class="px-6 py-5 font-medium">Mensualidad</th>
                        <th class="px-8 py-5 font-medium"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        @php
                            $initials = mb_strtoupper(mb_substr($student->given_name, 0, 1) . mb_substr($student->family_name, 0, 1));
                            $upToDate = in_array($student->id, $upToDateIds);
                        @endphp
                        <tr class="border-b border-white/5 last:border-0 hover:bg-white/5 transition-colors">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ $student->given_name }} {{ $student->family_name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-400">{{ number_format($student->dni, 0, '.', '.') }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $student->email }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $student->birthdate?->age }} años</td>
                            <td class="px-6 py-4">
                                @if ($student->state)
                                    <span class="text-xs text-green-500 bg-green-500/10 px-2.5 py-1 rounded-lg">Activo</span>
                                @else
                                    <span class="text-xs text-gray-500 bg-gray-500/10 px-2.5 py-1 rounded-lg">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($upToDate)
                                    <span class="text-xs text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-lg">Al día</span>
                                @else
                                    <span class="text-xs text-red-400 bg-red-500/10 px-2.5 py-1 rounded-lg">Con deuda</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-right">
                                <a href="{{ route('payments.web.create', ['student_id' => $student->id]) }}"
                                   class="text-xs glass hover:bg-indigo-600/20 border border-white/10 text-indigo-400 px-3 py-2 rounded-xl transition-all whitespace-nowrap inline-flex items-center gap-1.5"
                                   title="Registrar pago">
                                    <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                    Pago
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-16 text-center">
                                <p class="text-gray-500 italic">No hay socios registrados todavía.</p>
                                <a href="{{ route('students.create') }}" class="inline-block mt-4 text-indigo-400 hover:underline text-sm">Registrar el primero →</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
