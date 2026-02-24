-- =====================================================
-- OPTIMIZACIÓN DE TABLA INVENTARIO_BIBLIOTECA
-- =====================================================
-- Este archivo contiene los índices necesarios para 
-- mejorar el rendimiento de consultas de inventario

-- Verificar que exista la tabla
-- SHOW TABLES LIKE 'inventario_biblioteca';

-- 1. ÍNDICE PRIMARIO en No_inventario (si no existe)
-- ALTER TABLE inventario_biblioteca ADD PRIMARY KEY (No_inventario);

-- 2. ÍNDICES PARA BÚSQUEDAS (FULLTEXT o ÍNDICES NORMALES)
-- Crear índices para campos de búsqueda común
CREATE INDEX idx_titulo ON inventario_biblioteca (Titulo(50));
CREATE INDEX idx_autor ON inventario_biblioteca (Autor(50));
CREATE INDEX idx_editorial ON inventario_biblioteca (Editorial(50));
CREATE INDEX idx_isbn ON inventario_biblioteca (ISBN(20));

-- 3. ÍNDICE COMPUESTO para búsquedas frecuentes
CREATE INDEX idx_titulo_autor ON inventario_biblioteca (Titulo(30), Autor(30));

-- 4. ÍNDICE FULLTEXT para búsquedas más potentes (OPCIONAL)
-- Si usas MySQL 5.6+, esto mejora las búsquedas significativamente
ALTER TABLE inventario_biblioteca ADD FULLTEXT INDEX ft_busqueda (Titulo, Autor, Editorial, ISBN);

-- 5. VERIFICAR ÍNDICES CREADOS
SHOW INDEX FROM inventario_biblioteca;

-- =====================================================
-- ESTADÍSTICAS Y MANTENIMIENTO
-- =====================================================

-- Optimizar tabla después de cambios grandes
-- OPTIMIZE TABLE inventario_biblioteca;

-- Actualizar estadísticas de índices
-- ANALYZE TABLE inventario_biblioteca;

-- Ver información de la tabla
-- SELECT table_name, engine, table_rows, avg_row_length 
-- FROM information_schema.tables 
-- WHERE table_schema = DATABASE() AND table_name = 'inventario_biblioteca';
