@extends('layouts.app')

@section('title', 'Editar Concentrado Autoevaluación')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Editar Registro de Autoevaluación</h4>
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Corrige los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('concentrado.update', $concentrado->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Ptc posgrado -->
                        <div class="mb-3">
                            <label for="ptc_posgrado" class="form-label">
                                Ptc Posgrado <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('ptc_posgrado') is-invalid @enderror" 
                                id="ptc_posgrado" 
                                name="ptc_posgrado" 
                                value="{{ old('ptc_posgrado', $concentrado->ptc_posgrado) }}"
                                required>
                            @error('ptc_posgrado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ptcble -->
                        <div class="mb-3">
                            <label for="ptcble" class="form-label">
                                Ptcble <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('ptcble') is-invalid @enderror" 
                                id="ptcble" 
                                name="ptcble" 
                                value="{{ old('ptcble', $concentrado->ptcble) }}"
                                required>
                            @error('ptcble')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ptc adscritos sni -->
                        <div class="mb-3">
                            <label for="ptc_adscritos_sni" class="form-label">
                                Ptc Adscritos Sni <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('ptc_adscritos_sni') is-invalid @enderror" 
                                id="ptc_adscritos_sni" 
                                name="ptc_adscritos_sni" 
                                value="{{ old('ptc_adscritos_sni', $concentrado->ptc_adscritos_sni) }}"
                                required>
                            @error('ptc_adscritos_sni')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academicos Consolidados -->
                        <div class="mb-3">
                            <label for="academicos_consolidados" class="form-label">
                                Academicos Consolidados <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('academicos_consolidados') is-invalid @enderror" 
                                id="academicos_consolidados" 
                                name="academicos_consolidados" 
                                value="{{ old('academicos_consolidados', $concentrado->academicos_consolidados) }}"
                                required>
                            @error('academicos_consolidados')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academicos Consolidacion -->
                        <div class="mb-3">
                            <label for="academicos_consolidacion" class="form-label">
                                Academicos Consolidacion <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('academicos_consolidacion') is-invalid @enderror" 
                                id="academicos_consolidacion" 
                                name="academicos_consolidacion" 
                                value="{{ old('academicos_consolidacion', $concentrado->academicos_consolidacion) }}"
                                required>
                            @error('academicos_consolidacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Academicos Formacion -->
                        <div class="mb-3">
                            <label for="academicos_formacion" class="form-label">
                                Academicos Formacion <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('academicos_formacion') is-invalid @enderror" 
                                id="academicos_formacion" 
                                name="academicos_formacion" 
                                value="{{ old('academicos_formacion', $concentrado->academicos_formacion) }}"
                                required>
                            @error('academicos_formacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Habilidades Docentes -->
                        <div class="mb-3">
                            <label for="habilidades_docentes" class="form-label">
                                Habilidades Docentes <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('habilidades_docentes') is-invalid @enderror" 
                                id="habilidades_docentes" 
                                name="habilidades_docentes" 
                                value="{{ old('habilidades_docentes', $concentrado->habilidades_docentes) }}"
                                required>
                            @error('habilidades_docentes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Cursos Capacitacion Profesional -->
                        <div class="mb-3">
                            <label for="cursos_capacitacion_profesional" class="form-label">
                                Cursos Capacitacion Profesional <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('cursos_capacitacion_profesional') is-invalid @enderror" 
                                id="cursos_capacitacion_profesional" 
                                name="cursos_capacitacion_profesional" 
                                value="{{ old('cursos_capacitacion_profesional', $concentrado->cursos_capacitacion_profesional) }}"
                                required>
                            @error('cursos_capacitacion_profesional')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estudiantes Tutoria -->
                        <div class="mb-3">
                            <label for="estudiantes_tutoria" class="form-label">
                                Estudiantes Tutoria <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('estudiantes_tutoria') is-invalid @enderror" 
                                id="estudiantes_tutoria" 
                                name="estudiantes_tutoria" 
                                value="{{ old('estudiantes_tutoria', $concentrado->estudiantes_tutoria) }}"
                                required>
                            @error('estudiantes_tutoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Eficiencia de Egreso -->
                        <div class="mb-3">
                            <label for="eficiencia_egreso" class="form-label">
                                Eficiencia Egreso <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('eficiencia_egreso') is-invalid @enderror" 
                                id="eficiencia_egreso" 
                                name="eficiencia_egreso" 
                                value="{{ old('eficiencia_egreso', $concentrado->eficiencia_egreso) }}"
                                required>
                            @error('eficiencia_egreso')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Eficiencia Terminal -->
                        <div class="mb-3">
                            <label for="eficiencia_terminal" class="form-label">
                                Eficiencia Terminal <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('eficiencia_terminal') is-invalid @enderror" 
                                id="eficiencia_terminal" 
                                name="eficiencia_terminal" 
                                value="{{ old('eficiencia_terminal', $concentrado->eficiencia_terminal) }}"
                                required>
                            @error('eficiencia_terminal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estudiantes Residencias Extranjero -->
                        <div class="mb-3">
                            <label for="estudiantes_residencias_extranjero" class="form-label">
                                Estudiantes Residencias Extranjero <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('estudiantes_residencias_extranjero') is-invalid @enderror" 
                                id="estudiantes_residencias_extranjero" 
                                name="estudiantes_residencias_extranjero" 
                                value="{{ old('estudiantes_residencias_extranjero', $concentrado->estudiantes_residencias_extranjero) }}"
                                required>
                            @error('estudiantes_residencias_extranjero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estudiantes Servicio Comunitario -->
                        <div class="mb-3">
                            <label for="estudiantes_servicio_comunitario" class="form-label">
                                Estudiantes Servicio Comunitario
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('estudiantes_servicio_comunitario') is-invalid @enderror" 
                                id="estudiantes_servicio_comunitario" 
                                name="estudiantes_servicio_comunitario" 
                                value="{{ old('estudiantes_servicio_comunitario', $concentrado->estudiantes_servicio_comunitario) }}">
                            @error('estudiantes_servicio_comunitario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Estudiantes Proyectos Inv -->
                        <div class="mb-3">
                            <label for="estudiantes_proyectos_inv" class="form-label">
                                Estudiantes Proyectos Inv
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('estudiantes_proyectos_inv') is-invalid @enderror" 
                                id="estudiantes_proyectos_inv" 
                                name="estudiantes_proyectos_inv" 
                                value="{{ old('estudiantes_proyectos_inv', $concentrado->estudiantes_proyectos_inv) }}">
                            @error('estudiantes_proyectos_inv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Profesores Organismo Empresarial -->
                        <div class="mb-3">
                            <label for="profesores_organismo_empresarial" class="form-label">
                                Profesores Organismo Empresarial
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('profesores_organismo_empresarial') is-invalid @enderror" 
                                id="profesores_organismo_empresarial" 
                                name="profesores_organismo_empresarial" 
                                value="{{ old('profesores_organismo_empresarial', $concentrado->profesores_organismo_empresarial) }}">
                            @error('profesores_organismo_empresarial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Anio -->
                        <div class="mb-3">
                            <label for="anio" class="form-label">Año</label>
                            <input 
                                type="number" 
                                class="form-control @error('anio') is-invalid @enderror" 
                                id="anio" 
                                name="anio" 
                                value="{{ old('anio', $concentrado->anio) }}">
                            @error('anio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Departamento -->
                        <div class="mb-3">
                            <label for="departamento" class="form-label">Departamento</label>
                            <input 
                                type="text" 
                                class="form-control @error('departamento') is-invalid @enderror" 
                                id="departamento" 
                                name="departamento" 
                                value="{{ old('departamento', $concentrado->departamento) }}">
                            @error('departamento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Conclusiones 1-5 -->
                        @for($i = 1; $i <= 5; $i++)
                        <div class="mb-3">
                            <label for="conclusion{{ $i }}" class="form-label">Conclusión {{ $i }}</label>
                            <input 
                                type="text" 
                                class="form-control @error('conclusion'.$i) is-invalid @enderror" 
                                id="conclusion{{ $i }}" 
                                name="conclusion{{ $i }}" 
                                value="{{ old('conclusion'.$i, $concentrado->{'conclusion'.$i}) }}">
                            @error('conclusion'.$i)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endfor

                        <!-- Resultados 1-2 -->
                        @for($i = 1; $i <= 2; $i++)
                        <div class="mb-3">
                            <label for="resultados{{ $i }}" class="form-label">Resultados {{ $i }}</label>
                            <input 
                                type="text" 
                                class="form-control @error('resultados'.$i) is-invalid @enderror" 
                                id="resultados{{ $i }}" 
                                name="resultados{{ $i }}" 
                                value="{{ old('resultados'.$i, $concentrado->{'resultados'.$i}) }}">
                            @error('resultados'.$i)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endfor

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('concentrado.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection