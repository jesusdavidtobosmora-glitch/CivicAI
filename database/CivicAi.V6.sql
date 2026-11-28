CREATE DATABASE CivicAI;
USE CivicAI;
 
CREATE TABLE Usuario (
    ID_Usuario SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Correo_Usuario VARCHAR(255) NOT NULL,
    Numero_Identificacion BIGINT UNSIGNED NOT NULL UNIQUE,
    Contrasena VARCHAR(255) NOT NULL,
    Telefono Varchar (13) NOT NULL,
    Nombre_Completo VARCHAR(255) NOT NULL,
    Cargo ENUM('Ciudadano','Administrador','Desarrollador','Gestor de Reportes') NOT NULL,
    Salario DECIMAL(12,2) UNSIGNED NULL,
    Fecha_Contratacion DATE NULL DEFAULT NULL,
    Fecha_Retiro DATE NULL DEFAULT NULL,
    Nivel_Educativo ENUM('Profesional','Tecnico','Tecnologo','Bachiller') NULL,
    Direccion VARCHAR(255) NULL,
    Genero ENUM('Masculino','Femenino','Otro') NULL,
    Anos_Experiencia TINYINT UNSIGNED NULL,
    Tipo_Contrato ENUM('Prestacion de Servicios','Obra Labor','Termino Definido','Termino Indefinido') NULL,
    Dependencia ENUM('Desarrollo','Gestion','Administradores') NULL,
    Jornada_Laboral ENUM('Jornada completa','Medio Tiempo','Rotativo') NULL,
    Modalidad ENUM('Presencial','Hibrido','Remoto') NULL,
    Estado ENUM('Activo','Inactivo','Suspendido') NOT NULL DEFAULT 'Activo'
);
 
CREATE TABLE Incidente (
    Codigo_Incidente SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Fecha_Incidente DATE NOT NULL,
    Descripcion VARCHAR(255) NOT NULL,
    Ubicacion VARCHAR(255) NOT NULL,
    Estado ENUM('Activo','Cerrado','En Progreso','Pausa') NOT NULL,
    Categoria ENUM('Infraestructura','Alumbrado','Aseo','Movilidad') NOT NULL,
    ID_Usuario SMALLINT UNSIGNED NOT NULL,
    CONSTRAINT fk_incidente_usuario
	FOREIGN KEY (ID_Usuario) REFERENCES Usuario(ID_Usuario)
);
 
CREATE TABLE Detalles_Analizado (
    ID_Usuario SMALLINT UNSIGNED NOT NULL,
    Codigo_Incidente SMALLINT UNSIGNED NOT NULL,
    Observaciones VARCHAR(255) NOT NULL,
    Fecha_Validacion DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (ID_Usuario, Codigo_Incidente),
    CONSTRAINT fk_analizado_usuario
        FOREIGN KEY (ID_Usuario) REFERENCES Usuario(ID_Usuario),
    CONSTRAINT fk_analizado_Incidente
        FOREIGN KEY (Codigo_Incidente) REFERENCES Incidente(Codigo_Incidente)
);
 
CREATE TABLE Empresa (
    Numero_Empresa SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    NIT VARCHAR(20) NULL,
    Nombre_Empresa VARCHAR(255) NOT NULL,
    Correo_Empresa VARCHAR(255) NOT NULL,
    Direccion VARCHAR(255) NOT NULL,
    Responsable_Empresa VARCHAR(255) NOT NULL,
    Cuenta_Ahorros VARCHAR(255) NULL,
    Numero_Nequi VARCHAR(13) NULL,
    Estado_Empresa ENUM('Activa','Inactiva','Suspendida') NOT NULL DEFAULT 'Activa'
);
 
