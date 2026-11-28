<?php

namespace App\Policies;

use App\Models\Incidente;
use App\Models\Usuario;

/**
 * POLICY: reglas de quién puede hacer qué con un incidente.
 * Laravel la encuentra sola por el nombre (Incidente → IncidentePolicy).
 * En el controlador se usa:  Gate::authorize('update', $incidente);
 */
class IncidentePolicy
{
    // Ver el detalle: el personal ve todos; el ciudadano solo los suyos
    public function view(Usuario $u, Incidente $i): bool
    {
        return !$u->tieneRol('Ciudadano') || (int) $i->ID_Usuario === (int) $u->ID_Usuario;
    }

    // Crear: todos menos el Desarrollador (que solo consulta)
    public function create(Usuario $u): bool
    {
        return $u->tieneRol('Ciudadano', 'Gestor de Reportes', 'Administrador');
    }

    // Editar: gestión siempre; ciudadano solo lo suyo y mientras esté "Activo"
    public function update(Usuario $u, Incidente $i): bool
    {
        if ($u->esGestion()) {
            return true;
        }
        return $u->tieneRol('Ciudadano') && (int) $i->ID_Usuario === (int) $u->ID_Usuario && $i->Estado === 'Activo';
    }

    // Eliminar: mismas reglas que editar
    public function delete(Usuario $u, Incidente $i): bool
    {
        return $this->update($u, $i);
    }

    // Registrar observaciones y cambiar el estado: solo gestión
    public function observar(Usuario $u, Incidente $i): bool
    {
        return $u->esGestion();
    }
}
