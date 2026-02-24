<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Areas Controller
 * Gestiona datos de áreas, divisiones y administrativos
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Areas_Model $Areas_Model
 */
class Areas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Areas_Model');
    }

    /**
     * Carga la página de gestión de áreas
     */
    public function index()
    {
        // Verificar sesión
        if (!$this->session->has_userdata('usuario') || !$this->session->userdata('usuario')['activo']) {
            redirect(base_url());
            return;
        }

        $usuario = $this->session->userdata('usuario');
        $userName = isset($usuario['nombre']) ? $usuario['nombre'] : '';

        // Obtener datos
        $areas = $this->Areas_Model->get_areas();
        $divisiones = $this->Areas_Model->get_divisiones();
        $programas = $this->Areas_Model->get_programas();

        $data_header = [
            'titulo' => 'Sistema de multas',
            'usuario' => $userName
        ];

        // Procesar filtro POST
        $tipo_personal = $this->input->post('tipo_personal');
        $tabla_datos = NULL;
        $tipo_usuario = '';

        if (!empty($tipo_personal) && $tipo_personal !== '-- Seleccionar --') {
            switch ($tipo_personal) {
                case 'alumno':
                    $id_division = $this->input->post('id_division');
                    $id_programa = $this->input->post('id_programa');
                    $tabla_datos = $this->Areas_Model->get_datos_alumnos($id_division, $id_programa);
                    $tipo_usuario = 'alumno';
                    break;

                case 'profesor':
                    $id_division = $this->input->post('id_division_maestro');
                    $tabla_datos = $this->Areas_Model->get_datos_profesores($id_division);
                    $tipo_usuario = 'profesor';
                    break;

                case 'administrativo':
                    $id_division = $this->input->post('id_division_maestro');
                    $tabla_datos = $this->Areas_Model->get_datos_administrativos($id_division);
                    $tipo_usuario = 'administrativo';
                    break;
            }
        }

        $data_body = [
            'titulo_seccion' => 'Áreas y administrativos',
            'areas' => $areas,
            'divisiones' => $divisiones,
            'programas' => $programas,
            'tabla' => $tabla_datos,
            't_usuario' => $tipo_usuario
        ];

        $this->load->view('default/header_simple', $data_header);
        $this->load->view('body/body_areas', $data_body);
        $this->load->view('default/footer_data_table');
    }
}
?>