CREATE TABLE Recurso (
    ID_Recurso SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Cantidad_disponible DECIMAL(12,2) UNSIGNED NULL,
    Cantidad_Donada DECIMAL(12,2) UNSIGNED NOT NULL,
    Fecha_Donacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Tipo_Bien ENUM('Economico','Materiales','Servicios') NOT NULL,
    Categoria_Recurso ENUM('Infraestructura','Alumbrado','Aseo','Movilidad') NOT NULL,
    unidad_medida VARCHAR(255) NULL,
    Numero_Empresa SMALLINT UNSIGNED NOT NULL,
    Estado ENUM('En Stock','Usado','Sin Stock') NOT NULL DEFAULT 'En Stock',
    Observaciones VARCHAR(255) NULL,
    CONSTRAINT fk_recurso_empresa
        FOREIGN KEY (Numero_Empresa) REFERENCES Empresa(Numero_Empresa)
);
 
CREATE TABLE Detalles_Verificar (
    ID_Recurso SMALLINT UNSIGNED NOT NULL,
    Codigo_Incidente SMALLINT UNSIGNED NOT NULL,
    Responsable_Verificacion VARCHAR(255) NOT NULL,
    Fecha_Verificacion DATETIME NOT NULL,
    PRIMARY KEY (ID_Recurso, Codigo_Incidente),
    CONSTRAINT fk_verificar_recurso
        FOREIGN KEY (ID_Recurso) REFERENCES Recurso(ID_Recurso),
    CONSTRAINT fk_verificar_incidente
        FOREIGN KEY (Codigo_incidente) REFERENCES Incidente(Codigo_Incidente)
);
 
CREATE TABLE Proyecto (
    ID_Proyecto SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Fecha_Inicio DATE NOT NULL,
    Fecha_Fin DATE NOT NULL,
    Presupuesto DECIMAL(12,2) UNSIGNED NOT NULL,
    Nombre_Proyecto VARCHAR(255) NOT NULL,
    Descripcion_Proyecto VARCHAR(255) NOT NULL,
    Responsable_Proyecto VARCHAR(255) NOT NULL,
    Estado ENUM('Iniciado','Aprobado','Finalizado') NOT NULL DEFAULT 'Iniciado'
);
 
CREATE TABLE Detalles_Usado (
    ID_Recurso SMALLINT UNSIGNED NOT NULL,
    ID_Proyecto SMALLINT UNSIGNED NOT NULL,
    Cantidad_Usada DECIMAL(12,2) UNSIGNED NOT NULL,
    Fecha_Asignacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ID_Recurso, ID_Proyecto),
    CONSTRAINT fk_usado_recurso
        FOREIGN KEY (ID_Recurso) REFERENCES Recurso(ID_Recurso),
    CONSTRAINT fk_usado_proyecto
        FOREIGN KEY (ID_Proyecto) REFERENCES Proyecto(ID_Proyecto)
);
 
CREATE TABLE Detalles_Gestionado (
    Codigo_Incidente SMALLINT UNSIGNED NOT NULL,
    ID_Proyecto SMALLINT UNSIGNED NOT NULL,
    PRIMARY KEY (Codigo_Incidente, ID_Proyecto),
    CONSTRAINT fk_gestionado_incidente
        FOREIGN KEY (Codigo_Incidente) REFERENCES Incidente(Codigo_Incidente),
    CONSTRAINT fk_gestionado_proyecto
        FOREIGN KEY (ID_Proyecto) REFERENCES Proyecto(ID_Proyecto)
);
 
DELIMITER //

