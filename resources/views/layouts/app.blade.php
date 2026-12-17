<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GymSystem')</title>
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

        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            border-color: rgba(168, 85, 247, 0.4);
            box-shadow: 0 10px 30px -10px rgba(168, 85, 247, 0.2);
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

        select.form-input option {
            background-color: #111111;
            color: #e5e5e5;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Sidebar / Nav -->
    <nav class="fixed top-0 left-0 h-full w-64 glass border-r border-white/5 p-6 hidden md:block">
        <div class="flex items-center gap-3 mb-12">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <i data-lucide="dumbbell" class="text-white w-6 h-6"></i>
            </div>
            <h1 class="text-xl font-bold tracking-tight">Gym<span class="text-indigo-500">System</span></h1>
        </div>

        <ul class="space-y-4">
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl border transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-600/10 text-indigo-400 border-indigo-600/20' : 'border-transparent text-gray-400 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('students.index') }}" class="flex items-center gap-3 p-3 rounded-xl border transition-colors {{ request()->routeIs('students.*') ? 'bg-indigo-600/10 text-indigo-400 border-indigo-600/20' : 'border-transparent text-gray-400 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Socios</span>
                </a>
            </li>
            <li>
                <a href="{{ route('payments.web.index') }}" class="flex items-center gap-3 p-3 rounded-xl border transition-colors {{ request()->routeIs('payments.web.*') ? 'bg-indigo-600/10 text-indigo-400 border-indigo-600/20' : 'border-transparent text-gray-400 hover:text-white' }}">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                    <span>Pagos</span>
                </a>
            </li>

            @role('admin')
            <li>
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 p-3 rounded-xl border transition-colors {{ request()->routeIs('users.*') ? 'bg-indigo-600/10 text-indigo-400 border-indigo-600/20' : 'border-transparent text-gray-400 hover:text-white' }}">
                    <i data-lucide="shield" class="w-5 h-5"></i>
                    <span>Usuarios</span>
                </a>
            </li>
            @endrole
        </ul>


        <div class="absolute bottom-8 left-6 right-6">
            <div class="p-4 glass rounded-2xl border border-white/5">
                <p class="text-xs text-gray-500 mb-1">Sesión iniciada</p>
                <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate mb-3">{{ auth()->user()->email }}</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 text-sm text-gray-400 hover:text-white p-2 rounded-lg hover:bg-white/5 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="md:ml-64 p-8 pt-24 md:pt-8">
        @if (session('success'))
        <div class="mb-8 flex items-center gap-3 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
            <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>