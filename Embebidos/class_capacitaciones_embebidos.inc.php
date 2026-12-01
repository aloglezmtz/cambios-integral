<?php
	declare(strict_types=1);#modo estricto
	#clase origenes_charter
	class Capacitaciones_embebidos
	{

		#Atributos
		private $lista_origenes_charter;
		private $total_registros;
		private $obtener;
		private $lista_usuarios;
		private $lista_hoteles;
		private $lista;
		private $pais;
		#Paginado
		private $param;
		private $bus;
		private $pagina;

		public function __construct(){
			$this->lista_origenes_charter=array();
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_usuarios=array();
			$this->lista_hoteles=array();
			$this->lista=array();
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;
		}



	    /*--------------------------USUARIOS---------------------------------------*/
		#!METODOS LISTAR USUARIOS
		public function listar_apodos():array
		{
			$this->lista_usuarios=array();
			$sql="SELECT id_empleado,apodo,nombre  
			FROM empleados WHERE estatus=1 AND id_oficina='{$_SESSION['ses_oficina']}' AND (id_area ='4' OR id_area='3' OR id_area='19')
			";
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$this->lista_usuarios[]=$row;
			}
			return $this->lista_usuarios;
		}



	    /*--------------------------USUARIOS---------------------------------------*/
		#!METODOS LISTAR USUARIOS
		public function listar_hoteles():array
		{
			$this->lista_hoteles=array();
			$sql="SELECT DISTINCT h.id_hotel, h.nombre
			FROM reservaciones r
			JOIN reservaciones_hoteles rh ON r.id_reservacion = rh.id_reservacion
			JOIN hoteles_informacion h ON rh.id_hotel = h.id_hotel
			WHERE rh.fecha_entrada <= CURDATE()";
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$this->lista_hoteles[]=$row;
			}
			return $this->lista_hoteles;
		}


		public function get_id_usuario(int $id_empleado):int
		{
			$sql="SELECT id_usuario from usuarios where id_empleado='{$id_empleado}' ";
			$resultado=mysqli_query(Conectar::con(),$sql);
			$row=mysqli_fetch_assoc($resultado);			
			return (int)$row['id_usuario'];

		}

		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
				#limpiar variables
				$id_empleado=Conectar::limpiar_cadena($_POST['c_agente']);				
				$id_usuario = $this->get_id_usuario((int)$id_empleado);				
				$id_hotel=Conectar::limpiar_comandos($_POST['c_hotel']);				
				$inicio=Conectar::limpiar_comandos($_POST['c_inicio']);				
				$fin=Conectar::limpiar_comandos($_POST['c_fin']);				
				
				//echo $id_usuario." hotel = ".$id_hotel." inicio = ".$inicio."  fin = ".$fin;exit;

					#Validar que no sea un Repetido
					$total=0;
					$sql="SELECT count(*) as cuantos FROM asignacion_de_entradas where id_usuario='$id_usuario' AND id_hotel ='{$id_hotel}' AND fecha_inicio='{$inicio}' AND fecha_fin='{$fin}'   ";
					$resultado=mysqli_query(Conectar::con(),$sql);
					$row=mysqli_fetch_array($resultado);
					$total=(int)$row['cuantos'];										
					if($total<=0)
					{
						$sql="INSERT INTO asignacion_de_entradas
						(id_usuario,id_hotel,fecha_inicio,fecha_fin,id_usuario_capturo)
						VALUES
						('{$id_usuario}','{$id_hotel}','{$inicio}','{$fin}','{$_SESSION['identidad']}')";
						//echo $sql;exit;
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{
							#Incersion correcta
							echo "<script>window.location='../Reservas_Nacional/AsignarEntradas?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Reservas_Nacional/AsignarEntradas?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}
					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Reservas_Nacional/AsignarEntradas?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}
		}#TERMINA METHODO GUARDAR




		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id)
		{
			$sql="DELETE FROM asignacion_de_entradas WHERE id_asignacion='{$id}'";
			if(mysqli_query(Conectar::con(),$sql))
			{
				echo "<script>window.location='../Reservas_Nacional/AsignarEntradas?pagina={$this->pagina}&correcto=2&bus={$this->bus}&param={$this->param}#mytable' </script>";
			}
			else
			{
				echo "<script>window.location='../Reservas_Nacional/AsignarEntradas?pagina={$this->pagina}&error=2&bus={$this->bus}&param={$this->param}#mytable' </script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * FROM asignacion_de_entradas WHERE id_asignacion='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->obtener[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->obtener;
		}

			



		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_por_hotel($id_hotel):int
		{
			$sql="SELECT
			COUNT(*) AS cuantos
			FROM asignacion_de_entradas	
			INNER JOIN usuarios ON usuarios.id_usuario = asignacion_de_entradas.id_usuario
			INNER JOIN hoteles_informacion ON hoteles_informacion.id_hotel = asignacion_de_entradas.id_hotel
			WHERE asignacion_de_entradas.id_hotel='{$id_hotel}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return (int)$this->total_registros??0;
		}

		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function listar_por_hotel(int $pagina, int $num_reg_x_pag,$id_hotel):array
		{
			$sql="SELECT
			asignacion_de_entradas.id_asignacion,
			usuarios.nombre as usuario,
			hoteles_informacion.nombre as hotel,
			asignacion_de_entradas.fecha_inicio,
			asignacion_de_entradas.fecha_fin
			FROM asignacion_de_entradas	
			INNER JOIN usuarios ON usuarios.id_usuario = asignacion_de_entradas.id_usuario
			INNER JOIN hoteles_informacion ON hoteles_informacion.id_hotel = asignacion_de_entradas.id_hotel
			WHERE asignacion_de_entradas.id_hotel='{$id_hotel}'
			ORDER BY asignacion_de_entradas.fecha_inicio DESC 
			limit {$pagina},{$num_reg_x_pag} ";
			
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_origenes_charter[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_origenes_charter;
		}

		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT
			COUNT(*) AS cuantos
			FROM capacitaciones";
			//echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return (int)$this->total_registros??0;
		}


		public function getYouTubeVideoID($url) {
			$pattern = '%(?:youtube\.com/(?:[^/]+/.+/|(?:v|embed|watch(?:\.php)?)\??v=)|youtu\.be/)([^\s&?/]{11})%i';
			if (preg_match($pattern, $url, $matches)) {
				return $matches[1];
			}
			return null;
		}

		#@return Array
		
	
        public function listar_todos()
		{        
          $crud=new Crud;
		//echo "entro";exit;
		$resultados= $crud -> select('*')
			->from('capacitaciones')
			->order('id_capacitacion desc')
			->execute();
			return $crud -> listar($resultados);
					
		}

		

		#***********************************************************************************************
		#OTROS METHODOS EXTERNOS


		public function obtener_pais(int $id):string
		{
			$sql="SELECT nombre FROM paises WHERE id_pais='{$id}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->pais=$row['nombre'];
				}
				mysqli_free_result($resultado);
			}
			return $this->pais??"";
		}


		public function listar_entradas_Asignadas_al_usuario(int $pagina, int $num_reg_x_pag)
		{
			$id_usuario=$_SESSION['identidad'];
			$id_oficina=$_SESSION['ses_oficina'];			
			$sql="SELECT 
				rh.id_reservacion, 
				rh.fecha_entrada, 
				rh.fecha_salida, 
				r.nombre_cliente, 
				rh.id_hotel, 
				rh.fecha_entrada,
				hi.nombre AS nombre_hotel
			FROM 
				reservaciones_hoteles rh
			JOIN 
				asignacion_de_entradas ae 
			ON 
				rh.id_hotel = ae.id_hotel
			JOIN 
				reservaciones r 
			ON 			
				rh.id_reservacion = r.id_reservacion
			JOIN 
				hoteles_informacion hi
			ON 
				rh.id_hotel = hi.id_hotel
			WHERE 
				ae.id_usuario = {$id_usuario}
				AND ae.fecha_inicio <= CURDATE()
				AND ae.fecha_fin >= CURDATE()
				AND rh.fecha_entrada BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 3 DAY)
				AND r.id_oficina = {$id_oficina}  limit {$pagina},{$num_reg_x_pag}";
			
			//echo $sql;exit;

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$this->lista[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista??"";
		}



		public function __destruct()
		{
			unset($this->lista_origenes_charter);
			unset($this->total_registros);
			unset($this->obtener);
		}


	}#FIN DE LA CLASE


?>
