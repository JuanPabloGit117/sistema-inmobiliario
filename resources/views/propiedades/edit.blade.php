<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Inmueble - Sistema Inmobiliario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-3xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/propiedades') }}" class="text-blue-600 font-bold text-sm uppercase tracking-wider hover:text-blue-800 transition">
             Volver al Catálogo
            </a>
            <span class="text-xs bg-slate-100 text-slate-700 px-3 py-1.5 rounded-full font-mono font-bold uppercase tracking-wide border border-slate-200">
                Modo Editor
            </span>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-6 py-10">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <div class="border-b border-slate-100 pb-4 mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Modificar Propiedad</h1>
                <p class="text-slate-500 text-sm mt-1">Actualiza los detalles técnicos y de ubicación del inmueble.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm font-medium shadow-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/propiedades/' . $propiedad->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Título del Inmueble</label>
                    <input type="text" name="titulo" value="{{ old('titulo', $propiedad->titulo) }}" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 text-slate-800 font-medium transition-colors">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Precio</label>
                        <input type="number" step="0.01" name="precio" value="{{ old('precio', $propiedad->precio) }}" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 text-slate-800 font-mono font-bold transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Categoría del Inmueble</label>
                        <select name="category_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 text-slate-800 font-medium transition-colors">
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ (old('category_id', $propiedad->category_id) == $categoria->id) ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                            @if($categorias->isEmpty())
                                <option value="">Sin categorías disponibles</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Dirección Completa</label>
                    <input type="text" name="direccion" value="{{ old('direccion', $propiedad->direccion) }}" required
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 text-slate-800 font-medium transition-colors"
                        placeholder="Ej. Av. Reforma 222, Juárez, Ciudad de México">
                    <p class="text-slate-400 text-[11px] mt-1.5 italic">Escribe correctamente la ubicación.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Descripción General</label>
                    <textarea name="descripcion" rows="4" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 text-slate-800 font-medium transition-colors"
                        placeholder="Detalla las características del inmueble (recámaras, baños, amenidades)...">{{ old('descripcion', $propiedad->descripcion) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ url('/propiedades') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition shadow-md hover:shadow-lg transform active:scale-95">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>