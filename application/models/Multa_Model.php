<?php

use phpDocumentor\Reflection\Types\Null_;

class Multa_Model extends CI_Model{
    public function __construct(){
        $this->load->database();
    }
    /*
    * funcion que obtiene el precio dependiendo el tipo de personal estudiante o maestro
    */
    public function get_precio($personal){
        $sql="  SELECT precio 
                FROM preciosmulta INNER JOIN personal  
                on id_personal=tipo_personal
                WHERE nombre='$personal' and activo=true";

        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    /**
     * funcion que regresa listado de todos los precio para la multa
     */
    public function get_litas_precios(){
        $sql="SELECT id,years,activo,precio,nombre
                 FROM preciosmulta INNER JOIN personal 
                 on tipo_personal= id_personal";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }

    public function get_activos(){
        $sql="SELECT COUNT(p.id) as activos
            from preciosmulta p
            WHERE p.activo=true";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }

    /**
     * funcion que actualiza el estado del precio 
     */
    public function update_stado_precio($id,$status){
        $data = array(
            'activo' => $status
        );
        $this->db->where('id', $id);
        $this->db->update('preciosmulta', $data);
        return ($this->db->affected_rows() != 1) ? false : true;  
    }

    /**
     * funcion que inserta un nuevo precio de la multa
    */
    public function Insert_multa($year,$precio,$persona){
        if($persona=='alumno'){
            $persona = '1';
        }else if($persona == 'profesor'){
            $persona = '2';
        }else if($persona == 'administrativo'){
            $persona = '3';
        }
        $data = array(
            'precio'=>$precio,
            'tipo_personal'=>$persona,
            'years'=>$year,
            'id'=>Null,
            'activo'=>'0'
        );
        
        $this->db->insert('preciosmulta',$data);
        return ($this->db->affected_rows() != 1) ? false : true;                              
    }
    //folio 	fecha_creada 	fecha_limite 	etiqueta 	tipo_personal 	multado 	total 	no_inventario 	tipo_material 	otro_material 	descripcion 
    public function multar($folio,$fecha_creada,$fecha_limite,$etiqueta,$tipo_personal,$multado,$total,$articulo1,$articulo2){        
        if($tipo_personal=='alumno'){
            $tipo_personal='1';
        }else if($tipo_personal == 'profesor'){
            $tipo_personal='2';
        }else if($tipo_personal == 'administrativo'){
            $tipo_personal='3';
        }
        $data = array(
            'folio'=>$folio,
            'fecha_creada'=>$fecha_creada,
            'fecha_limite'=>$fecha_limite,
            'etiqueta'=>$etiqueta,
            'tipo_personal'=>$tipo_personal,
            'multado'=>$multado,
            'total'=>$total,
        );
        
        $this->db->insert('multas',$data);        
        
        return $this->db->insert_id();                                          
    }

    public function comprobar_existencia($id){
        $sql="SELECT COUNT(*) AS Existente FROM docente WHERE id = $id;";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function comprobar_existencia_adimis($id){
        $sql="SELECT COUNT(*) AS Existente FROM administrativo WHERE id = $id;";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function comprobar_existencia_alumno($matricula){
        $sql="SELECT COUNT(*) AS Existente FROM estudiante WHERE matricula = '$matricula';";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function Isexisting($id){
        $existe = false;
        $bandera = $this->comprobar_existencia($id);
        if($bandera[0]->Existente > 0){
            $existe = true;
        }else{
            $existe = false;
        }
        return $existe;
    }
    public function IsexistingAdministrativo($id){
        $existe = false;
        $bandera = $this->comprobar_existencia_adimis($id);
        if($bandera[0]->Existente > 0){
            $existe = true;
        }else{
            $existe = false;
        }
        return $existe;
    }
    public function IsexistingEstudiante($matricula){
        $existe = false;
        $bandera = $this->comprobar_existencia_alumno($matricula);
        if($bandera[0]->Existente > 0){
            $existe = true;
        }else{
            $existe = false;
        }
        return $existe;
    }
    public function insertar_docente($id_docente, $nombre, $ape_paterno, $ape_materno, $division){
        $data = array(
            'id' => $id_docente,
            'nombre' => $nombre,
            'apellido_paterno' => $ape_paterno,
            'apellido_materno' => $ape_materno,
            'area' => $division
        );
        $this->db->insert('docente', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }
    public function insertar_administrativo($id_administrativo, $nombre, $ape_paterno, $ape_materno, $area){
        $data = array(
            'id' => $id_administrativo,
            'nombre' => $nombre,
            'apellido_paterno' => $ape_paterno,
            'apellido_materno' => $ape_materno,
            'area' => $area
        );
        $this->db->insert('administrativo', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }
    public function insertar_estudiante($matricula, $nombre, $ape_paterno, $ape_materno){
        $data = array(
            'matricula' => $matricula,
            'nombres' => $nombre,
            'apellido_paterno' => $ape_paterno,
            'apellido_materno' => $ape_materno
        );
        $this->db->insert('estudiante', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }
    public function insertar_perfil($matricula, $division, $programa){
        $data = array(
            'matricula' => $matricula,
            'division' => $division,
            'status' => 1,
            'programa' => $programa
        );
        $this->db->insert('perfil', $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function renueva_Multa($folio,$fecha,$monto){
        $data=array(
            'id'=>'null',
            'id_multa'=>$folio,
            'total'=>$monto,
            'fecha_creacion'=>$fecha
        );
        $this->db->insert('multas_atrasadas',$data);
        return ($this->db->affected_rows() != 1) ? false : true;                              
    }
    public function paga_Multa($folio, $id){
        $data=array(
            'id_usuario'=>$id,
            'pagada'=>'1'
        );
        $this->db->where('folio', $folio);
        $this->db->update('multas',$data);
        return ($this->db->affected_rows() != 1) ? false : true;  
    }

    public function addMateriales($folio,$No_inventario,$id_material){        
        // $material=array(
        //     'id'=>'null',
        //     'multa'=>$folio,
        //     'no_inventario'=>$No_inventario,
        //     'material'=>$material,
        //     'otro'=>$otro,
        //     'descripcion'=>$descripcion
        // );
        $material = array(
            'id' => 'null',
            'multa' => $folio,
            'no_inventario' => $No_inventario,
            'id_tmaterial' => $id_material            
        );

        $this->db->insert('materiales',$material);
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    public function agregaMateriales($folio,$No_inventario,$id_material){
        if($persona=='alumno'){
            $persona='1';
        }else{
            $persona='2';
        }
        $data = array(
            'id' => 'null',
            'multa' => $folio,
            'no_inventario' => $No_inventario,
            'id_tmaterial' => $id_material            
        );
        $this->db->insert('materiales',$data);
        return ($this->db->affected_rows() != 1) ? false : true;                              
    }    
    public function asigna_Material($folio,$No_inventario,$id_material){        
        $data = array(
            'id' => 'null',
            'multa' => $folio,
            'no_inventario' => $No_inventario,
            'id_tmaterial' => $id_material 
        );
        $this->db->insert('materiales',$data);
        return ($this->db->affected_rows() != 1) ? false : true;   
    }
    public function insertar_inventario($No_inventario, $tit, $aut, $edit, $edicion, $isbn){        
        $data = array(
            'No_inventario' => $No_inventario,
            'Titulo' => $tit,
            'Autor' => $aut,
            'Editorial' => $edit, 
            'Edicion_Anio' => $edicion, 
            'ISBN' => $isbn, 
        );
        $this->db->insert('inventario_biblioteca',$data);
        return ($this->db->affected_rows() != 1) ? false : true;   
    }
    public function get_multa($folio){
        $sql="SELECT m.folio,m.fecha_creada,m.fecha_limite, m.total as precio, e.nombre as etiqueta, p.nombre as personal,m.multado as id_multado,l.nombre as nombre_multado
            from multas m INNER JOIN etiqueta e 
            on m.etiqueta=e.id_etiqueta INNER JOIN personal p 
            on m.tipo_personal=p.id_personal INNER JOIN lista l
            on m.multado=l.id           
            WHERE m.folio=$folio
        ";
        $resultados = $this->db->query($sql);
        return $resultados->result();
    }
    public function get_material_multa($folio){
        
        $sql="SELECT ib.no_inventario, ib.titulo, tm.nombre as tipo_material, 
        ib.Autor, ib.Editorial, ib.edicion_anio, ib.ISBN  
        FROM materiales AS mat
        LEFT JOIN inventario_biblioteca AS ib ON mat.no_inventario = ib.no_inventario
        LEFT JOIN tipo_material as tm on mat.id_tmaterial = tm.id
        WHERE mat.multa=$folio";
        $resultados = $this->db->query($sql);
        return $resultados->result();
        
    }

    
    
}
