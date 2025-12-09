<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConcentradoAutoevaluacionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ptc_posgrado' => $this->ptc_posgrado,
            'ptcble' => $this->ptcble,
            'ptc_adscritos_sni' => $this->ptc_adscritos_sni,
            'academicos_consolidados' => $this->academicos_consolidados,
            'academicos_consolidacion' => $this->academicos_consolidacion,
            'academicos_formacion' => $this->academicos_formacion,
            'habilidades_docentes' => $this->habilidades_docentes,
            'cursos_capacitacion_profesional' => $this->cursos_capacitacion_profesional,
            'estudiantes_tutoria' => $this->estudiantes_tutoria,
            'eficiencia_egreso' => $this->eficiencia_egreso,
            'eficiencia_terminal' => $this->eficiencia_terminal,
            'estudiantes_residencias_extranjero' => $this->estudiantes_residencias_extranjero,
            'estudiantes_servicio_comunitario' => $this->estudiantes_servicio_comunitario,
            'estudiantes_proyectos_inv' => $this->estudiantes_proyectos_inv,
            'profesores_organismo_empresarial' => $this->profesores_organismo_empresarial,
            'anio' => $this->anio,
            'departamento' => $this->departamento,
            'conclusion1' => $this->conclusion1,
            'conclusion2' => $this->conclusion2,
            'conclusion3' => $this->conclusion3,
            'conclusion4' => $this->conclusion4,
            'conclusion5' => $this->conclusion5,
            'resultados1' => $this->resultados1,
            'resultados2' => $this->resultados2,
            'created_at' => $this->created_at, 
            'updated_at' => $this->updated_at,
        ];

    }
}
