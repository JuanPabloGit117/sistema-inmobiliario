<?php

namespace App\Observers;

use App\Models\Propiedad;
use Illuminate\Support\Facades\Log;

class PropiedadObserver
{
    public function created(Propiedad $propiedad)
    {
        Log::info("[OBSERVER INMOBILIARIO] Se ha registrado una nueva propiedad: '" . $propiedad->titulo . "' con un precio de $" . number_format($propiedad->precio, 2) . " en la dirección: " . $propiedad->direccion);
    }
}