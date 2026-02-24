-- Crear el stored procedure historial si no existe
DELIMITER $$

CREATE PROCEDURE `historial` (
    IN `inicioamo` INT,
    IN `finamo` INT, 
    IN `iniciomes` INT,
    IN `finmes` INT
)
BEGIN
    SELECT 
        m.folio,
        m.total as monto,
        m.fecha_creada as 'fecha_creada',
        lis.nombre,
        IF(m.pagada, 'pagada', 'no pagada') as status,
        IF(m.id_usuario = 0, 'no pagada', CONCAT(u.nombres, ' ', u.apellidos)) as atendido
    FROM multas AS m 
        INNER JOIN lista AS lis ON m.multado = lis.id
        LEFT JOIN usuarios AS u ON u.id = m.id_usuario
    WHERE 
        (YEAR(m.fecha_creada) >= inicioamo AND YEAR(m.fecha_creada) <= finamo)
        AND (MONTH(m.fecha_creada) >= iniciomes AND MONTH(m.fecha_creada) <= finmes)
    ORDER BY m.folio;
END$$

DELIMITER ;
