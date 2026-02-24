-- =========================================================
-- SOLUCIÓN ALTERNATIVA PARA ERROR 1449
-- =========================================================
-- Este script recrea las tablas afectadas SIN usar vistas

USE dbmultas;

-- =========================================================
-- OPCIÓN 1: Si 'lista' es una VISTA, recrearla
-- =========================================================

-- Ver qué es 'lista':
SHOW FULL TABLES WHERE Table_name = 'lista';

-- Si es una VIEW, eliminarla y recrearla:
DROP VIEW IF EXISTS lista;

-- Recrear la vista sin DEFINER:
CREATE VIEW lista AS
SELECT 
    ad.id as id,
    CONCAT(ad.nombre, ' ', ad.apellido_paterno, ' ', ad.apellido_materno) as nombre,
    ar.nombre as area
FROM administrativo ad
LEFT JOIN area ar ON ad.area = ar.id_area;

-- =========================================================
-- OPCIÓN 2: Si alguna otra tabla es VISTA problemática
-- =========================================================

-- Buscar todas las vistas:
SELECT TABLE_NAME, TABLE_TYPE 
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'dbmultas' 
AND TABLE_TYPE = 'VIEW';

-- Si encuentra vistas, eliminarlas y recrearlas sin DEFINER

-- =========================================================
-- OPCIÓN 3: Usar tabla de administrativo directamente
-- =========================================================

-- El modelo ya fue actualizado para usar:
-- administrativo ad 
-- en lugar de 
-- lista l

-- Verifica que administrativo exista:
SHOW TABLES LIKE 'administrativo';

-- =========================================================
-- VERIFICACIÓN FINAL
-- =========================================================

-- Ejecuta el query del reporte directamente:
SELECT 
    m.folio,
    m.fecha_creada,
    m.fecha_limite as fecha_vencido,
    e.nombre as etiqueta,
    p.nombre as personal,
    m.multado as id_multado,
    CONCAT(ad.nombre, ' ', ad.apellido_paterno, ' ', ad.apellido_materno) as nombre_multado,
    ar.nombre as area,
    m.total as cobrado,
    IF(m.id_usuario = 0, 'Sin pagar', CONCAT(u.nombres, ' ', u.apellidos)) as atendido
FROM multas m 
INNER JOIN etiqueta e ON m.etiqueta = e.id_etiqueta 
INNER JOIN personal p ON m.tipo_personal = p.id_personal 
INNER JOIN administrativo ad ON m.multado = ad.id
INNER JOIN area ar ON ad.area = ar.id_area
LEFT JOIN usuarios u ON m.id_usuario = u.id 
ORDER BY m.folio ASC;
