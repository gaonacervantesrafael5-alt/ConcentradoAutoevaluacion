@extends('layouts.app')

@section('title', 'Detalle de Concentrado Autoevaluación')

@section('content')
<div class="container">
    <h3 class="mb-4">Detalle del Registro de Autoevaluación</h3>

    <table class="table table-bordered table-striped">
        <tbody>
            @foreach([
                'ptc_posgrado' => 'PTC Posgrado',
                'ptcble' => 'PTCBLE',
                'ptc_adscritos_sni' => 'PTC Adscritos SNI',
                'academicos_consolidados' => 'Académicos Consolidados',
                'academicos_consolidacion' => 'Académicos en Consolidación',
                'academicos_formacion' => 'Académicos en Formación',
                'habilidades_docentes' => 'Habilidades Docentes',
                'cursos_capacitacion_profesional' => 'Cursos de Capacitación Profesional',
                'estudiantes_tutoria' => 'Estudiantes en Tutoría',
                'eficiencia_egreso' => 'Eficiencia de Egreso',
                'eficiencia_terminal' => 'Eficiencia Terminal',
                'estudiantes_residencias_extranjero' => 'Estudiantes en Residencias en el Extranjero',
                'estudiantes_servicio_comunitario' => 'Estudiantes en Servicio Comunitario',
                'estudiantes_proyectos_inv' => 'Estudiantes en Proyectos de Investigación',
                'profesores_organismo_empresarial' => 'Profesores en Organismos Empresariales',
                'anio' => 'Año',
                'departamento' => 'Departamento',
                'conclusion1' => 'Conclusión 1',
                'conclusion2' => 'Conclusión 2',
                'conclusion3' => 'Conclusión 3',
                'conclusion4' => 'Conclusión 4',
                'conclusion5' => 'Conclusión 5',
                'resultados1' => 'Resultados 1',
                'resultados2' => 'Resultados 2'
            ] as $campo => $etiqueta)
                <tr>
                    <th>{{ $etiqueta }}</th>
                    <td>{{ $concentrado->$campo ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-end mt-3">
        <a href="{{ route('concentrado.edit', $concentrado->id) }}" class="btn btn-warning me-2">Editar</a>
        <form action="{{ route('concentrado.destroy', $concentrado->id) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este registro?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
        <a href="{{ route('concentrado.index') }}" class="btn btn-secondary ms-2">Volver</a>
    </div>
</div>
@endsection

