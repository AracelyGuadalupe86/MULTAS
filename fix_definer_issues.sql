-- Script para solucionar todos los problemas de DEFINER en la base de datos
-- Ejecutar este script en MySQL Workbench o phpMyAdmin

-- Cambiar el definer de todas las vistas a root@localhost
ALTER DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `multas_no_pagadas` AS SELECT count(`m`.`folio`) AS `noPagados`, year(`m`.`fecha_creada`) AS `año`, monthname(`m`.`fecha_creada`) AS `mes` FROM `multas` AS `m` WHERE `m`.`pagada` = 0 GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);

ALTER DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `multas_pagadas` AS SELECT count(`m`.`folio`) AS `pagadas`, year(`m`.`fecha_creada`) AS `añop`, monthname(`m`.`fecha_creada`) AS `mesp` FROM `multas` AS `m` WHERE `m`.`pagada` = 1 GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);

-- Crear el usuario ubiblioteca si no existe
CREATE USER IF NOT EXISTS 'ubiblioteca'@'localhost' IDENTIFIED BY 'biblioteca123';
GRANT ALL PRIVILEGES ON dbmultas.* TO 'ubiblioteca'@'localhost';
FLUSH PRIVILEGES;

-- O alternativamente, eliminar todas las vistas problemáticas y crearlas de nuevo
DROP VIEW IF EXISTS `multas_no_pagadas`;
DROP VIEW IF EXISTS `multas_pagadas`;

-- Crear vistas nuevas con definer correcto
CREATE DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `multas_no_pagadas` AS SELECT count(`m`.`folio`) AS `noPagados`, year(`m`.`fecha_creada`) AS `año`, monthname(`m`.`fecha_creada`) AS `mes` FROM `multas` AS `m` WHERE `m`.`pagada` = 0 GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);

CREATE DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `multas_pagadas` AS SELECT count(`m`.`folio`) AS `pagadas`, year(`m`.`fecha_creada`) AS `añop`, monthname(`m`.`fecha_creada`) AS `mesp` FROM `multas` AS `m` WHERE `m`.`pagada` = 1 GROUP BY year(`m`.`fecha_creada`), month(`m`.`fecha_creada`);
