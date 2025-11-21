@extends('layouts.app')

@section('title', 'ConcentradoAutoevaluacion')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Lista de Concentrado de Autoevaluacion</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('concentrado.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Autoevaluacion
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de concentrado -->
    <div class="card">
        <div class="card-body">
            @if(isset($concentrado_autoevaluacions) && $concentrado_autoevaluacions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ptc posgrado</th>
                                <th>ptc adscritos sni</th>
                                <th>academicos consolidados</th>
                                <th>academicos consolidacion</th>
                                <th>cursos capacitacion profesional</th>
                                <th>eficiencia egreso</th>
                                <th>año</th>
                                <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($concentrado_autoevaluacions as $autoevaluacion)
                                <tr>
                                    <td>{{ $autoevaluacion->ptc_posgrado }}</td>
                                    <td>{{ $autoevaluacion->ptc_adscritos_sni}}</td>
                                    <td>{{ $autoevaluacion->academicos_consolidados }}</td>
                                    <td>{{ $autoevaluacion->academicos_consolidacion }}</td>
                                    <td>{{ $autoevaluacion->cursos_capacitacion_profesional }}</td>
                                    <td>{{ $autoevaluacion->eficiencia_egreso }}</td>
                                    <td>{{ $autoevaluacion->anio }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('concentrado.show', $autoevaluacion->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('concentrado.edit', $autoevaluacion->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                            <form action="{{ route('concentrado.destroy', $autoevaluacion->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('¿Está seguro de eliminar esta Autoevaluacion?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay Autoevaluciones registradas.
                    <a href="{{ route('concentrado.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
