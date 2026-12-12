<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class IncidenciaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Incidencia::with(['area', 'solicitante', 'tecnico'])->latest();

        if ($user->esSolicitante()) {
            $query->where('user_id', $user->id);
        } elseif ($user->esTecnico()) {
            $query->where('area_id', $user->area_id);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('area_id') && ($user->esAgente() || $user->esAdmin())) {
            $query->where('area_id', $request->area_id);
        }

        $incidencias = $query->paginate(12)->withQueryString();
        $areas = Area::all();

        return view('incidencias.index', compact('incidencias', 'areas'));
    }

    public function create()
    {
        return view('incidencias.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'asunto' => trim((string) $request->input('asunto')),
            'descripcion' => trim((string) $request->input('descripcion')),
        ]);

        $validated = $request->validate([
            'asunto' => 'required|string|min:5|max:150',
            'descripcion' => 'required|string|min:10|max:1000',
        ], [
            'asunto.required' => 'El asunto es obligatorio.',
            'asunto.min' => 'El asunto debe tener al menos 5 caracteres válidos.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min' => 'La descripción debe contener al menos 10 caracteres válidos.',
            'descripcion.max' => 'La descripción no puede superar los 1000 caracteres.',
        ]);

        $textoCompleto = $validated['asunto'] . '. ' . $validated['descripcion'];
        $areaId = null;
        $estado = 'Pendiente de clasificación manual';
        $confianza = null;
        $clasificacionAuto = false;
        $fechaAsignacion = null;

        try {
            $nlpUrl = rtrim((string) config('services.nlp.url', 'http://127.0.0.1:8001'), '/');
            $timeout = (float) config('services.nlp.timeout', 2.0);
            $umbral = (float) config('services.nlp.threshold', 0.55);

            $response = Http::timeout($timeout)->post("{$nlpUrl}/predict", [
                'texto' => $textoCompleto,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $confianza = isset($data['confidence']) ? (float) $data['confidence'] : 0.0;
                $areaNombre = $data['area'] ?? null;

                if ($confianza >= $umbral && $areaNombre) {
                    $area = Area::where('nombre', $areaNombre)->first();
                    if ($area) {
                        $areaId = $area->id;
                        $estado = 'Asignada';
                        $clasificacionAuto = true;
                        $fechaAsignacion = now();
                    }
                }
            }
        } catch (Throwable $e) {
            Log::warning('Microservicio NLP no disponible; incidencia enviada a cola manual.', [
                'error' => $e->getMessage(),
            ]);
        }

        $siguienteNumero = (Incidencia::max('id') ?? 0) + 1;
        $codigo = sprintf('INC-%s-%03d', date('Y'), $siguienteNumero);

        $incidencia = Incidencia::create([
            'codigo' => $codigo,
            'user_id' => Auth::id(),
            'area_id' => $areaId,
            'asunto' => $validated['asunto'],
            'descripcion' => $validated['descripcion'],
            'estado' => $estado,
            'confianza_nlp' => $confianza,
            'clasificacion_automatica' => $clasificacionAuto,
            'fecha_asignacion' => $fechaAsignacion,
        ]);

        return redirect()
            ->route('incidencias.index')
            ->with('success', "Incidencia {$incidencia->codigo} registrada correctamente. Estado: {$estado}.");
    }

    public function show(Incidencia $incidencia)
    {
        $user = Auth::user();

        if ($user->esSolicitante() && $incidencia->user_id !== $user->id) {
            abort(403, 'No tiene autorización para consultar esta incidencia.');
        }

        if ($user->esTecnico() && $incidencia->area_id !== $user->area_id) {
            abort(403, 'Esta incidencia corresponde a otra área técnica.');
        }

        $areas = Area::all();
        return view('incidencias.show', compact('incidencia', 'areas'));
    }

    public function reasignar(Request $request, Incidencia $incidencia)
    {
        $user = Auth::user();
        if (!$user->esAgente() && !$user->esAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'area_id' => 'required|exists:areas,id',
        ]);

        $incidencia->update([
            'area_id' => $validated['area_id'],
            'estado' => 'Asignada',
            'fecha_asignacion' => $incidencia->fecha_asignacion ?? now(),
        ]);

        return back()->with('success', 'Incidencia derivada/reasignada al área seleccionada.');
    }

    public function cambiarEstado(Request $request, Incidencia $incidencia)
    {
        $user = Auth::user();
        if ($user->esSolicitante()) {
            abort(403);
        }
        if ($user->esTecnico() && $incidencia->area_id !== $user->area_id) {
            abort(403);
        }

        $validated = $request->validate([
            'estado' => 'required|in:En atención,Resuelta,Cerrada',
            'solucion' => 'nullable|string|max:2000',
        ]);

        $datos = ['estado' => $validated['estado']];

        if ($validated['estado'] === 'En atención' && is_null($incidencia->fecha_primera_atencion)) {
            $datos['fecha_primera_atencion'] = now();
            $datos['tecnico_id'] = $user->id;
        }

        if ($validated['estado'] === 'Resuelta') {
            $datos['fecha_primera_atencion'] = $incidencia->fecha_primera_atencion ?? now();
            $datos['fecha_resolucion'] = now();
            $datos['tecnico_id'] = $incidencia->tecnico_id ?? $user->id;
            $datos['solucion'] = $validated['solucion'];
        }

        if ($validated['estado'] === 'Cerrada' && !empty($validated['solucion'])) {
            $datos['solucion'] = $validated['solucion'];
        }

        $incidencia->update($datos);

        return back()->with('success', "Estado actualizado a '{$validated['estado']}'.");
    }
}
