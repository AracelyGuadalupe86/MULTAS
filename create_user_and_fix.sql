-- Script para crear el usuario ubiblioteca y solucionar problemas de definer
-- Ejecutar este script como root en phpMyAdmin o MySQL Workbench

-- 1. Crear el usuario ubiblioteca si no existe
CREATE USER IF NOT EXISTS 'ubiblioteca'@'localhost' IDENTIFIED BY 'biblioteca123';

-- 2. Dar todos los privilegios al usuario sobre la base de datos dbmultas
GRANT ALL PRIVILEGES ON dbmultas.* TO 'ubiblioteca'@'localhost';

-- 3. Recargar los privilegios
FLUSH PRIVILEGES;

-- 4. Verificar que el usuario fue creado
SELECT User, Host FROM mysql.user WHERE User = 'ubiblioteca';

-- 5. Opcional: Eliminar vistas problemáticas y recrearlas con el nuevo usuario
DROP VIEW IF EXISTS `multas_no_pagadas`;
DROP VIEW IF EXISTS `multas_pagadas`;

-- 6. Crear vistas con el nuevo usuario como definer
CREATE DEFINER=`ubiblioteca`@`localhost` SQL SECURITY DEFINER VIEW `multas_no_pagadas` AS 
SELECT count(`m`.`folio`) AS `noPagados`, 
       year(`m`.`fecha_creada`) AS `año`, 
       monthname(`m`.`fecha_creada`) AS `mes` 
FROM `multas` AS `m` 
WHERE `m`.`pagada` = 0 
GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);

CREATE DEFINER=`ubiblioteca`@`localhost` SQL SECURITY DEFINER VIEW `multas_pagadas` AS 
SELECT count(`m`.`folio`) AS `pagadas`, 
       year(`m`.`fecha_creada`) AS `añop`, 
       monthname(`m`.`fecha_creada`) AS `mesp` 
FROM `multas` AS `m` 
WHERE `m`.`pagada` = 1 
GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);

-- 7. Verificar que las vistas fueron creadas correctamente
SHOW FULL TABLES FROM dbmultas WHERE TABLE_TYPE LIKE 'VIEW';
