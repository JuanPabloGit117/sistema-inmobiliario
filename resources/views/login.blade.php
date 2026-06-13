<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-md border border-slate-200">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-slate-800 mt-2">Iniciar Sesión</h1>
            <p class="text-sm text-slate-500 mt-1">Ingresa tus credenciales</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg text-sm mb-4 italic">
                 {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3 rounded-lg text-sm mb-4 font-medium">
                 {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-700 font-semibold mb-1 text-sm">Usuario</label>
                <input type="text" name="usuario" required class="w-full p-2.5 border rounded-lg border-slate-300 focus:outline-blue-500" placeholder="admin">
            </div>

            <div>
                <label class="block text-slate-700 font-semibold mb-1 text-sm">Contraseña</label>
                <input type="password" name="password" required class="w-full p-2.5 border rounded-lg border-slate-300 focus:outline-blue-500" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition shadow-sm mt-2">
                Ingresar al sistema
            </button>
        </form>

        <div class="relative flex py-4 items-center">
            <div class="flex-grow border-t border-slate-200"></div>
            <div class="flex-grow border-t border-slate-200"></div>
        </div>

        <a href="{{ url('/invitado') }}" class="block text-center w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 rounded-lg transition border border-slate-300">
            Acceder como invitado 
        </a>
    </div>
</body>
</html>