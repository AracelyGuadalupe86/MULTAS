<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Materiales Controller
 * Gestiona materiales y artículos para multas
 * 
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_Session $session
 */
class Materiales extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Cargar modelo si es necesario
    }

    /**
     * Agrega materiales a una multa
     */
    public function addMateriales()
    {
        $no_inventario = $this->input->post('no_inventario');
        $tipoMaterial = $this->input->post('tipo_material');
        $otro_Material = $this->input->post('otro_material');
        $descripcion = $this->input->post('descripcion');

        // Validar datos
        if (empty($no_inventario)) {
            echo json_encode([
                'estado' => 'error',
                'mensaje' => 'Número de inventario requerido'
            ]);
            return;
        }

        // Aquí agregar lógica de negocio para guardar materiales
        echo json_encode([
            'estado' => 'success',
            'mensaje' => 'Material agregado correctamente'
        ]);
    }
}
?>