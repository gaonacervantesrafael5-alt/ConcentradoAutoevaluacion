<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('concentrado_autoevaluacions', function (Blueprint $table) {
           $table->id();
           $table->string('ptc_posgrado',50);
           $table->string('ptcble',50);
           $table->string('ptc_adscritos_sni',50);
           $table->string('academicos_consolidados',50);
           $table->string('academicos_consolidacion',50);
           $table->string('academicos_formacion',50);
           $table->string('habilidades_docentes',50);
           $table->string('cursos_capacitacion_profesional',50);
           $table->string('estudiantes_tutoria',50);
           $table->string('eficiencia_egreso',50);
           $table->string('eficiencia_terminal',50);
           $table->string('estudiantes_residencias_extranjero',50);
           $table->string('estudiantes_servicio_comunitario',50)->nullable();
           $table->string('estudiantes_proyectos_inv',50)->nullable();
           $table->string('profesores_organismo_empresarial',50)->nullable();
           $table->integer('anio')->nullable();
           $table->string('departamento',50)->nullable();
           $table->string('conclusion1',50)->nullable();
           $table->string('conclusion2',50)->nullable();
           $table->string('conclusion3',50)->nullable();
           $table->string('conclusion4',50)->nullable();
           $table->string('conclusion5',50)->nullable();
           $table->string('resultados1',50)->nullable();
           $table->string('resultados2',50)->nullable();
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concentrado_autoevaluacions');
    }
};