CREATE PROCEDURE registrar_usuario(
    IN p_Correo_Usuario VARCHAR(255),
    IN p_Numero_Identificacion BIGINT UNSIGNED,
    IN p_Contrasena VARCHAR(255),
    IN p_Telefono VARCHAR(13),
    IN p_Nombre_Completo VARCHAR(255),
    IN p_Cargo VARCHAR(30),
    IN p_Salario DECIMAL(12,2) UNSIGNED,
    IN p_Fecha_Contratacion DATE,
    IN p_Fecha_Retiro DATE,
    IN p_Nivel_Educativo VARCHAR(30),
    IN p_Direccion VARCHAR(255),
    IN p_Genero VARCHAR(20),
    IN p_Anos_Experiencia TINYINT UNSIGNED,
    IN p_Tipo_Contrato VARCHAR(40),
    IN p_Dependencia VARCHAR(30),
    IN p_Jornada_Laboral VARCHAR(30),
    IN p_Modalidad VARCHAR(20),
    IN p_Estado VARCHAR(20)
)
BEGIN
    INSERT INTO Usuario (
        Correo_Usuario,
        Numero_Identificacion,
        Contrasena,
        Telefono,
        Nombre_Completo,
        Cargo,
        Salario,
        Fecha_Contratacion,
        Fecha_Retiro,
        Nivel_Educativo,
        Direccion,
        Genero,
        Anos_Experiencia,
        Tipo_Contrato,
        Dependencia,
        Jornada_Laboral,
        Modalidad,
        Estado
    )
    VALUES (
        p_Correo_Usuario,
        p_Numero_Identificacion,
        p_Contrasena,
        p_Telefono,
        p_Nombre_Completo,
        p_Cargo,
        p_Salario,
        p_Fecha_Contratacion,
        p_Fecha_Retiro,
        p_Nivel_Educativo,
        p_Direccion,
        p_Genero,
        p_Anos_Experiencia,
        p_Tipo_Contrato,
        p_Dependencia,
        p_Jornada_Laboral,
        p_Modalidad,
        COALESCE(p_Estado, 'Activo')
    );
END //



DROP PROCEDURE IF EXISTS registrar_incidente //

