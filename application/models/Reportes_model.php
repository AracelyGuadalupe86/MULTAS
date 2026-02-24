<?php

class Reportes_model extends CI_Model{
    public function __construct(){
        $this->load->database();
    }
    /*
    * se utiliza para obtener el reporte de todas las multas
    */
    public function get_datos(){
        // Usar SQL directo con parámetros para evitar problemas con vistas
        $sql = "SELECT 
                m.folio,
                m.fecha_creada,
                m.fecha_limite as fecha_vencido,
                e.nombre as etiqueta,
                e.id_etiqueta as id_etiqueta,
                p.nombre as personal,
                p.id_personal as id_personal,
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
                ORDER BY m.folio ASC";
        
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }

    public function get_reporte($yearInicio, $yearFin, $mesInicio, $mesFin){
        // Sanitizar parámetros
        $yearInicio = (int)$yearInicio;
        $yearFin = (int)$yearFin;
        $mesInicio = (int)$mesInicio;
        $mesFin = (int)$mesFin;
        
        // Usar consulta SQL directa sin dependencias de vistas o definers
        $sql = "SELECT 
                m.folio,
                m.total as monto,
                m.fecha_creada as 'fecha_creada',
                COALESCE(lis.nombre, 'Sin nombre') as nombre,
                CASE WHEN m.pagada = 1 THEN 'pagada' ELSE 'no pagada' END as status,
                CASE WHEN m.id_usuario = 0 OR m.id_usuario IS NULL 
                     THEN 'no pagada' 
                     ELSE COALESCE(CONCAT(COALESCE(u.nombres, ''), ' ', COALESCE(u.apellidos, '')), 'Sin asignar') 
                END as atendido
            FROM multas AS m 
                LEFT JOIN lista AS lis ON m.multado = lis.id
                LEFT JOIN usuarios AS u ON m.id_usuario = u.id
            WHERE 
                (YEAR(m.fecha_creada) >= ? AND YEAR(m.fecha_creada) <= ?)
                AND (MONTH(m.fecha_creada) >= ? AND MONTH(m.fecha_creada) <= ?)
            ORDER BY m.folio";
            
        $resultados = $this->db->query($sql, array($yearInicio, $yearFin, $mesInicio, $mesFin));
        return $resultados->result();
    }

    public function chart_data($year, $tipo){
        // Sanitizar parámetros
        $year = (int)$year;
        $tipo = strtolower(trim($tipo));
        
        if (!in_array($tipo, array('pagada', 'no pagada'))) {
            $tipo = 'pagada';
        }
        
        // Convertir 'pagada'/'no pagada' a valores numéricos
        $pagadaValue = ($tipo == 'pagada') ? 1 : 0;
        
        // Usar consulta SQL directa sin dependencias de vistas o definers
        $sql = "SELECT 
                COUNT(m.folio) as total,
                MONTH(m.fecha_creada) as 'mes'
            FROM multas as m 
            WHERE YEAR(m.fecha_creada) = ? 
            AND m.pagada = ?
            GROUP BY MONTH(m.fecha_creada)
            ORDER BY MONTH(m.fecha_creada)";
            
        $resultados = $this->db->query($sql, array($year, $pagadaValue));
        return $resultados->result();
    }
}
?>