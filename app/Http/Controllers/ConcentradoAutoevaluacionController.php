<?php

namespace App\Http\Controllers;

use App\Models\ConcentradoAutoevaluacion;
use Illuminate\Http\Request;

class ConcentradoAutoevaluacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
        $concentrado_autoevaluacions = ConcentradoAutoevaluacion::orderBy('id')->get();
    
        //Retornar la vista con los datos
        return view ('concentrado.index', compact ('concentrado_autoevaluacions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view ('concentrado.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd('Entró al método store');
        //Validar datos del formulario
        //dd($request);
        $validatedData = $request->validate([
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

        ], [
            // Mensajes personalizados
            'ptc_posgrado' => 'El ptc posgrado es obligatorio',
            'ptcble' => 'ptcble es obligatoria',
            'ptc_adscritos_sni' => 'ptc adscritos sni es obligatorio',
            'academicos_consolidados' => 'academicos consolidados es obligatorio',
            'academicos_consolidacion' => 'academicos consolidacion es obligatorio',
            'academicos_formacion' => 'academicos formacion es obligatorio',
            'habilidades_docentes' => 'Las habilidades docentes son obligatorias',
            'cursos_capacitacion_profesional' => 'cursos de capacitacion profesional es obligatorio',
            'estudiantes_tutoria' => 'estudiantes tutoria es obligatoria',
            'eficiencia_egreso' => 'La eficiencia de egreso es obligatoria',
            'eficiencia_terminal' => 'La eficiencia terminal es obligatoria',
            'estudiantes_residencias_extranjero' => 'Los estudiantes residencias extranjero es obligatoria',
        ]); 
        //dd($validatedData);
        try {
            // Crear la nueva Autoevaluacion
            ConcentradoAutoevaluacion::create($validatedData);
	
            // Redireccionar con mensaje de éxito
            return redirect()
                ->route('concentrado.index')
                ->with('success', 'Autoevaluacion creada exitosamente');
                
        } catch (\Exception $e) {
            // Redireccionar con mensaje de error
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear la Autoevaluacion: ' . $e->getMessage());
            //dd($e->getMessage());    
        }
    }	



    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //Mostrar todos los registros
        $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
        return view('concentrado.show', compact('concentrado'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //Editar los regitros ya guardados
        $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
        return view('concentrado.edit', compact('concentrado'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //Agregar los campos, para editar los datos ya guardados
        $validatedData = $request->validate([
            'ptc_posgrado' => 'required|string|max:50',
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

        $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
        $concentrado->update($validatedData);

        return redirect()
            ->route('concentrado.index')
            ->with('success', 'Registro actualizado correctamente.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //Eliminar registro
        $concentrado = ConcentradoAutoevaluacion::findOrFail($id);
        $concentrado->delete();

        return redirect()
            ->route('concentrado.index')
            ->with('success', 'Registro eliminado exitosamente.');

    }
}