CREATE PROCEDURE registrar_incidente(
    IN p_Fecha_Incidente DATE,
    IN p_Descripcion VARCHAR(255),
    IN p_Ubicacion VARCHAR(255),
    IN p_Estado VARCHAR(30),
    IN p_Categoria VARCHAR(30),
    IN p_ID_Usuario SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO Incidente (
        Fecha_Incidente,
        Descripcion,
        Ubicacion,
        Estado,
        Categoria,
        ID_Usuario
    )
    VALUES (
        COALESCE(p_Fecha_Incidente, CURRENT_DATE()),
        p_Descripcion,
        p_Ubicacion,
        p_Estado,
        p_Categoria,
        p_ID_Usuario
    );
END //



CREATE PROCEDURE registrar_detalles_analizado(
    IN p_ID_Usuario SMALLINT UNSIGNED,
    IN p_Codigo_Incidente SMALLINT UNSIGNED,
    IN p_Observaciones VARCHAR(255),
    IN p_Fecha_Validacion DATETIME
)
BEGIN
    INSERT INTO Detalles_Analizado (
        ID_Usuario,
        Codigo_Incidente,
        Observaciones,
        Fecha_Validacion
    )
    VALUES (
        p_ID_Usuario,
        p_Codigo_Incidente,
        p_Observaciones,
        p_Fecha_Validacion
    );
END //


CREATE PROCEDURE registrar_empresa(
    IN p_NIT VARCHAR(20),
    IN p_Nombre_Empresa VARCHAR(255),
    IN p_Correo_Empresa VARCHAR(255),
    IN p_Direccion VARCHAR(255),
    IN p_Responsable_Empresa VARCHAR(255),
    IN p_Cuenta_Ahorros VARCHAR(255),
    IN p_Numero_Nequi VARCHAR(13),
    IN p_Estado_Empresa VARCHAR(20)
)
BEGIN
    INSERT INTO Empresa (
        NIT,
        Nombre_Empresa,
        Correo_Empresa,
        Direccion,
        Responsable_Empresa,
        Cuenta_Ahorros,
        Numero_Nequi,
        Estado_Empresa
    )
    VALUES (
        p_NIT,
        p_Nombre_Empresa,
        p_Correo_Empresa,
        p_Direccion,
        p_Responsable_Empresa,
        p_Cuenta_Ahorros,
        p_Numero_Nequi,
        COALESCE(p_Estado_Empresa, 'Activa')
    );
END //


CREATE PROCEDURE registrar_recurso(
    IN p_Cantidad_disponible DECIMAL(12,2) UNSIGNED,
    IN p_Cantidad_Donada DECIMAL(12,2) UNSIGNED,
    IN p_Fecha_Donacion DATETIME,
    IN p_Tipo_Bien VARCHAR(30),
    IN p_Categoria_Recurso VARCHAR(30),
    IN p_unidad_medida VARCHAR(255),
    IN p_Numero_Empresa SMALLINT UNSIGNED,
    IN p_Estado VARCHAR(20),
    IN p_Observaciones VARCHAR(255)
)
BEGIN
    INSERT INTO Recurso (
        Cantidad_disponible,
        Cantidad_Donada,
        Fecha_Donacion,
        Tipo_Bien,
        Categoria_Recurso,
        unidad_medida,
        Numero_Empresa,
        Estado,
        Observaciones
    )
    VALUES (
        COALESCE(p_Cantidad_disponible, p_Cantidad_Donada),
        p_Cantidad_Donada,
        COALESCE(p_Fecha_Donacion, CURRENT_TIMESTAMP()),
        p_Tipo_Bien,
        p_Categoria_Recurso,
        p_unidad_medida,
        p_Numero_Empresa,
        COALESCE(p_Estado, 'En Stock'),
        p_Observaciones
    );
END //



CREATE PROCEDURE registrar_detalles_verificar(
    IN p_ID_Recurso SMALLINT UNSIGNED,
    IN p_Codigo_Incidente SMALLINT UNSIGNED,
    IN p_Responsable_Verificacion VARCHAR(255),
    IN p_Fecha_Verificacion DATETIME
)
BEGIN
    INSERT INTO Detalles_Verificar (
        ID_Recurso,
        Codigo_Incidente,
        Responsable_Verificacion,
        Fecha_Verificacion
    )
    VALUES (
        p_ID_Recurso,
        p_Codigo_Incidente,
        p_Responsable_Verificacion,
        COALESCE(p_Fecha_Verificacion, CURRENT_TIMESTAMP())
    );
END //



CREATE PROCEDURE registrar_proyecto(
    IN p_Fecha_Inicio DATE,
    IN p_Fecha_Fin DATE,
    IN p_Presupuesto DECIMAL(12,2) UNSIGNED,
    IN p_Nombre_Proyecto VARCHAR(255),
    IN p_Descripcion_Proyecto VARCHAR(255),
    IN p_Responsable_Proyecto VARCHAR(255),
    IN p_Estado VARCHAR(30)
)
BEGIN
    INSERT INTO Proyecto (
        Fecha_Inicio,
        Fecha_Fin,
        Presupuesto,
        Nombre_Proyecto,
        Descripcion_Proyecto,
        Responsable_Proyecto,
        Estado
    )
    VALUES (
        p_Fecha_Inicio,
        p_Fecha_Fin,
        p_Presupuesto,
        p_Nombre_Proyecto,
        p_Descripcion_Proyecto,
        p_Responsable_Proyecto,
        COALESCE(p_Estado, 'Iniciado')
    );
END //



CREATE PROCEDURE registrar_detalles_usado(
    IN p_ID_Recurso SMALLINT UNSIGNED,
    IN p_ID_Proyecto SMALLINT UNSIGNED,
    IN p_Cantidad_Usada DECIMAL(12,2) UNSIGNED,
    IN p_Fecha_Asignacion DATETIME
)
BEGIN
    INSERT INTO Detalles_Usado (
        ID_Recurso,
        ID_Proyecto,
        Cantidad_Usada,
        Fecha_Asignacion
    )
    VALUES (
        p_ID_Recurso,
        p_ID_Proyecto,
        p_Cantidad_Usada,
        COALESCE(p_Fecha_Asignacion, CURRENT_TIMESTAMP())
    );
END //



CREATE PROCEDURE registrar_detalles_gestionado(
    IN p_Codigo_Incidente SMALLINT UNSIGNED,
    IN p_ID_Proyecto SMALLINT UNSIGNED
)
BEGIN
    INSERT INTO Detalles_Gestionado (
        Codigo_Incidente,
        ID_Proyecto
    )
    VALUES (
        p_Codigo_Incidente,
        p_ID_Proyecto
    );
END //



DELIMITER ;

CALL registrar_usuario(
    'laura.rojas@correo.com',
    1012345678,
    'Laura2026*',
    '3105551234',
    'Laura Rojas Medina',
    'Ciudadano',
    NULL,
    NULL,
    NULL,
    'Bachiller',
    'Cra 15 # 80-20, Bogotá',
    'Femenino',
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    'Activo'
);

CALL registrar_usuario(
    'carlos.perez@civicai.co',
    1023456789,
    'Carlos#2026',
    '3126667788',
    'Carlos Pérez Gómez',
    'Gestor de Reportes',
    3200000,
    '2025-03-01',
    NULL,
    'Tecnologo',
    'Calle 45 # 12-30, Bogotá',
    'Masculino',
    4,
    'Termino Definido',
    'Gestion',
    'Jornada completa',
    'Hibrido',
    'Activo'
);


CALL registrar_incidente(
    '2026-09-25',
    'Hueco grande en la vía principal',
    'Calle 10 # 5-20',
    'Activo',
    'Infraestructura',
    1
);
CALL registrar_Incidente(
    '2026-09-25',
    'Poste de luz sin funcionar hace una semana',
    'Parque El Virrey',
    'En Progreso',
    'Alumbrado',
    1
);


SELECT * FROM Usuario;
SELECT * FROM Incidente;


-- consulta de Usuarios y sus Incidentes reportados
SELECT
    u.ID_Usuario,
    u.Nombre_Completo,
    u.Cargo,
    r.Codigo_Incidente,
    r.Fecha_Incidente,
    r.Descripcion,
    r.Ubicacion,
    r.Categoria,
    r.Estado AS Estado_Incidente
FROM Usuario AS u
INNER JOIN Incidente AS r
    ON r.ID_Usuario = u.ID_Usuario
ORDER BY r.Fecha_Incidente DESC;

-- Cantidad de Incidentes reportados por usuario
SELECT
    u.ID_Usuario,
    u.Nombre_Completo,
    COUNT(r.Codigo_Incidente) AS Total_Incidente
FROM Usuario AS u
LEFT JOIN Incidente AS r
    ON r.ID_Usuario = u.ID_Usuario
GROUP BY
    u.ID_Usuario,
    u.Nombre_Completo
ORDER BY Total_Incidente DESC;

-- Empresas y sus los recursos que han donado
SELECT
    e.Numero_Empresa,
    e.Nombre_Empresa,
    e.Responsable_Empresa,
    rc.ID_Recurso,
    rc.Tipo_Bien,
    rc.Categoria_Recurso,
    rc.Cantidad_Donada,
    rc.Cantidad_disponible,
    rc.unidad_medida,
    rc.Fecha_Donacion,
    rc.Estado AS Estado_Recurso
FROM Empresa AS e
INNER JOIN Recurso AS rc
    ON rc.Numero_Empresa = e.Numero_Empresa
ORDER BY rc.Fecha_Donacion DESC;

-- Reportes gestionados por proyectos
SELECT
    r.Codigo_Incidente,
    r.Descripcion,
    p.ID_Proyecto,
    p.Nombre_Proyecto,
    p.Estado AS Estado_Proyecto
FROM Detalles_Gestionado AS dg
INNER JOIN Incidente AS r
    ON r.Codigo_Incidente = dg.Codigo_Incidente
INNER JOIN Proyecto AS p
    ON p.ID_Proyecto = dg.ID_Proyecto;

-- Recursos utilizados en proyectos
SELECT
    rc.ID_Recurso,
    rc.Categoria_Recurso,
    du.Cantidad_Usada,
    du.Fecha_Asignacion,
    p.ID_Proyecto,
    p.Nombre_Proyecto
FROM Detalles_Usado AS du
INNER JOIN Recurso AS rc
    ON rc.ID_Recurso = du.ID_Recurso
INNER JOIN Proyecto AS p
    ON p.ID_Proyecto = du.ID_Proyecto;