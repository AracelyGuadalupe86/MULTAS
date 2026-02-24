<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Multas extends CI_Controller
{
	public function __construct(){
		parent::__construct();
		$this->load->model("Estudiante_Model");
		$this->load->model("Maestro_Model");
		$this->load->model("Material_Model");
		$this->load->model("Multa_Model");
		$this->load->model("Etiquetas_Model");
		$this->load->model("Inventario_Model");
		$this->load->model("Areas_Model");		
	}

	public function index(){
		if($this->session->userdata('usuario')['activo']){
			$usuarioName = '';
			if(isset($this->session->userdata('usuario')['id'])){
				$usuarioName=$this->session->userdata('usuario')['nombre'];;
			}
			$data_header = array('titulo' => 'Sistema de multas',
								'usuario' => $usuarioName
							);
			$data_body = array('titulo_seccion' => 'Bienvenido al sistema de multas'
							);
			//$this->load->view('blank', $data);
			$this->load->view('default/header_simple', $data_header);
			$this->load->view('body_simple', $data_body);
			$this->load->view('default/footer_data_table');	
		}else{
			$ruta=base_url();
			header("Location: $ruta");
		}
	}

	public function get_precio_multa(){
		$TipoPersona = $this->input->post('personal');
		$datos = $this->Multa_Model->get_precio($TipoPersona);
		$precio = 0;

		foreach ($datos as $key => $value) {
			$precio = $value->precio;
		}
		$res = array(array(
			"precio" => $precio
		));
		echo json_encode($res);
	}
	
	public function nueva(){
		if($this->session->userdata('usuario')['activo']){
			$usuarioName='';
			$idUser = 0;
			if(isset($this->session->userdata('usuario')['id'])){
				$usuarioName=$this->session->userdata('usuario')['nombre'];
				$idUser=$this->session->userdata('usuario')['id'];
			}
			$data_header = array('titulo' => 'Sistema de multas',
								'usuario' => $usuarioName
							);

			$fecha = date("d") . "/" . date("m") . "/" . date("Y");
			$data_body = array(
				'titulo_seccion' => 'Nueva multa',
				'lista' => $this->Estudiante_Model->get_select(),
				'lista_id'=>$this->Maestro_Model->get_id(),
				'materiales'=>$this->Material_Model->get_material(),
				'etiquetas'=>$this->Etiquetas_Model->get_etiquetas(),
				'inventario' => $this->Inventario_Model->get_no_inventario(),
				'fecha' => $fecha,
				'id'=>$idUser,
				'areas' => $this->Areas_Model->get_areas(),
				'divisiones' => $this->Areas_Model->get_divisiones(), 
				'programas' => $this->Areas_Model->get_programas() 
			);
			
			$this->load->view('default/header_simple', $data_header);
			$this->load->view('body/body_nuevo', $data_body);
			$this->load->view('default/footer_simple');
		}else{
			$ruta=base_url();
    		header("Location: $ruta");
		}
	}

	public function existente(){
		if($this->session->userdata('usuario')['activo']){
			$usuarioName='';
			if(isset($this->session->userdata('usuario')['id'])){
				$usuarioName=$this->session->userdata('usuario')['nombre'];
			}
			$fecha = date("d") . "/" . date("m") . "/" . date("Y");
			$data_body = array(
				'titulo_seccion' => 'Multa Registrada',
				'lista' => $this->Estudiante_Model->get_select(),
				'lista_id'=>$this->Maestro_Model->get_id(),
				'materiales'=>$this->Material_Model->get_material(),
				'etiquetas'=>$this->Etiquetas_Model->get_etiquetas(),
				'fecha' => $fecha
			);
			
			$data_header = array('titulo' => 'Sistema de multas',
								'usuario' => $usuarioName
							);
			$this->load->view('default/header_simple', $data_header);
			
			$this->load->view('body/body_multa_existente',$data_body);
			$this->load->view('default/footer_simple');
		}else{
			$ruta=base_url();
			header("Location: $ruta");
		}
	}

	public function Pagar(){
		
		if($this->session->userdata('usuario')['activo']){
			$usuarioName='';
			if(isset($this->session->userdata('usuario')['id'])){
				$usuarioName=$this->session->userdata('usuario')['nombre'];
			}
			$fecha = date("d") . "/" . date("m") . "/" . date("Y");
			$data_body = array(
				'titulo_seccion' => 'Multa Registrada',
				'lista' => $this->Estudiante_Model->get_select(),
				'lista_id'=>$this->Maestro_Model->get_id(),
				'materiales'=>$this->Material_Model->get_material(),
				'etiquetas'=>$this->Etiquetas_Model->get_etiquetas(),
				'fecha' => $fecha
			);
			
			$data_header = array('titulo' => 'Sistema de multas',
								'usuario' => $usuarioName
							);
			$this->load->view('default/header_simple', $data_header);
			
			$this->load->view('body/body_pagar',$data_body);
			$this->load->view('default/footer_simple');
		}else{
			$ruta=base_url();
			header("Location: $ruta");
		}
	}
	public function pagar_multa(){
		$idUser=0;
		if(isset($this->session->userdata('usuario')['id'])){
			$idUser=$this->session->userdata('usuario')['id'];
		}
		$folio=$this->input->post('folio');
		$satisfecho=$this->Multa_Model->paga_Multa($folio, $idUser);
		if($satisfecho){
			$res=array(
				'status'=>'success',
				'msg'=>'Multa pagada'
			);
			echo json_encode($res);
		}else{
			$res=array(
				'status'=>'error',
				'msg'=>'Error al pagar multa'
			);
			echo json_encode($res);
		}
	}

	public function find_Multa(){
		$folio=$this->input->post('folio');
		$datos=$this->Multa_Model->get_multa($folio);
		$res=array(
			'folio'=>$folio,
			'datos'=>$datos
		);
		echo json_encode($res);	
				
	}
	public function find_articulo(){
		$folio=$this->input->post('folio');
		$datos=$this->Multa_Model->get_material_multa($folio);
		$res=array(
			'articulos'=>$datos
		);
		echo json_encode($res);
		
	}
	
	public function multar(){
		$idUser=$this->input->post('id_usuario');
		$fecha_creada=$this->input->post('fecha_devolucion');
		$fecha_limite=$this->input->post('fecha_limite');
		$etiqueta=$this->input->post('etiqueta');
		$tipo_personal=$this->input->post('tipo_persona');
		$multado=$this->input->post('identidicador');
		$monto=$this->input->post('monto');
		$montoTexto=$this->input->post('montoText');
		$material1=$this->input->post('material1');
		$material2=$this->input->post('material2');
		$nombre=$this->input->post('nombre');
		$diasAtrasados=$this->input->post('diasAtrasados');
		$formato=explode('/',$fecha_creada);
		$fecha_creada=$formato[2].'-'.$formato[1].'-'.$formato[0];

		$programa = $this->input->post('programa');
		$select = $this->input->post('select');
		$s_nombre = $this->input->post('s_nombre');
		$s_apellidom = $this->input->post('s_apellidom');
		$s_apellidop = $this->input->post('s_apellidop');

		$folio=$this->Multa_Model->multar('null',$fecha_creada,$fecha_limite,$etiqueta,$tipo_personal,$multado,$monto,$material1,$material2);
		
		$separa1=explode('~',$material1);
		$separa2=explode('~',$material2);


		$this->Multa_Model->asigna_Material($folio,$separa1[0],$separa1[1]);
		
		if($separa2[0]!=''&&$separa2[1]!=''){
			$this->Multa_Model->asigna_Material($folio,$separa2[0],$separa2[1]);
		}		

		#Damos Formatos a las fechas
		$fecha_creadaView=$this->FormatoFecha($fecha_creada);
		$fecha_limiteView=$this->FormatoFecha($fecha_limite);
		#damos formato al tipo Tipo personal

		switch($tipo_personal){
			case 'alumno':
				$tipo_personal = "Alumno";
				$metodo = $this->Multa_Model->IsexistingEstudiante($multado);
				if(!$metodo){
					$this->Multa_Model->insertar_estudiante($multado, $s_nombre, $s_apellidop, $s_apellidom);
					$this->Multa_Model->insertar_perfil($multado, $select, $programa);
				}
			break;
			case 'profesor':
				$tipo_personal = "Docente";
				$metodo = $this->Multa_Model->Isexisting($multado);
				if(!$metodo){
					$this->Multa_Model->insertar_docente($multado, $s_nombre, $s_apellidop, $s_apellidom, $select);
				}
			case 'administrativo':
				$tipo_personal = "Administrativo";
				$metodo = $this->Multa_Model->IsexistingAdministrativo($multado);
				if(!$metodo){
					$this->Multa_Model->insertar_administrativo($multado, $s_nombre, $s_apellidop, $s_apellidom, $select);
				}
			break;
		}

		#FormatoMaterial
		$material1=$this->FormatoMaterial($material1);
		$material2=$this->FormatoMaterial($material2);
		
		$multa=array(
			'datos'=>array(
				'id'=>$idUser,	
				'folio'=>$folio,	
				'fecha_creada'=>$fecha_creadaView,
				'fecha_limite'=>$fecha_limiteView,
				'etiqueta'=>$etiqueta,
				'Tipo_personal'=>$tipo_personal,
				'multado'=>$multado,
				'monto'=>$monto,
				'montoText'=>$montoTexto,
				'dias_arasados'=>$diasAtrasados,
				'nombre'=>$nombre,
				'material1'=>$material1,
				'material2'=>$material2,
				'ruta'=>base_url('/multas/pdf'),
			)
		);
		$this->session->set_userdata($multa);
		echo json_encode($multa);		
	}

	public function pdf(){
		if($this->session->userdata('usuario')['activo']){

			$data_header = array('titulo' => 'Sistema de multas',
			'usuario' => 'Usuario'
			);					
			$data_multa=$this->session->userdata('datos');
			$this->load->view('default/head_pdf', $data_header);
			$this->load->view('body/body_pdf',$data_multa);
		}else{
			/////////////
		}
	}
	public function FormatoFecha($fecha){
		$NewFecha=explode('-',$fecha);
		return $NewFecha[2].'/'.$NewFecha[1].'/'.$NewFecha[0];
	}
	public function FormatoMaterial($cadena){
		$separa=explode('~',$cadena);
		$numero=0;
		$string='';
		foreach ($separa as $key => $value) {
			if($value!=''){
				$numero++;
				switch ($numero) {
					case 1:
						$string.="<b>No. de inventario:</b> $value ";
						break;
					case 2:
						$string.=" <b>Tipo de material:</b> ".$this->NombreTipo($value);
						break;
					case 3:
						$string.=" <b>T&iacute;tulo:</b> $value";
						break;
					case 4:
						$string.=" <b>Autor:</b> $value";
						break;
					case 5:
						$string.=" <b>Editorial:</b> $value";
						break;
					case 6:
						$string.=" <b>Edici&oacute;n:</b> $value";
						break;
					case 7:
						$string.=" <b>ISBN:</b> $value";
						break;
				}	
			}					
		}
		return $string;
	}
	public function NombreTipo($tipo_material){
		if ($tipo_material == 1) return "REVISTA";
    	if ($tipo_material == 2) return "LIBRO";
    	if ($tipo_material == 3) return "CD";
   	 	if ($tipo_material == 4) return "OTRO";
	}
	
	public function renueva(){
		#recogiendo datos
		$fecha_creada=$this->input->post('fecha_creada');
		$fecha_limite=$this->input->post('fecha_limite');		
		$etiqueta=$this->input->post('etiqueta');
		$tipo_personal=$this->input->post('Tipo_personal');
		$multado=$this->input->post('multado');
		$monto=$this->input->post('monto');
		$montoTexto=$this->input->post('montoText');
		$material1=$this->input->post('material1');
		$material2=$this->input->post('material2');
		$nombre=$this->input->post('nombre');
		$diasAtrasados=$this->input->post('dias_atrasados');
		$folio=$this->input->post('folio');
		$fecha=$this->input->post('fecha');
		$monto=$this->input->post('monto');
		#formato de fecha para insertar
		$separaFecha=explode('/',$fecha);
		$fecha=$separaFecha[2].'-'.$separaFecha[1].'-'.$separaFecha[0];
		
		$res=$this->Multa_Model->renueva_Multa($folio,$fecha,$monto);
		$separaFecha=explode('-',$fecha_limite);
		$fecha_limite=$separaFecha[2].'/'.$separaFecha[1].'/'.$separaFecha[0];
		if($res){			
			$multa=array(
				'status'=>'success',
				'msg'=>'Operacion satisfecha',
				'datos'=>array(	
					'folio'=>$folio,	
					'fecha_creada'=>$fecha_creada,
					'fecha_limite'=>$fecha_limite,
					'etiqueta'=>$etiqueta,
					'Tipo_personal'=>$tipo_personal,
					'multado'=>$multado,
					'monto'=>$monto,
					'montoText'=>$montoTexto,
					'dias_arasados'=>$diasAtrasados,
					'nombre'=>$nombre,
					'material1'=>$material1,
					'material2'=>$material2,
					'ruta'=>base_url('/multas/pdf')
				)
			);
			$this->session->set_userdata($multa);
			echo json_encode($multa);			
		}else{
			$res=array(
				'status'=>'error',	
				'msg'=>'Error en operacion',				
			);
			echo json_encode($res);
		}
	}

}

