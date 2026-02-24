<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Alumno Controller
 * Gestiona operaciones relacionadas con estudiantes
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Estudiante_Model $Estudiante_Model
 */
class Alumno extends CI_Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Estudiante_Model');
    }

    /**
     * Obtiene nombre del estudiante según matrícula
     * @return void
     */
    public function get_name()
    {
        $matricula = trim($this->input->post('matricula', TRUE));

        if (empty($matricula)) {
            echo json_encode([
                'estado' => 'error',
                'nombre' => '',
                'mensaje' => 'Matrícula no válida'
            ]);
            return;
        }

        $datos = $this->Estudiante_Model->get_name($matricula);
        $nombre = '';

        if (!empty($datos)) {
            $nombre = isset($datos[0]->nombre) ? $datos[0]->nombre : '';
        }

        $respuesta = [
            'estado' => 'success',
            'nombre' => $nombre
        ];

        header('Content-Type: application/json');
        echo json_encode($respuesta);
    }

    /**
     * Obtiene datos completos del estudiante por matrícula
     * @return void
     */
    public function get_alumno_by_matricula()
    {
        $matricula = trim($this->input->post('matricula', TRUE));

        if (empty($matricula)) {
            echo json_encode([]);
            return;
        }

        $datos = $this->Estudiante_Model->get_alumno_by_matricula($matricula);
        
        header('Content-Type: application/json');
        echo json_encode($datos);
    }
}
?>
