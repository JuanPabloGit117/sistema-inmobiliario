<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Propiedad</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

    <nav class="bg-white border-b border-slate-200 mb-8 shadow-sm">
        <div class="max-w-6xl mx-auto px-8 py-4 flex justify-between items-center">
            <div class="flex space-x-6">
                <a href="{{ route('properties.index') }}" class="text-slate-500 hover:text-slate-800 transition pb-2 flex items-center gap-2">
                 Inmuebles registrados
                </a>
                <a href="{{ url('/propiedades/crear') }}" class="text-blue-600 font-bold border-b-2 border-blue-600 pb-2 flex items-center gap-2">
                    Registrar inmueble
                </a>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-mono">Panel Administrador</span>
            </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8">
        <h1 class="text-xl font-bold mb-6 text-slate-800">Registrar Nueva Propiedad</h1>

       <form action="{{ url('/propiedades') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-slate-700 font-semibold mb-2">Título de la Propiedad</label>
                <input type="text" name="titulo" required class="w-full p-2 border rounded border-slate-300 focus:outline-blue-500" placeholder="Ej. Casa en el Centro">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Precio (MXN)</label>
                    <input type="number" name="precio" required class="w-full p-2 border rounded border-slate-300 focus:outline-blue-500" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-slate-700 font-semibold mb-2">Categoría</label>
                    <select name="categoria_id" required class="w-full p-2 border rounded border-slate-300 focus:outline-blue-500">
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-slate-700 font-semibold mb-2">Descripción General</label>
                <textarea name="descripcion" required class="w-full p-2 border rounded border-slate-300 focus:outline-blue-500" rows="3"></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-semibold mb-2">Dirección Completa</label>
                <input type="text" name="direccion" required class="w-full p-2 border rounded border-slate-300 focus:outline-blue-500" placeholder="Calle, Número, Colonia, Ciudad">
            </div>

            <div class="flex gap-4">
                <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2 rounded-lg hover:bg-emerald-700 transition shadow-sm">
                    Guardar en Base de Datos
                </button>
            </div>
        </form>
    </div>
</body>
</html>