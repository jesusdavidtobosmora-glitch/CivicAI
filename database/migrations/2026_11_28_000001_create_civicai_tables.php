<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Crea las tablas de CivicAI con los mismos nombres y columnas del script CivicAi.V6.sql.
 * Ejecutar con:  php artisan migrate --seed
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Usuario', function (Blueprint $t) {
            $t->smallIncrements('ID_Usuario');
            $t->string('Correo_Usuario', 255)->unique();
            $t->unsignedBigInteger('Numero_Identificacion')->unique();
            $t->string('Contrasena', 255);
            $t->string('Telefono', 13);
            $t->string('Nombre_Completo', 255);
            $t->enum('Cargo', ['Ciudadano', 'Administrador', 'Desarrollador', 'Gestor de Reportes']);
            $t->decimal('Salario', 12, 2)->nullable();
            $t->date('Fecha_Contratacion')->nullable();
            $t->date('Fecha_Retiro')->nullable();
            $t->enum('Nivel_Educativo', ['Profesional', 'Tecnico', 'Tecnologo', 'Bachiller'])->nullable();
            $t->string('Direccion', 255)->nullable();
            $t->enum('Genero', ['Masculino', 'Femenino', 'Otro'])->nullable();
            $t->unsignedTinyInteger('Anos_Experiencia')->nullable();
            $t->enum('Tipo_Contrato', ['Prestacion de Servicios', 'Obra Labor', 'Termino Definido', 'Termino Indefinido'])->nullable();
            $t->enum('Dependencia', ['Desarrollo', 'Gestion', 'Administradores'])->nullable();
            $t->enum('Jornada_Laboral', ['Jornada completa', 'Medio Tiempo', 'Rotativo'])->nullable();
            $t->enum('Modalidad', ['Presencial', 'Hibrido', 'Remoto'])->nullable();
            $t->enum('Estado', ['Activo', 'Inactivo', 'Suspendido'])->default('Activo');
        });

        Schema::create('Incidente', function (Blueprint $t) {
            $t->smallIncrements('Codigo_Incidente');
            $t->date('Fecha_Incidente');
            $t->string('Descripcion', 255);
            $t->string('Ubicacion', 255);
            $t->enum('Estado', ['Activo', 'Cerrado', 'En Progreso', 'Pausa']);
            $t->enum('Categoria', ['Infraestructura', 'Alumbrado', 'Aseo', 'Movilidad']);
            $t->unsignedSmallInteger('ID_Usuario');
            $t->foreign('ID_Usuario')->references('ID_Usuario')->on('Usuario');
        });

        Schema::create('Detalles_Analizado', function (Blueprint $t) {
            $t->unsignedSmallInteger('ID_Usuario');
            $t->unsignedSmallInteger('Codigo_Incidente');
            $t->string('Observaciones', 255);
            $t->dateTime('Fecha_Validacion')->nullable();
            $t->primary(['ID_Usuario', 'Codigo_Incidente']);
            $t->foreign('ID_Usuario')->references('ID_Usuario')->on('Usuario');
            $t->foreign('Codigo_Incidente')->references('Codigo_Incidente')->on('Incidente');
        });

        Schema::create('Empresa', function (Blueprint $t) {
            $t->smallIncrements('Numero_Empresa');
            $t->string('NIT', 20)->nullable();
            $t->string('Nombre_Empresa', 255);
            $t->string('Correo_Empresa', 255);
            $t->string('Direccion', 255);
            $t->string('Responsable_Empresa', 255);
            $t->string('Cuenta_Ahorros', 255)->nullable();
            $t->string('Numero_Nequi', 13)->nullable();
            $t->enum('Estado_Empresa', ['Activa', 'Inactiva', 'Suspendida'])->default('Activa');
        });

        Schema::create('Recurso', function (Blueprint $t) {
            $t->smallIncrements('ID_Recurso');
            $t->decimal('Cantidad_disponible', 12, 2)->nullable();
            $t->decimal('Cantidad_Donada', 12, 2);
            $t->dateTime('Fecha_Donacion')->useCurrent();
            $t->enum('Tipo_Bien', ['Economico', 'Materiales', 'Servicios']);
            $t->enum('Categoria_Recurso', ['Infraestructura', 'Alumbrado', 'Aseo', 'Movilidad']);
            $t->string('unidad_medida', 255)->nullable();
            $t->unsignedSmallInteger('Numero_Empresa');
            $t->enum('Estado', ['En Stock', 'Usado', 'Sin Stock'])->default('En Stock');
            $t->string('Observaciones', 255)->nullable();
            $t->foreign('Numero_Empresa')->references('Numero_Empresa')->on('Empresa');
        });

        Schema::create('Detalles_Verificar', function (Blueprint $t) {
            $t->unsignedSmallInteger('ID_Recurso');
            $t->unsignedSmallInteger('Codigo_Incidente');
            $t->string('Responsable_Verificacion', 255);
            $t->dateTime('Fecha_Verificacion');
            $t->primary(['ID_Recurso', 'Codigo_Incidente']);
            $t->foreign('ID_Recurso')->references('ID_Recurso')->on('Recurso');
            $t->foreign('Codigo_Incidente')->references('Codigo_Incidente')->on('Incidente');
        });

        Schema::create('Proyecto', function (Blueprint $t) {
            $t->smallIncrements('ID_Proyecto');
            $t->date('Fecha_Inicio');
            $t->date('Fecha_Fin');
            $t->decimal('Presupuesto', 12, 2);
            $t->string('Nombre_Proyecto', 255);
            $t->string('Descripcion_Proyecto', 255);
            $t->string('Responsable_Proyecto', 255);
            $t->enum('Estado', ['Iniciado', 'Aprobado', 'Finalizado'])->default('Iniciado');
        });

        Schema::create('Detalles_Usado', function (Blueprint $t) {
            $t->unsignedSmallInteger('ID_Recurso');
            $t->unsignedSmallInteger('ID_Proyecto');
            $t->decimal('Cantidad_Usada', 12, 2);
            $t->dateTime('Fecha_Asignacion')->useCurrent();
            $t->primary(['ID_Recurso', 'ID_Proyecto']);
            $t->foreign('ID_Recurso')->references('ID_Recurso')->on('Recurso');
            $t->foreign('ID_Proyecto')->references('ID_Proyecto')->on('Proyecto');
        });

        Schema::create('Detalles_Gestionado', function (Blueprint $t) {
            $t->unsignedSmallInteger('Codigo_Incidente');
            $t->unsignedSmallInteger('ID_Proyecto');
            $t->primary(['Codigo_Incidente', 'ID_Proyecto']);
            $t->foreign('Codigo_Incidente')->references('Codigo_Incidente')->on('Incidente');
            $t->foreign('ID_Proyecto')->references('ID_Proyecto')->on('Proyecto');
        });
    }

    public function down(): void
    {
        foreach (['Detalles_Gestionado', 'Detalles_Usado', 'Proyecto', 'Detalles_Verificar', 'Recurso',
                  'Empresa', 'Detalles_Analizado', 'Incidente', 'Usuario'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }
};
