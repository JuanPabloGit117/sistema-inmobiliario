<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="user-role" content="{{ session()->has('invitado') ? 'invitado' : 'admin' }}">
    <title>Catálogo Inmobiliario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm backdrop-blur-md bg-white/90">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/propiedades') }}" class="text-blue-600 font-bold flex items-center gap-2 text-sm uppercase tracking-wider">
                Catálogo de Inmuebles
            </a>
            <div class="flex items-center gap-4">
                <span class="text-xs bg-slate-100 text-slate-700 px-3 py-1.5 rounded-full font-mono font-bold uppercase border border-slate-200">
                    {{ session()->has('invitado') ? 'Modo: Cliente' : 'Admin Activo' }}
                </span>
                <a href="{{ route('logout') }}" class="text-xs font-bold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg transition border border-red-200">
                    Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-6 pb-12 pt-6">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Inmuebles disponibles</h1>
            </div>
            @if(!session()->has('invitado'))
                <a href="{{ url('/propiedades/crear') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-md flex items-center transform active:scale-95">
                    Registrar nuevo inmueble
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 {{ session()->has('invitado') ? 'sm:grid-cols-1' : 'sm:grid-cols-2' }} gap-5 mb-10">
            <div class="bg-gradient-to-br from-blue-50 to-white p-5 rounded-xl border border-blue-100 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">Total de Inmuebles</p>
                    <h3 class="text-2xl font-black text-slate-800 mt-1">{{ $propiedades->count() }}</h3>
                </div>
            </div>
            @if(!session()->has('invitado'))
                <div class="bg-gradient-to-br from-emerald-50 to-white p-5 rounded-xl border border-emerald-100 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Valor Total Portafolio</p>
                        <h3 class="text-2xl font-black text-slate-800 mt-1">${{ number_format($propiedades->sum('precio'), 2) }}</h3>
                    </div>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-4">
                @if($propiedades->isEmpty())
                    <div class="bg-white p-8 rounded-xl border border-slate-200 text-center shadow-sm">
                        <p class="text-slate-400 italic">No hay propiedades registradas actualmente.</p>
                    </div>
                @endif

                @foreach($propiedades as $propiedad)
                    <div onclick="actualizarMapa('{{ $propiedad->direccion }}', '{{ $propiedad->titulo }}')" 
                         class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 cursor-pointer hover:border-blue-500 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-4">
                        
                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            <div class="w-full sm:w-32 h-28 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border">
                                <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover" alt="Inmueble">
                            </div>
                            <div class="flex-grow min-w-0">
                                <span class="text-[10px] font-bold uppercase bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md border tracking-wider">
                                    @if(isset($propiedad->categoria) && is_object($propiedad->categoria))
                                        {{ $propiedad->categoria->nombre ?? 'Inmueble' }}
                                    @elseif(!empty($propiedad->categoria))
                                        {{ $propiedad->categoria }}
                                    @else
                                        Inmueble
                                    @endif
                                </span>
                                <h3 class="text-lg font-bold text-slate-800 mt-1.5 break-words">{{ $propiedad->titulo }}</h3>
                                <p class="text-slate-500 text-xs mt-0.5 break-words"><span class="font-bold text-slate-400">Dir:</span> {{ $propiedad->direccion }}</p>
                                
                                <p class="text-slate-600 text-sm mt-2 line-clamp-2" title="{{ $propiedad->descripcion }}">
                                    {{ $propiedad->descripcion }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center pt-3 border-t border-slate-100 gap-3">
                            <div>
                                @if(!session()->has('invitado'))
                                    <div class="flex items-center gap-2">
                                        <a href="{{ url('/propiedades/' . $propiedad->id . '/editar') }}" 
                                           onclick="event.stopPropagation();"
                                           class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg font-bold hover:bg-amber-100 transition shadow-sm">
                                            Editar Inmueble
                                        </a>
                                        
                                        <form action="{{ url('/propiedades/' . $propiedad->id) }}" 
                                              method="POST" 
                                              onsubmit="event.stopPropagation(); return confirm('¿Seguro que deseas eliminar permanentemente esta propiedad?');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="event.stopPropagation();"
                                                    class="text-xs bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg font-bold hover:bg-red-100 transition shadow-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 font-medium italic">
                                        Selecciona este inmueble para ver su ubicación
                                    </span>
                                @endif
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 font-mono font-black text-base px-3 py-1.5 rounded-lg border border-emerald-100 shadow-sm text-center">
                                ${{ number_format($propiedad->precio, 2) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-5 sticky top-24 space-y-4">
                
                <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
                    <h2 id="tituloMapa" class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Google Maps</h2>
                    <div class="w-full h-72 bg-slate-100 rounded-xl overflow-hidden border">
                        <iframe id="googleMapIframe" class="w-full h-full border-0 transition-opacity duration-300" src="about:blank" allowfullscreen></iframe>
                    </div>
                </div>

                @if(session()->has('invitado'))
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
                        <h2 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-2 mb-3 uppercase tracking-wider">Contacto del Asesor</h2>
                        
                        <div class="space-y-3">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Correo Electrónico</span>
                                <a href="mailto:diazleon117@gmail.com" class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition truncate">
                                    diazleon117@gmail.com
                                </a>
                            </div>
                            <div class="flex flex-col pt-2 border-t border-slate-100">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Teléfono / WhatsApp</span>
                                <a href="tel:9821215505" class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                                    982 121 5505
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const iframe = document.getElementById('googleMapIframe');
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (p) => iframe.src = `https://maps.google.com/maps?q=${p.coords.latitude},${p.coords.longitude}&t=&z=14&ie=UTF8&iwloc=&output=embed`,
                    () => iframe.src = `https://maps.google.com/maps?q=Mexico&t=&z=5&ie=UTF8&iwloc=&output=embed`
                );
            }
        });

        function actualizarMapa(direccion, titulo) {
            document.getElementById('tituloMapa').innerText = titulo;
            const iframe = document.getElementById('googleMapIframe');
            iframe.style.opacity = '0.4';
            iframe.src = `https://maps.google.com/maps?q=${encodeURIComponent(direccion)}&t=&z=16&ie=UTF8&iwloc=&output=embed`;
            iframe.onload = () => iframe.style.opacity = '1';
        }
    </script>
</body>
</html>