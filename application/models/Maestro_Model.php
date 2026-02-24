<?php

/**
 * Maestro_Model
 * Modelo para gestionar docentes
 */
class Maestro_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtiene lista de IDs de docentes
     */
    public function get_id()
    {
        $this->db->select('id');
        $this->db->from('docente');
        return $this->db->get()->result();
    }

    /**
     * Obtiene nombre del docente por ID
     */
    public function get_name($id)
    {
        $this->db->select('nombre');
        $this->db->from('viewnombremaestro');
        $this->db->where('id', (int)$id);
        return $this->db->get()->result();
    }
}
?>