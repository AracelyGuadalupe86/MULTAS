-- =====================================================
-- FIX PARA ERROR 1449: Definer usuario no existe
-- =====================================================

-- Este script recreará los procedimientos almacenados 
-- con el usuario root@localhost que existe en tu XAMPP

-- Primero, usar la base de datos correcta
USE dbmultas;

-- =====================================================
-- LIMPIAR PROCEDIMIENTOS ANTIGUOS
-- =====================================================
DROP PROCEDURE IF EXISTS grafica_anual;
DROP PROCEDURE IF EXISTS historial;
DROP PROCEDURE IF EXISTS ultimo_id;

-- =====================================================
-- RECREAR PROCEDIMIENTOS CON USUARIO CORRECTO
-- =====================================================

DELIMITER $$

-- Procedimiento para obtener datos de gráfica anual
CREATE DEFINER=`root`@`localhost` PROCEDURE `grafica_anual` (
    IN `years` INT,
    IN `estado` VARCHAR(30)
)
READS SQL DATA
BEGIN
    IF estado = 'pagada' THEN
        SELECT COUNT(x.folio) as total, MONTH(x.fecha_creada) as mes
        FROM multas x
        WHERE YEAR(x.fecha_creada) = years
        AND x.id_usuario != 0
        GROUP BY MONTH(x.fecha_creada)
        ORDER BY mes;
    ELSE
        SELECT COUNT(x.folio) as total, MONTH(x.fecha_creada) as mes
        FROM multas x
        WHERE YEAR(x.fecha_creada) = years
        AND x.id_usuario = 0
        GROUP BY MONTH(x.fecha_creada)
        ORDER BY mes;
    END IF;
END$$

-- Procedimiento para obtener historial
CREATE DEFINER=`root`@`localhost` PROCEDURE `historial` (
    IN `inicioamo` INT,
    IN `finamo` INT,
    IN `iniciomes` INT,
    IN `finmes` INT
)
READS SQL DATA
BEGIN
    SELECT m.folio,
           m.total as monto,
           m.fecha_creada as fecha_creada,
           e.nombre as etiqueta,
           p.nombre as personal,
           m.multado as id_multado,
           l.nombre as nombre_multado,
           l.area as area,
           IF(m.id_usuario = 0, 'Sin pagar', CONCAT(u.nombres, ' ', u.apellidos)) as atendido
    FROM multas m
    INNER JOIN etiqueta e ON m.etiqueta = e.id_etiqueta
    INNER JOIN personal p ON m.tipo_personal = p.id_personal
    INNER JOIN lista l ON m.multado = l.id
    LEFT JOIN usuarios u ON m.id_usuario = u.id
    WHERE YEAR(m.fecha_creada) BETWEEN inicioamo AND finamo
    AND MONTH(m.fecha_creada) BETWEEN iniciomes AND finmes
    ORDER BY m.folio;
END$$

-- Procedimiento para obtener último ID
CREATE DEFINER=`root`@`localhost` PROCEDURE `ultimo_id` ()
READS SQL DATA
BEGIN
    SELECT MAX(folio) as folio FROM multas;
END$$

DELIMITER ;

-- =====================================================
-- VERIFICACIÓN
-- =====================================================
-- Si todo fue bien, deberías ver los 3 procedimientos:
SHOW PROCEDURE STATUS WHERE Db='dbmultas';

