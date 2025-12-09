<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConcentradoAutoevaluacionResource;
use App\Models\ConcentradoAutoevaluacion;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ConcentradoAutoevaluacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        //Busqueda
        $concentrado = ConcentradoAutoevaluacion::all();
        return response()->json($concentrado);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        //Lectura
        $request->validate([
            'ptc_posgrado' =>'required|string|max:50',
            'ptcble' => 'required|string|max:50',
            'ptc_adscritos_sni' => 'required|string|max:50',
            'academicos_consolidados' => 'required|string|max:50',
            'academicos_consolidacion' => 'required|string|max:50',
            'academicos_formacion' => 'required|string|max:50',
            'habilidades_docentes' => 'required|string|max:50',
            'cursos_capacitacion_profesional' => 'required|string|max:50',
            'estudiantes_tutoria' => 'required|string|max:50',
            'eficiencia_egreso' => 'required|string|max:50',
            'eficiencia_terminal' => 'required|string|max:50',
            'estudiantes_residencias_extranjero' => 'required|string|max:50',
            'estudiantes_servicio_comunitario' => 'nullable|string|max:50',
            'estudiantes_proyectos_inv' => 'string|max:50',
            'profesores_organismo_empresarial' => 'nullable|string|max:50',
            'anio' => 'nullable|integer',
            'departamento' => 'nullable|string|max:50',
            'conclusion1' => 'nullable|string|max:50',
            'conclusion2' => 'nullable|string|max:50',
            'conclusion3' => 'nullable|string|max:50',
            'conclusion4' => 'nullable|string|max:50',
            'conclusion5' => 'nullable|string|max:50',
            'resultados1' => 'nullable|string|max:50',
            'resultados2' => 'nullable|string|max:50',

        ]);

        $concentrado = ConcentradoAutoevaluacion::create($request->all());
        return response()->json($concentrado, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        //Mostrar Datos
        try {
            $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
            return response()->json($concentrado);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Autoevaluación no encontrada'], 404);
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        //
        $request->validate([
            'ptc_posgrado' =>'required|string|max:50',
            'ptcble' => 'required|string|max:50',
            'ptc_adscritos_sni' => 'required|string|max:50',
            'academicos_consolidados' => 'required|string|max:50',
            'academicos_consolidacion' => 'required|string|max:50',
            'academicos_formacion' => 'required|string|max:50',
            'habilidades_docentes' => 'required|string|max:50',
            'cursos_capacitacion_profesional' => 'required|string|max:50',
            'estudiantes_tutoria' => 'required|string|max:50',
            'eficiencia_egreso' => 'required|string|max:50',
            'eficiencia_terminal' => 'required|string|max:50',
            'estudiantes_residencias_extranjero' => 'required|string|max:50',
            'estudiantes_servicio_comunitario' => 'nullable|string|max:50',
            'estudiantes_proyectos_inv' => 'nullable|string|max:50',
            'profesores_organismo_empresarial' => 'nullable|string|max:50',
            'anio' => 'nullable|integer',
            'departamento' => 'nullable|string|max:50',
            'conclusion1' => 'nullable|string|max:50',
            'conclusion2' => 'nullable|string|max:50',
            'conclusion3' => 'nullable|string|max:50',
            'conclusion4' => 'nullable|string|max:50',
            'conclusion5' => 'nullable|string|max:50',
            'resultados1' => 'nullable|string|max:50',
            'resultados2' => 'nullable|string|max:50',

        ]);

        $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
        $concentrado->update($request->all());
        return response()->json($concentrado);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Eliminar
    try {
        ConcentradoAutoevaluacion::findOrFail($id)->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Registro eliminado correctamente',
            'data' => null
        ], 200);
        
    } catch (\Illuminate\database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Registro no encontrado',
            'error' => 'El registro con el ID especificado no existe'
        ], 404);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al eliminar el registro',
            'error' => $e->getMessage()
        ], 500);
    }

        
    


    }
}
