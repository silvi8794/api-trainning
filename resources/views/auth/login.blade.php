<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - GymSystem</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #050505;
            color: #e5e5e5;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            width: 100%;
            color: #e5e5e5;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="flex items-center justify-center gap-3 mb-10">
            <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <i data-lucide="dumbbell" class="text-white w-7 h-7"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Gym<span class="text-indigo-500">System</span></h1>
        </div>

        <div class="glass rounded-3xl p-8">
            <h2 class="text-xl font-semibold mb-2">Iniciar sesión</h2>
            <p class="text-sm text-gray-500 mb-8">Ingresá con tu cuenta para administrar el gimnasio.</p>

            @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="form-label">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-input"
                        placeholder="admin@admin.com"
                        required
                        autofocus>
                </div>

                <div>
                    <label for="password" class="form-label">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        required>
                </div>

                <label class="flex items-center gap-3 text-sm text-gray-400">
                    <input type="checkbox" name="remember" class="rounded border-white/10 bg-white/5">
                    <span>Recordarme</span>
                </label>

                <button
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl transition-colors">
                    Entrar
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-600 mt-6">Acceso solo para personal autorizado.</p>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>