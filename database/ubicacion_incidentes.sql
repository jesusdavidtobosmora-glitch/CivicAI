/* Ejecutar en phpMyAdmin (pestaña SQL) DESPUÉS de CivicAi.V6.sql.
   Agrega las coordenadas GPS (opcionales) a los incidentes. Se puede ejecutar varias veces. */
USE CivicAI;

ALTER TABLE Incidente
    ADD COLUMN IF NOT EXISTS Latitud  DECIMAL(10,7) NULL,
    ADD COLUMN IF NOT EXISTS Longitud DECIMAL(10,7) NULL;
