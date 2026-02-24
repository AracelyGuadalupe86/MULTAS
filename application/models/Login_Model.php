<?php

/**
 * Login_Model
 * Modelo para gestionar autenticación de usuarios
 */
class Login_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Registra un nuevo usuario
     */
    public function registraUsuario($nombre, $apellidos, $alias, $pasw)
    {
        $data = [
            'username' => $alias,
            'foto' => 'NA',
            'pasw' => $pasw,
            'nombres' => $nombre,
            'apellidos' => $apellidos,
            'fulldate' => TRUE
        ];
        $this->db->insert('usuarios', $data);
        return $this->db->affected_rows() > 0;
    }

    /**
     * Obtiene datos de usuario
     */
    public function get_password($usuario)
    {
        $this->db->select('*');
        $this->db->from('usuarios');
        $this->db->where('username', $usuario);
        $this->db->or_where('id', (int)$usuario);
        return $this->db->get()->result();
    }

    /**
     * Actualiza datos del usuario
     */
    public function actualiza($id, $nombre, $apellidos, $alias, $pasw)
    {
        $data = [
            'username' => $alias,
            'foto' => 'NA',
            'nombres' => $nombre,
            'apellidos' => $apellidos,
            'fulldate' => TRUE
        ];
        
        // Solo actualizar contraseña si se proporciona
        if (!empty($pasw)) {
            $data['pasw'] = $pasw;
        }
        
        $this->db->where('id', (int)$id);
        $this->db->update('usuarios', $data);
        return $this->db->affected_rows() > 0;
    }
}
