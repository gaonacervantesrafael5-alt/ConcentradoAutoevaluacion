<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class ConcentradoAutoevaluacion extends Model
{
    use HasFactory;

    protected $table='concentrado_autoevaluacions';

    protected $fillable=[
           'ptc_posgrado',
           'ptcble',
           'ptc_adscritos_sni',
           'academicos_consolidados',
           'academicos_consolidacion',
           'academicos_formacion',
           'habilidades_docentes',
           'cursos_capacitacion_profesional',
           'estudiantes_tutoria',
           'eficiencia_egreso',
           'eficiencia_terminal',
           'estudiantes_residencias_extranjero',
           'estudiantes_servicio_comunitario',
           'estudiantes_proyectos_inv',
           'profesores_organismo_empresarial',
           'anio',
           'departamento',
           'conclusion1',
           'conclusion2',
           'conclusion3',
           'conclusion4',
           'conclusion5',
           'resultados1',
           'resultados2',

    ];
}
