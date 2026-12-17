@extends('layouts.app')

@section('title', 'Nuevo usuario - GymSystem')

@section('content')
    <div class="max-w-xl">
        <h2 class="text-2xl font-bold mb-2">Nuevo usuario</h2>
        <p class="text-sm text-gray-500 mb-8">Crear una cuenta para admin o coach.</p>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" class="glass rounded-3xl p-8 space-y-5">
            @csrf

            <div>
                <label for="name" class="form-label">Nombre</label>
                <input id="name" name="name" type="text" class="form-input" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" class="form-input" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="role" class="form-label">Rol</label>
                <select id="role" name="role" class="form-input" required>
                    <option value="coach" {{ old('role', 'coach') === 'coach' ? 'selected' : '' }}>Coach</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div>
                <label for="password" class="form-label">Contraseña</label>
                <input id="password" name="password" type="password" class="form-input" required minlength="8">
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" required>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-3 rounded-xl transition-colors">
                    Crear usuario
                </button>
                <a href="{{ route('users.index') }}" class="px-5 py-3 rounded-xl border border-white/10 text-gray-400 hover:text-white transition-colors">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection