<?php

namespace App\Http\Controllers;

use App\Models\Incidente;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * CONTROLADOR del panel: según el rol, arma los datos y elige una vista distinta.
 */
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        switch ($u->Cargo) {
            case 'Ciudadano':
                return view('dashboard.ciudadano', [
                    'conteo' => $this->conteoEstados($u->ID_Usuario),
                    'recientes' => $u->incidentes()->orderByDesc('Codigo_Incidente')->take(5)->get(),
                ]);

            case 'Gestor de Reportes':
                return view('dashboard.gestor', [
                    'conteo' => $this->conteoEstados(),
                    'pendientes' => Incidente::with('usuario')->where('Estado', 'Activo')->orderBy('Fecha_Incidente')->take(10)->get(),
                    'porCategoria' => Incidente::where('Estado', '<>', 'Cerrado')
                        ->select('Categoria', DB::raw('COUNT(*) AS total'))->groupBy('Categoria')->orderByDesc('total')->get(),
                    'misAnalisis' => DB::table('Detalles_Analizado')->where('ID_Usuario', $u->ID_Usuario)->count(),
                ]);

            case 'Desarrollador':
                $tablas = ['Usuario', 'Incidente', 'Detalles_Analizado', 'Empresa', 'Recurso',
                           'Detalles_Verificar', 'Proyecto', 'Detalles_Usado', 'Detalles_Gestionado'];
                $registros = [];
                foreach ($tablas as $t) {
                    $registros[$t] = DB::table($t)->count();
                }
                return view('dashboard.desarrollador', [
                    'registros' => $registros,
                    'porRol' => $this->usuariosPorRol(),
                    'versionDb' => explode('-', DB::selectOne('SELECT VERSION() AS v')->v)[0],
                    'recientes' => Incidente::with('usuario')->orderByDesc('Codigo_Incidente')->take(5)->get(),
                ]);

            default: // Administrador
                return view('dashboard.administrador', [
                    'totalUsuarios' => Usuario::count(),
                    'activos' => Usuario::where('Estado', 'Activo')->count(),
                    'personal' => Usuario::where('Cargo', '<>', 'Ciudadano')->count(),
                    'conteo' => $this->conteoEstados(),
                    'porRol' => $this->usuariosPorRol(),
                    'ultimosUsuarios' => Usuario::orderByDesc('ID_Usuario')->take(5)->get(),
                ]);
        }
    }

    // Cuántos incidentes hay en cada estado (de un usuario, o de todos)
    private function conteoEstados(?int $idUsuario = null): array
    {
        $filas = Incidente::when($idUsuario, fn ($q) => $q->where('ID_Usuario', $idUsuario))
            ->select('Estado', DB::raw('COUNT(*) AS total'))->groupBy('Estado')->pluck('total', 'Estado');

        $conteo = [];
        foreach (Incidente::ESTADOS as $estado) {
            $conteo[$estado] = (int) ($filas[$estado] ?? 0);
        }
        $conteo['Total'] = array_sum($conteo);
        return $conteo;
    }

    private function usuariosPorRol()
    {
        return Usuario::select('Cargo', DB::raw('COUNT(*) AS total'))->groupBy('Cargo')->pluck('total', 'Cargo');
    }
}
