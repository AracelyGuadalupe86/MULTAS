<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Inventario Controller
 * Gestiona el inventario de la biblioteca
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Inventario_Model $Inventario_Model
 */
class Inventario extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Inventario_Model');
        $this->load->database();
    }

    /**
     * Carga la página de inventario
     */
    public function index()
    {
        // Verificar sesión
        if (!$this->session->has_userdata('usuario') || !$this->session->userdata('usuario')['activo']) {
            redirect(base_url());
            return;
        }

        $usuario = $this->session->userdata('usuario');
        $usuarioName = isset($usuario['nombre']) ? $usuario['nombre'] : '';

        $data_header = [
            'titulo' => 'Sistema de multas',
            'usuario' => $usuarioName
        ];

        // Obtener datos paginados - solo primeros 50 para vista inicial
        $limit = 50;
        $offset = 0;
        $inventarios = $this->Inventario_Model->get_inventario($limit, $offset);
        $total_inventarios = $this->Inventario_Model->get_inventario_total();

        $data_body = [
            'titulo_seccion' => 'Inventario Registrado',
            'inventarios' => $inventarios,
            'total_inventarios' => $total_inventarios
        ];

        $this->load->view('default/header_simple', $data_header);
        $this->load->view('body/body_inventario', $data_body);
        $this->load->view('default/footer_simple');
    }

    /**
     * Obtiene datos de inventario por número
     * @return void
     */
    public function get_inventario_by_no()
    {
        $no_inventario = trim($this->input->post('no_inventario', TRUE));

        if (empty($no_inventario)) {
            echo json_encode([]);
            return;
        }

        $datos = $this->Inventario_Model->get_inventario_by_no($no_inventario);
        
        header('Content-Type: application/json');
        echo json_encode($datos);
    }

    /**
     * Server-side processing para DataTables
     * Maneja búsquedas, filtros y paginación desde el cliente
     */
    public function get_inventario_datatable()
    {
        // Configurar headers para CORS y JSON
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
        
        // Manejar preflight OPTIONS request
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }
        
        // Permitir un modo de depuración temporal sólo desde localhost si se pasa
        // el parámetro `debug_inventario=1`. Esto ayuda a inspeccionar cookies/SES
        $debug_requested = $this->input->get_post('debug_inventario');
        $remote_addr = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $is_local = in_array($remote_addr, ['127.0.0.1', '::1', '::ffff:127.0.0.1']);

        if (!$this->session->has_userdata('usuario')) {
            // Si se solicitó debug desde localhost, devolver información de depuración
            if ($debug_requested && $is_local) {
                echo json_encode([
                    'draw' => intval($this->input->get_post('draw')) ?: 0,
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'No autorizado - sesión inválida',
                    'debug' => [
                        'remote_addr' => $remote_addr,
                        'cookies' => $_COOKIE,
                        'session_userdata' => $this->session->userdata()
                    ]
                ]);
                return;
            }

            // Responder con estructura válida para DataTables cuando no hay sesión
            echo json_encode([
                'draw' => intval($this->input->get_post('draw')) ?: 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'No autorizado - sesión inválida. Por favor inicie sesión.'
            ]);
            return;
        }

        $draw = intval($this->input->get_post('draw'));
        $start = intval($this->input->get_post('start'));
        $length = intval($this->input->get_post('length'));
        $search_value = $this->input->get_post('search')['value'] ?? '';
        $order_column = intval($this->input->get_post('order')[0]['column'] ?? 0);
        $order_dir = $this->input->get_post('order')[0]['dir'] ?? 'asc';

        // Validar límites
        $length = min($length, 500); // Máximo 500 registros por página
        $start = max(0, $start);

        // Filtros
        $filtros = [];
        if (!empty($search_value)) {
            // Buscar en todos los campos
            $filtros['titulo'] = $search_value;
            $filtros['autor'] = $search_value;
            $filtros['editorial'] = $search_value;
            $filtros['isbn'] = $search_value;
        }

        // Obtener datos usando el modelo
        $total_records = $this->Inventario_Model->get_inventario_total();
        
        // Si hay búsqueda, contar resultados filtrados
        if (!empty($search_value)) {
            $filtros = [
                'titulo' => $search_value,
                'autor' => $search_value,
                'editorial' => $search_value,
                'isbn' => $search_value
            ];
            $records_filtered = $this->Inventario_Model->contar_busqueda($filtros);
            $data = $this->Inventario_Model->buscar_inventario($filtros, $length, $start);
        } else {
            $records_filtered = $total_records;
            $data = $this->Inventario_Model->get_inventario($length, $start);
        }
        
        // Aplicar ordenamiento si es necesario
        $columns = ['No_inventario', 'Titulo', 'Autor', 'Editorial', 'Edicion_Anio', 'ISBN'];
        if ($order_column < count($columns)) {
            // Nota: El modelo ya aplica ordenamiento por No_inventario ASC
            // Para ordenamiento dinámico, necesitaríamos modificar el modelo
        }

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $records_filtered,
            'data' => $data
        ]);
    }

    /**
     * Obtiene datos de un artículo del inventario
     */
    public function get_data()
    {
        $no_inv = $this->input->post('no_inventario');

        if (empty($no_inv)) {
            echo json_encode(['estado' => 'error', 'inventario' => []]);
            return;
        }

        $data = $this->Inventario_Model->get_inventario_data($no_inv);

        echo json_encode([
            'estado' => 'success',
            'inventario' => $data
        ]);
    }

    /**
     * Inserta nuevo artículo en inventario
     */
    public function inventario()
    {
        $no_inv = trim($this->input->post('no_inventario', TRUE));
        $titulo = trim($this->input->post('titulo', TRUE));
        $autor = trim($this->input->post('autor', TRUE));
        $editorial = trim($this->input->post('editorial', TRUE));
        $edicion = trim($this->input->post('edicion', TRUE));
        $isbn = trim($this->input->post('isbn', TRUE));

        // Validar datos
        if (empty($no_inv) || empty($titulo)) {
            echo json_encode([
                'msg' => 'Número de inventario y título son requeridos',
                'tipo' => 'error'
            ]);
            return;
        }

        $response = $this->Inventario_Model->insertar_inventario(
            $no_inv,
            $titulo,
            $autor,
            $editorial,
            $edicion,
            $isbn
        );

        $respuesta = [
            'msg' => $response ? 'Inventario guardado correctamente' : 'Error al guardar inventario',
            'tipo' => $response ? 'success' : 'error'
        ];

        header('Content-Type: application/json');
        echo json_encode($respuesta);
    }

    /**
     * Actualiza un artículo del inventario
     */
    public function update()
    {
        $no_inv = trim($this->input->post('no_inventario', TRUE));
        $titulo = trim($this->input->post('titulo', TRUE));
        $autor = trim($this->input->post('autor', TRUE));
        $editorial = trim($this->input->post('editorial', TRUE));
        $edicion = trim($this->input->post('edicion', TRUE));
        $isbn = trim($this->input->post('isbn', TRUE));

        if (empty($no_inv)) {
            echo json_encode([
                'msg' => 'Número de inventario requerido',
                'tipo' => 'error'
            ]);
            return;
        }

        $response = $this->Inventario_Model->actualizar_inventario(
            $no_inv,
            $titulo,
            $autor,
            $editorial,
            $edicion,
            $isbn
        );

        $respuesta = [
            'msg' => $response ? 'Inventario actualizado correctamente' : 'Error al actualizar inventario',
            'tipo' => $response ? 'success' : 'error'
        ];

        header('Content-Type: application/json');
        echo json_encode($respuesta);
    }

    /**
     * Elimina un artículo del inventario
     */
    public function delete()
    {
        $no_inv = $this->input->post('no_inventario');

        if (empty($no_inv)) {
            echo json_encode([
                'msg' => 'Número de inventario requerido',
                'tipo' => 'error'
            ]);
            return;
        }

        $response = $this->Inventario_Model->eliminar_inventario($no_inv);

        $respuesta = [
            'msg' => $response ? 'Inventario eliminado correctamente' : 'Error al eliminar inventario',
            'tipo' => $response ? 'success' : 'error'
        ];

        header('Content-Type: application/json');
        echo json_encode($respuesta);
}
}
?>