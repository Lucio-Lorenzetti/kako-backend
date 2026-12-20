<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Turno;
use App\Models\Precio; 
use Illuminate\Http\Request;

class TurnoController extends Controller
{
    public function show()
    {
        $interior = Precio::paraCancha('Interior');
        $exterior = Precio::paraCancha('Exterior');

        // Las canchas deshabilitadas no muestran turnos
        $canchasHabilitadas = array_keys(array_filter([
            'Interior' => $interior->habilitada,
            'Exterior' => $exterior->habilitada,
        ]));

        $turnos = Turno::whereIn('cancha', $canchasHabilitadas)
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get()
            ->map(function ($turno) {
                // Se indica si está apartado por alguien pagando, sin exponer quién
                $turno->setAttribute(
                    'retenido',
                    $turno->retenido_hasta !== null && $turno->retenido_hasta->isFuture()
                );
                return $turno->makeHidden(['retenido_hasta', 'retenido_por']);
            });

        return response()->json([
            'turnos' => $turnos,
            'precios' => [
                'interior' => $interior->precio,
                'sena_interior' => $interior->sena,
                'exterior' => $exterior->precio,
                'sena_exterior' => $exterior->sena,
            ]
        ]);
    }

    public function getPrecios()
    {
        $interior = Precio::paraCancha('Interior');
        $exterior = Precio::paraCancha('Exterior');

        return response()->json([
            'interior' => $interior->precio,
            'sena_interior' => $interior->sena,
            'requiere_4_jugadores_interior' => $interior->requiere_4_jugadores,
            'habilitada_interior' => $interior->habilitada,
            'exterior' => $exterior->precio,
            'sena_exterior' => $exterior->sena,
            'requiere_4_jugadores_exterior' => $exterior->requiere_4_jugadores,
            'habilitada_exterior' => $exterior->habilitada,
        ]);
    }
}