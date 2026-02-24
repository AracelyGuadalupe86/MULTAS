<?php
class Inventario_Model extends CI_Model{
    public function __construct(){
        $this->load->database();
    }
    public function get_no_inventario(){
        $query = "SELECT No_inventario FROM inventario_biblioteca ORDER BY No_inventario ASC;";
        $resultado = $this->db->query($query);
        return $resultado->result();
    }
    public function get_inventario_data($no_inv){
        // Usar prepared statements para evitar SQL injection
        $this->db->select('No_inventario, Titulo, Autor AS autor, Editorial AS editorial, Edicion_Anio AS edicion, ISBN AS isbn, id_material');
        $this->db->where('No_inventario', $no_inv);
        $resultado = $this->db->get('inventario_biblioteca');
        return $resultado->result();
    }
    
    /**
     * Obtiene datos de inventario por número
     * @param string $no_inventario Número de inventario
     * @return array Datos del inventario
     */
    public function get_inventario_by_no($no_inventario)
    {
        $this->db->select('No_inventario, Titulo, Autor AS autor, Editorial AS editorial, Edicion_Anio AS edicion, ISBN AS isbn, id_material');
        $this->db->where('No_inventario', $no_inventario);
        $resultado = $this->db->get('inventario_biblioteca');
        return $resultado->result();
    }
    
    /**
     * Obtiene inventario con paginación
     * @param int $limit Cantidad de registros por página
     * @param int $offset Desplazamiento
     * @return array Resultados paginados
     */
    public function get_inventario($limit = 50, $offset = 0){
        $this->db->select('*');
        $this->db->order_by('No_inventario', 'ASC');
        $this->db->limit($limit, $offset);
        $resultado = $this->db->get('inventario_biblioteca');
        return $resultado->result();
    }
    
    /**
     * Obtiene el total de registros en inventario
     * @return int Total de registros
     */
    public function get_inventario_total(){
        return $this->db->count_all('inventario_biblioteca');
    }
    
    /**
     * Busca inventario con filtros y paginación
     * @param array $filtros Filtros de búsqueda
     * @param int $limit Registros por página
     * @param int $offset Desplazamiento
     * @return array Resultados
     */
    public function buscar_inventario($filtros = [], $limit = 50, $offset = 0){
        $this->db->select('*');
        
        if (!empty($filtros['titulo'])) {
            $this->db->like('Titulo', $filtros['titulo']);
        }
        if (!empty($filtros['autor'])) {
            $this->db->like('Autor', $filtros['autor']);
        }
        if (!empty($filtros['editorial'])) {
            $this->db->like('Editorial', $filtros['editorial']);
        }
        if (!empty($filtros['isbn'])) {
            $this->db->like('ISBN', $filtros['isbn']);
        }
        
        $this->db->order_by('No_inventario', 'ASC');
        $this->db->limit($limit, $offset);
        $resultado = $this->db->get('inventario_biblioteca');
        return $resultado->result();
    }
    
    /**
     * Cuenta búsquedas con filtros
     * @param array $filtros
     * @return int Total de resultados
     */
    public function contar_busqueda($filtros = []){
        if (!empty($filtros['titulo'])) {
            $this->db->like('Titulo', $filtros['titulo']);
        }
        if (!empty($filtros['autor'])) {
            $this->db->like('Autor', $filtros['autor']);
        }
        if (!empty($filtros['editorial'])) {
            $this->db->like('Editorial', $filtros['editorial']);
        }
        if (!empty($filtros['isbn'])) {
            $this->db->like('ISBN', $filtros['isbn']);
        }
        
        return $this->db->count_all_results('inventario_biblioteca');
    }
    public function insertar_inventario($no_inv, $titulo, $autor, $editorial, $edicon, $isbn){
        $data = array(
            'No_inventario' => $no_inv,
            'Titulo' => $titulo,
            'Autor' => $autor,
            'Editorial' => $editorial,
            'Edicion_Anio' => $edicon,
            'ISBN' => $isbn
        );
        $this->db->insert('inventario_biblioteca', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function actualizar_inventario($no_inv, $titulo, $autor, $editorial, $edicion, $isbn){
        $data = array(
            'Titulo' => $titulo,
            'Autor' => $autor,
            'Editorial' => $editorial,
            'Edicion_Anio' => $edicion,
            'ISBN' => $isbn
        );
        $this->db->where('No_inventario', $no_inv);
        $this->db->update('inventario_biblioteca', $data);
        return ($this->db->affected_rows() >= 0) ? true : false;
    }

    public function eliminar_inventario($no_inv){
        $this->db->where('No_inventario', $no_inv);
        $this->db->delete('inventario_biblioteca');
        return ($this->db->affected_rows() != 0) ? true : false;
    }
}
?>