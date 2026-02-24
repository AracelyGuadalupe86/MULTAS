<?php

/**
 * Estudiante_Model
 * Modelo para gestionar datos de estudiantes
 */
class Estudiante_Model extends CI_Model
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtiene lista de matrículas de todos los estudiantes
     * @return array - Resultados de la consulta
     */
    public function get_select()
    {
        $this->db->select('matricula');
        $this->db->from('estudiante');
        return $this->db->get()->result();
    }

    /**
     * Obtiene nombre del alumno según matrícula
     * @param string $matricula - Matrícula del alumno
     * @return array - Resultados de la consulta
     */
    public function get_name($matricula)
    {
        $this->db->select('nombre');
        $this->db->from('viewnombreALumno');
        $this->db->where('matricula', $matricula);
        return $this->db->get()->result();
    }

    /**
     * Obtiene datos completos del alumno por matrícula
     * @param string $matricula - Matrícula del alumno
     * @return array - Datos completos del alumno
     */
    public function get_alumno_by_matricula($matricula)
    {
        $this->db->select('matricula, nombre, apellido_paterno, apellido_materno');
        $this->db->from('estudiante');
        $this->db->where('matricula', $matricula);
        return $this->db->get()->result();
    }
}
?>