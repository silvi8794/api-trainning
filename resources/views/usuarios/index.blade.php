@extends('layouts.app')

@section('title', 'Usuarios - GymSystem')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold">Usuarios</h2>
            <p class="text-sm text-gray-500">Cuentas con acceso al sistema.</p>
        </div>
        <a href="{{ route('users.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2 rounded-xl transition-colors">
            Nuevo usuario
        </a>
    </div>

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="text-xs text-gray-500 uppercase border-b border-white/5">
                <tr>
                    <th class="p-4">Nombre</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-b border-white/5 last:border-0">
                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4 text-gray-400">{{ $user->email }}</td>
                        <td class="p-4">
                            @foreach ($user->roles as $role)
                                <span class="px-2 py-1 text-xs rounded-lg bg-indigo-600/10 text-indigo-400 border border-indigo-600/20">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection