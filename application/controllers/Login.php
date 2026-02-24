<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Login Controller
 * Gestiona autenticación y registro de usuarios en el sistema
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 * @property Login_Model $Login_Model
 */
class Login extends CI_Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_Model');
    }

    /**
     * Carga la vista de login mejorada
     */
    public function index()
    {
        $this->load->view('login/ingresa_mejorado');
    }

    /**
     * Verifica las credenciales del usuario
     */
    public function verifica()
    {
        $usuario = trim($this->input->post('username', TRUE));
        $pass = trim($this->input->post('password', TRUE));

        // Validar que los datos no estén vacíos
        if (strlen($usuario) <= 0 || strlen($pass) <= 0) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => 'Datos no válidos']);
                return;
            }
            $data = ['msg' => 'Datos no válidos'];
            $this->load->view('login/ingresa', $data);
            return;
        }

        $key = "{UTPu3bla}";
        $contrasena = $this->Login_Model->get_password($usuario);

        if (empty($contrasena) || !isset($contrasena[0]->pasw)) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => 'Usuario inválido']);
                return;
            }
            $data = ['msg' => 'Usuario inválido'];
            $this->load->view('login/ingresa', $data);
            return;
        }

        $desEncriptada = $this->decrypt($contrasena[0]->pasw, $key);

        if ($desEncriptada !== $pass) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => 'Contraseña inválida']);
                return;
            }
            $data = ['msg' => 'Contraseña inválida'];
            $this->load->view('login/ingresa', $data);
            return;
        }

        // Usuario válido - establecer sesión
        if ($contrasena[0]->fulldate) {
            $user_data = [
                'usuario' => [
                    'activo' => true,
                    'nombre' => $contrasena[0]->nombres . ' ' . $contrasena[0]->apellidos,
                    'id' => $contrasena[0]->id
                ]
            ];
            $this->session->set_userdata($user_data);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'redirect' => base_url('multas')]);
                return;
            }
            redirect(base_url('multas'));
        } else {
            $user_data = [
                'usuario' => [
                    'activo' => true,
                    'id' => $contrasena[0]->id
                ]
            ];
            $this->session->set_userdata($user_data);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'redirect' => base_url('update')]);
                return;
            }
            redirect(base_url('update'));
        }
    }

    /**
     * Muestra formulario de actualización de usuario
     */
    public function UpdateUseer()
    {
        $data_header = [
            'titulo' => 'Sistema de multas',
            'usuario' => 'Usuario'
        ];
        $this->load->view('default/header_simple', $data_header);

        $data_body = [
            'titulo_seccion' => 'Actualiza información',
        ];
        $this->load->view('body/body_usser', $data_body);
        $this->load->view('default/footer_simple');
    }

    /**
     * Actualiza los datos del usuario en sesión
     */
    public function Update()
    {
        // Verificar si usuario existe y está activo
        if (!$this->session->has_userdata('usuario') || !$this->session->userdata('usuario')['activo']) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => 'Sesión no válida']);
                return;
            }
            redirect(base_url());
            return;
        }

        $nombre = trim($this->input->post('nombres', TRUE));
        $apellidos = trim($this->input->post('apellidos', TRUE));
        $alias = trim($this->input->post('username', TRUE));
        $pasw = trim($this->input->post('password', TRUE));
        $id = $this->session->userdata('usuario')['id'];

        // Validaciones
        if (strlen($nombre) <= 2) {
            $message = 'Tu nombre está mal escrito';
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $message]);
                return;
            }
            $this->_show_alert($message, base_url('update'));
            return;
        }

        if (strlen($apellidos) <= 2) {
            $message = 'Tu apellido está mal escrito';
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $message]);
                return;
            }
            $this->_show_alert($message, base_url('update'));
            return;
        }

        if (strlen($alias) <= 2) {
            $message = 'Tu usuario está mal escrito';
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $message]);
                return;
            }
            $this->_show_alert($message, base_url('update'));
            return;
        }

        if (!empty($pasw) && strlen($pasw) < 8) {
            $message = 'Tu contraseña tiene que tener mínimo 8 caracteres';
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $message]);
                return;
            }
            $this->_show_alert($message, base_url('update'));
            return;
        }

        // Encriptar contraseña solo si se proporcionó
        $pasw_encriptada = null;
        if (!empty($pasw)) {
            $key = "{UTPu3bla}";
            $pasw_encriptada = $this->encrypt($pasw, $key);
        }

        // Actualizar en BD
        $this->Login_Model->actualiza($id, $nombre, $apellidos, $alias, $pasw_encriptada);

        // Actualizar sesión
        $datos = $this->Login_Model->get_password($id);

        if (!empty($datos)) {
            $user_data = [
                'usuario' => [
                    'activo' => true,
                    'nombre' => $datos[0]->nombres . ' ' . $datos[0]->apellidos,
                    'id' => $datos[0]->id
                ]
            ];
            $this->session->set_userdata($user_data);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'ACTUALIZACIÓN CORRECTA']);
                return;
            }
            $this->_show_alert('ACTUALIZACIÓN CORRECTA', base_url('multas'));
        } else {
            $message = 'Error al actualizar usuario';
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $message]);
                return;
            }
            $this->_show_alert($message, base_url('update'));
        }
    }

    /**
     * Muestra formulario de registro de nuevo usuario mejorado
     */
    public function registrar()
    {
        $this->load->view('body/body_nuevoUsser_mejorado');
    }

    /**
     * Inserta un nuevo usuario en la BD
     */
    public function insert()
    {
        $nombre = trim($this->input->post('nombres', TRUE));
        $apellidos = trim($this->input->post('apellidos', TRUE));
        $alias = trim($this->input->post('username', TRUE));
        $pasw = trim($this->input->post('password', TRUE));

        // Validaciones
        if (strlen($nombre) <= 3) {
            $this->_show_alert('Tu nombre está mal escrito', base_url('registrar'));
            return;
        }

        if (strlen($apellidos) <= 3) {
            $this->_show_alert('Tu apellido está mal escrito', base_url('registrar'));
            return;
        }

        if (strlen($alias) <= 3) {
            $this->_show_alert('Tu usuario está mal escrito', base_url('registrar'));
            return;
        }

        if (strlen($pasw) <= 8) {
            $this->_show_alert('Tu contraseña tiene que tener al menos 8 caracteres', base_url('registrar'));
            return;
        }

        // Encriptar contraseña
        $key = "{UTPu3bla}";
        $pasw_encriptada = $this->encrypt($pasw, $key);

        // Insertar usuario
        $this->Login_Model->registraUsuario($nombre, $apellidos, $alias, $pasw_encriptada);

        // Redirigir a login
        redirect(base_url());
    }

    /**
     * Encripta una cadena usando AES-256-CBC
     * @param string $data - Datos a encriptar
     * @param string $key - Clave de encriptación
     * @return string - Datos encriptados en base64
     */
    public function encrypt($data, $key)
    {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, "aes-256-cbc", $key, 0, $iv);
        return base64_encode($encrypted . "::" . $iv);
    }

    /**
     * Desencripta una cadena usando AES-256-CBC
     * @param string $data - Datos encriptados en base64
     * @param string $key - Clave de encriptación
     * @return string - Datos desencriptados
     */
    public function decrypt($data, $key)
    {
        list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);
    }

    /**
     * Muestra una alerta JavaScript y redirige
     * @param string $mensaje - Mensaje a mostrar
     * @param string $url - URL a redirigir
     */
    private function _show_alert($mensaje, $url)
    {
        echo '<script type="text/javascript">
            alert("' . addslashes($mensaje) . '");
            window.location.href="' . $url . '";
        </script>';
    }






}
