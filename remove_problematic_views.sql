-- Script simple para eliminar vistas problemáticas que causan errores de definer
-- Ejecutar este script como root en phpMyAdmin

-- Eliminar vistas que tienen definers incorrectos
DROP VIEW IF EXISTS `multas_no_pagadas`;
DROP VIEW IF EXISTS `multas_pagadas`;

-- Verificar que las vistas fueron eliminadas
SHOW FULL TABLES FROM dbmultas WHERE TABLE_TYPE LIKE 'VIEW';

-- Nota: Las consultas del sistema ya fueron modificadas para no depender de estas vistas
-- El sistema funcionará correctamente sin estas vistas
