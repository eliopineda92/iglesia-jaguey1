<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Iglesia El Jaguey - Contabilidad')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="font-bold text-xl">
                    <a href="{{ route('dashboard') }}">Iglesia El Jaguey</a>
                </div>
                
                @auth
                <div class="flex gap-6 items-center">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-200">Dashboard</a>
                    
                    <div class="relative group">
                        <button class="hover:text-blue-200">Finanzas</button>
                        <div class="hidden group-hover:block absolute bg-blue-800 w-48 rounded shadow-lg">
                            <a href="{{ route('ingresos.index') }}" class="block px-4 py-2 hover:bg-blue-700 w-full text-left">Ingresos</a>
                            <a href="{{ route('gastos.index') }}" class="block px-4 py-2 hover:bg-blue-700 w-full text-left">Gastos</a>
                            <a href="{{ route('ofrendas.index') }}" class="block px-4 py-2 hover:bg-blue-700 w-full text-left">Ofrendas</a>
                            <a href="{{ route('diezmos.index') }}" class="block px-4 py-2 hover:bg-blue-700 w-full text-left">Diezmos</a>
                        </div>
                    </div>

                    <a href="{{ route('reportes.index') }}" class="hover:text-blue-200">Reportes</a>
                    
                    <div class="relative group">
                        <button class="hover:text-blue-200">{{ Auth::user()->name }}</button>
                        <div class="hidden group-hover:block absolute bg-blue-800 w-48 rounded shadow-lg right-0">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-blue-700 w-full text-left">Perfil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="block px-4 py-2 hover:bg-blue-700 w-full text-left" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Salir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    @livewireScripts
</body>
</html>
