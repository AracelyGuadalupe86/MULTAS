<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Maestro Controller
 * Gestiona operaciones de maestros
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Maestro_Model $Maestro_Model
 */
class Maestro extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Maestro_Model');
    }

    /**
     * Obtiene nombre del docente por ID
     */
    public function get_name()
    {
        $id = (int)$this->input->post('id');

        if (empty($id) || $id <= 0) {
            echo json_encode([
                'estado' => 'error',
                'nombre' => '',
                'mensaje' => 'ID no válido'
            ]);
            return;
        }

        $datos = $this->Maestro_Model->get_name($id);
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
}
?>
