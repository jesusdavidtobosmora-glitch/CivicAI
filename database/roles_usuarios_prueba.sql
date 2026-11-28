/* Ejecutar DESPUES de CivicAi.V6.sql, en phpMyAdmin, pestaña SQL.
   Se puede ejecutar varias veces sin error.
   Contraseñas: Laura = Ciudadano2026*  |  Carlos = Gestor2026*
                admin@civicai.co = Admin2026*  |  dev@civicai.co = Dev2026*  */
USE CivicAI;

/* Contraseñas de los usuarios de ejemplo, ahora con hash */
UPDATE Usuario SET Contrasena = '$2y$10$d2IGwOAchmIZW1Ksj3Fyzes8lPwcryAqJWHea.fk0rNW3XqUW473G' WHERE Correo_Usuario = 'laura.rojas@correo.com';
UPDATE Usuario SET Contrasena = '$2y$10$Zc3AzYeYJtPCQH3o61WCp.SlFWbm9/hfi/fXIcSj6l2wiLxUgW7Vu' WHERE Correo_Usuario = 'carlos.perez@civicai.co';

/* Si ya existian el admin y el desarrollador de prueba, se borran para crearlos de nuevo */
DELETE FROM Usuario WHERE Correo_Usuario IN ('admin@civicai.co', 'dev@civicai.co');

CALL registrar_usuario('admin@civicai.co', 1000000001, '$2y$10$xqPWIY.oC5aqANd/JU2Ii.M10s1iWtwjsB8HfDeDvpf8290GbZhZ6', '3000000001', 'Administrador CivicAI', 'Administrador', NULL, CURDATE(), NULL, 'Profesional', NULL, NULL, NULL, NULL, 'Administradores', NULL, 'Presencial', 'Activo');

CALL registrar_usuario('dev@civicai.co', 1000000002, '$2y$10$TTNjRF.eLpxY18YcIDjN5.6VQLqpDSyj1Ist/EAdeq7HRfuSCK9HG', '3000000002', 'Desarrollador CivicAI', 'Desarrollador', NULL, CURDATE(), NULL, 'Tecnologo', NULL, NULL, NULL, NULL, 'Desarrollo', NULL, 'Remoto', 'Activo');
