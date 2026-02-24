<?php
class Areas_Model extends CI_Model{
    public function __construct(){
        $this->load->database();
    }
    public function get_areas(){
        $query = "SELECT * FROM area";
        $resultado = $this->db->query($query);
        return $resultado->result();
    }
    public function get_divisiones(){
        $query = "SELECT * FROM division";
        $resultado = $this->db->query($query);
        return $resultado->result();
    }
    public function get_programas(){
        $query = "SELECT * FROM programa";
        $resultado = $this->db->query($query);
        return $resultado->result();
    }
    public function get_datos_alumnos($area, $programa){
        $sql="SELECT * FROM multas.vistas_alumnos WHERE area = '$area' AND programa = '$programa';";
        
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function get_datos_profesores($area){
        $sql="SELECT * FROM multas.vistas_profesores WHERE area = '$area';";
        
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function get_datos_administrativos($area){
        $sql="SELECT * FROM multas.vistas_administrativos WHERE area = '$area';";
        
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
}
?>