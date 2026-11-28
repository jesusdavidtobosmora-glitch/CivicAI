<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Datos de prueba: un usuario por rol y algunos incidentes.
 *   Ciudadano           laura.rojas@correo.com   / Ciudadano2026*
 *   Gestor de Reportes  carlos.perez@civicai.co  / Gestor2026*
 *   Desarrollador       dev@civicai.co           / Dev2026*
 *   Administrador       admin@civicai.co         / Admin2026*
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['laura.rojas@correo.com', 1012345678, 'Ciudadano2026*', '3105551234', 'Laura Rojas Medina', 'Ciudadano', null, null],
            ['carlos.perez@civicai.co', 1023456789, 'Gestor2026*', '3126667788', 'Carlos Pérez Gómez', 'Gestor de Reportes', 'Gestion', 'Hibrido'],
            ['dev@civicai.co', 1000000002, 'Dev2026*', '3000000002', 'Desarrollador CivicAI', 'Desarrollador', 'Desarrollo', 'Remoto'],
            ['admin@civicai.co', 1000000001, 'Admin2026*', '3000000001', 'Administrador CivicAI', 'Administrador', 'Administradores', 'Presencial'],
        ];

        $ids = [];
        foreach ($usuarios as [$correo, $cedula, $clave, $tel, $nombre, $cargo, $dep, $mod]) {
            $ids[$cargo] = DB::table('Usuario')->insertGetId([
                'Correo_Usuario' => $correo,
                'Numero_Identificacion' => $cedula,
                'Contrasena' => Hash::make($clave),
                'Telefono' => $tel,
                'Nombre_Completo' => $nombre,
                'Cargo' => $cargo,
                'Fecha_Contratacion' => $cargo === 'Ciudadano' ? null : now()->toDateString(),
                'Dependencia' => $dep,
                'Modalidad' => $mod,
                'Estado' => 'Activo',
            ]);
        }

        $laura = $ids['Ciudadano'];
        $incidentes = [
            ['2026-09-25', 'Hueco grande en la vía principal', 'Calle 10 # 5-20', 'Activo', 'Infraestructura'],
            ['2026-09-25', 'Poste de luz sin funcionar hace una semana', 'Parque El Virrey', 'En Progreso', 'Alumbrado'],
            ['2026-11-20', 'Basura acumulada junto al paradero', 'Carrera 51 # 47-10, Tunjuelito', 'Activo', 'Aseo'],
        ];
        foreach ($incidentes as [$fecha, $desc, $ubic, $estado, $cat]) {
            DB::table('Incidente')->insert([
                'Fecha_Incidente' => $fecha, 'Descripcion' => $desc, 'Ubicacion' => $ubic,
                'Estado' => $estado, 'Categoria' => $cat, 'ID_Usuario' => $laura,
            ]);
        }

        DB::table('Detalles_Analizado')->insert([
            'ID_Usuario' => $ids['Gestor de Reportes'],
            'Codigo_Incidente' => 2,
            'Observaciones' => 'Cuadrilla de alumbrado asignada para esta semana.',
            'Fecha_Validacion' => now(),
        ]);
    }
}
