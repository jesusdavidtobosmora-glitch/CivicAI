<?php

namespace App\Http\Controllers;

/**
 * Mensajes de validación en español, compartidos por todos los controladores.
 */
class Mensajes
{
    public static function reglas(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'email' => 'El :attribute no es válido.',
            'unique' => 'Ya existe un usuario con ese :attribute.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'max' => 'El campo :attribute admite máximo :max caracteres.',
            'digits_between' => 'El :attribute solo debe tener entre :min y :max dígitos.',
            'regex' => 'El :attribute no tiene un formato válido.',
            'confirmed' => 'Las contraseñas no coinciden.',
            'date' => 'La :attribute no es una fecha válida.',
            'before_or_equal' => 'La :attribute no puede ser futura.',
            'in' => 'El valor de :attribute no es válido.',
        ];
    }

    public static function campos(): array
    {
        return [
            'nombre' => 'nombre', 'apellidos' => 'apellidos', 'correo' => 'correo',
            'identificacion' => 'número de identificación', 'telefono' => 'teléfono', 'clave' => 'contraseña',
            'Fecha_Incidente' => 'fecha', 'Descripcion' => 'descripción', 'Ubicacion' => 'ubicación',
            'Categoria' => 'categoría', 'Estado' => 'estado', 'Observaciones' => 'observación',
            'Nombre_Completo' => 'nombre completo', 'Correo_Usuario' => 'correo',
            'Numero_Identificacion' => 'número de identificación', 'Telefono' => 'teléfono', 'Cargo' => 'rol',
            'Dependencia' => 'dependencia', 'Modalidad' => 'modalidad',
        ];
    }
}
