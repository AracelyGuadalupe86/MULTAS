# ⚠️ SOLUCIÓN: Error 1449 - The user specified as a definer does not exist

## El Problema

```
Error Number: 1449
The user specified as a definer ('ubiblioteca'@'localhost') does not exist
```

Esto significa que los **procedimientos almacenados en MySQL** fueron creados con un usuario de producción (`ubiblioteca`) que no existe en tu XAMPP local.

---

## La Solución (3 pasos)

### Paso 1: Abre phpMyAdmin
```
http://localhost/phpmyadmin/
```

### Paso 2: Selecciona la base de datos `dbmultas`

### Paso 3: Ve a "SQL" y copia este código:

```sql
USE dbmultas;

DROP PROCEDURE IF EXISTS grafica_anual;
DROP PROCEDURE IF EXISTS historial;
DROP PROCEDURE IF EXISTS ultimo_id;

DELIMITER $$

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

CREATE DEFINER=`root`@`localhost` PROCEDURE `ultimo_id` ()
READS SQL DATA
BEGIN
    SELECT MAX(folio) as folio FROM multas;
END$$

DELIMITER ;
```

### Paso 4: Presiona "Ejecutar" (Ctrl+Enter)

---

## ✅ Si prefieres el método automático:

En terminal PowerShell:
```powershell
cd c:\xampp\mysql\bin

# Ejecutar el archivo SQL
.\mysql.exe -u root -h localhost dbmultas < c:\xampp\htdocs\Multas\FIX_ERROR_1449.sql
```

---

## 🎯 Alternativa (sin tocar SQL):

He actualizado el código PHP en `Reportes_model.php` para que use **Query Builder** en lugar de raw SQL. Esto evita el problema del definer.

Ahora los reportes deberían funcionar sin necesidad de recrear las stored procedures.

**Prueba accediendo a:** `http://localhost/Multas/reportes`

Si aún así no funciona, ejecuta el script SQL anterior.

---

## 📋 ¿Qué cambié en el código?

**ANTES (problematico):**
```php
$sql="SELECT ... FROM multas m INNER JOIN ...";
$resultados = $this->db->query($sql);
```

**AHORA (seguro):**
```php
$this->db->select(...);
$this->db->from('multas m');
$this->db->join(...);
$resultados = $this->db->get();
```

---

## 🚀 Próximos pasos

1. **Actualiza el navegador:** `http://localhost/Multas/reportes`
2. **Limpia caché:** `Ctrl+Shift+Delete`
3. **Recarga:** `F5`
4. Si ves la tabla sin errores, ¡listo! ✅
5. Si aún hay error, ejecuta el script SQL en phpMyAdmin

