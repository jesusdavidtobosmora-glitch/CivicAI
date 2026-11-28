<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * MODELO Usuario → tabla "Usuario".
 * Extiende Authenticatable para que Laravel pueda iniciar sesión con él (Auth::login).
 */
class Usuario extends Authenticatable
{
    public const ROLES = ['Ciudadano', 'Gestor de Reportes', 'Desarrollador', 'Administrador'];
    public const ESTADOS = ['Activo', 'Inactivo', 'Suspendido'];
    public const DEPENDENCIAS = ['Desarrollo', 'Gestion', 'Administradores'];
    public const MODALIDADES = ['Presencial', 'Hibrido', 'Remoto'];

    protected $table = 'Usuario';
    protected $primaryKey = 'ID_Usuario';
    public $timestamps = false;          // la tabla no tiene created_at / updated_at
    protected $rememberTokenName = '';   // la tabla no tiene columna remember_token

    protected $fillable = [
        'Correo_Usuario', 'Numero_Identificacion', 'Contrasena', 'Telefono', 'Nombre_Completo',
        'Cargo', 'Salario', 'Fecha_Contratacion', 'Fecha_Retiro', 'Nivel_Educativo', 'Direccion',
        'Genero', 'Anos_Experiencia', 'Tipo_Contrato', 'Dependencia', 'Jornada_Laboral', 'Modalidad', 'Estado',
    ];

    protected $hidden = ['Contrasena'];  // nunca se envía la contraseña en JSON

    // Laravel busca la contraseña en "password"; aquí le decimos que se llama "Contrasena"
    public function getAuthPassword()
    {
        return $this->Contrasena;
    }

    public function getAuthPasswordName()
    {
        return 'Contrasena';
    }

    // Relación: un usuario reporta muchos incidentes
    public function incidentes()
    {
        return $this->hasMany(Incidente::class, 'ID_Usuario', 'ID_Usuario');
    }

    // ¿Tiene alguno de estos roles?
    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->Cargo, $roles, true);
    }

    // Gestor de Reportes o Administrador
    public function esGestion(): bool
    {
        return $this->tieneRol('Gestor de Reportes', 'Administrador');
    }
}
