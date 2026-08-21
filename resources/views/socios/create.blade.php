@extends('layouts.app')

@section('title', 'GymSystem | Nuevo Socio')

@section('content')
    <header class="mb-12">
        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors mb-4">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Volver a socios
        </a>
        <h2 class="text-3xl font-bold mb-2">Nuevo Socio</h2>
        <p class="text-gray-400">Completá los datos para registrar un nuevo socio del gimnasio</p>
    </header>

    @include('partials.errors')

    <section class="glass p-8 rounded-[2rem] border border-white/5 max-w-3xl">
        <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="given_name" class="form-label">Nombre *</label>
                    <input type="text" id="given_name" name="given_name" value="{{ old('given_name') }}" class="form-input" placeholder="Juan" required autofocus>
                </div>
                <div>
                    <label for="family_name" class="form-label">Apellido *</label>
                    <input type="text" id="family_name" name="family_name" value="{{ old('family_name') }}" class="form-input" placeholder="Perez" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="dni" class="form-label">DNI *</label>
                    <input type="number" id="dni" name="dni" value="{{ old('dni') }}" class="form-input" placeholder="12345678" min="1000000" max="99999999" required>
                </div>
                <div>
                    <label for="birthdate" class="form-label">Fecha de nacimiento *</label>
                    <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate') }}" class="form-input" required>
                </div>
            </div>

            <div>
                <label for="email" class="form-label">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="juan.perez@gmail.com" required>
            </div>

            <label class="flex items-center gap-3 cursor-pointer select-none w-fit">
                <input type="checkbox" id="state" name="state" value="1" {{ old('state', true) ? 'checked' : '' }} class="w-4 h-4 accent-indigo-600">
                <span class="text-sm text-gray-300">Socio activo</span>
            </label>

            <div class="flex justify-end gap-3 pt-4 border-t border-white/5">
                <a href="{{ route('students.index') }}" class="glass hover:bg-white/10 px-6 py-3 rounded-xl text-gray-300 transition-all">Cancelar</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition-all flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                    Registrar Socio
                </button>
            </div>
        </form>
    </section>
@endsection
