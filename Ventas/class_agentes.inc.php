<?php
	declare(strict_types=1);#modo estricto
	//echo $ultimo_id;exit;													



	class Agente
	{

		#Atributos
		private $lista_agencias=array();
		private $lista_agentes=array();

		#Paginado
		private $param;
		private $bus;
		private $pagina;
		private $total_registros;
		private $obtener;
		private $lista_oficinas;
		private $oficina;
		private $imagen;

		public function __construct(){
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_agencias=array();
			$this->lista_oficinas=array();
			$this->oficina="";
			$this->imagen="";
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;
			$this->lista_agencias=array();
		}


		public function oficinas_permitidas()
		{
			$of_per="";
			$sql="SELECT oficinas from roles where id_rol='{$_SESSION['rol']}' LIMIT 1 ";
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$of_per=$row['oficinas'];
			}
			return $of_per;
		}

		public function get_id_oficina(string $siglas)
		{
			$sql="SELECT id_oficina from oficinas where siglas='{$siglas}' LIMIT 1 ";
			$resultado=mysqli_query(Conectar::con(),$sql);
		  $row=mysqli_fetch_assoc($resultado);
			return $row['id_oficina']??0;;
		}

		#METODO LISTAR AGENCIOAS SOLO DE LA OFICINA CORRES´PONDIENTE AL USUARIO
		public function listar_agencias():array
		{

			$oficinas=$this->oficinas_permitidas();
			$oficinas=explode(",",$oficinas); 	//print_r($oficinas);
			$num_oficinas=count($oficinas);
			if($num_oficinas>0)
			{
				$ids_oficinas="";
				for($i=0;$i<$num_oficinas;$i++)
				{
					$ids_oficinas.=$this->get_id_oficina($oficinas[$i]).",";
				}
			}
			$ids_oficinas=trim($ids_oficinas,",");
			//echo "ids= ".$ids_oficinas;

			$sql="SELECT nombre,id_agencia from agencias where estatus='1' and id_oficina IN ({$ids_oficinas}) ORDER BY nombre ASC ";
			//echo $sql;
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$this->lista_agencias[]=$row;
			}
			return $this->lista_agencias;
		}


		#METODO OBTENER NOMBRE AGENCIA
		public function obtener_nombre(int $id_agencia):string
		{
			$sql="SELECT nombre from agencias where id_agencia='{$id_agencia}'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
			}
			return $row['nombre']??"";
		}





		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
			#Validacion Nivel Servidor datos no Nulos
			if($_POST['c_nombre']!="")
			{
				#limpiar variables
				$nombre=Conectar::limpiar_nombre_propio($_POST['c_nombre']);
				$agencia=$_POST['c_agencia'];

				#identificar la Agencia
				$sql="SELECT id_agencia from agencias where nombre='".$agencia."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$agencia=$row['id_agencia'];
				$pass_credencial=$_POST['c_password']??"";
				$estatus=$_POST['c_estatus'];
				$correo=Conectar::limpiar_cadena($_POST['c_correo']);
				$pasword=trim(strip_tags($_POST['c_password']));
				//$pasword=crc32($pasword);
				$pasword=sha1((string)$pasword);//convertir a string
				$pasword=md5($pasword);#encriptar pasword



					#Validar que no sea un Repetido
					$total=0;
					$sql="SELECT count(*) as cuantos from agentes where nombre='{$nombre}' and id_agencia='{$agencia}' ";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_array($resultado);
					}
					$total=$row['cuantos']??0;#tomar el valor de resultados

					if($total<=0)
					{
						$sql="INSERT into agentes
						(id_agencia,nombre,estatus,password,correo)
						values
						('{$agencia}','{$nombre}','{$estatus}','{$pasword}','{$correo}')";
						//echo $sql;exit;
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{

							$data=[
								"nombre"=>$nombre,
								"usuario"=>$correo,								
								"password"=>$pass_credencial,								
							];


							return $data??array();
							#Incersion correcta
							//echo "<script>window.location='../Ventas/Agentes?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Ventas/Agentes?error=1&pagina={$this->pagina}&bus={$this->bus}&param={$this->param}'; </script>";
						}
					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Ventas/Agentes?error=3&pagina={$this->pagina}&bus={$this->bus}&param={$this->param}'; </script>";
					}
			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				#Insercion Erronea
				echo "<script>	window.location='../Ventas/Agentes?error=1&pagina={$this->pagina}&bus={$this->bus}&param={$this->param}'; </script>";
			}

		}#TERMINA METHODO GUARDAR




		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id)
		{
			$sql="DELETE from agentes where id_agente='{$id}'";
			if(mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&correcto=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * from agentes where id_agente='{$id}'";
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

		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO MODIFICAR
		public function modificar(int $id)
		{
			//validacion del servidor
			if($_POST['c_nombre']!="")
			{
				#limpiar variables
				$nombre=Conectar::limpiar_nombre_propio($_POST['c_nombre']);
				$agencia=$_POST['c_agencia'];

				#identificar la Agencia
				$sql="SELECT id_agencia from agencias where nombre='".$agencia."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$agencia=$row['id_agencia'];


				$estatus=$_POST['c_estatus'];
				$correo=Conectar::limpiar_cadena($_POST['c_correo']);

				$pasword=trim(strip_tags($_POST['c_password']));
				$pasword=mysqli_real_escape_string(Conectar::con(),$pasword);
				$pasword=sha1((string)$pasword);//convertir a string
				$pasword=md5($pasword);#encriptar pasword

				//$pasword=md5(sha1((string)strip_tags(trim($_POST['c_password']))));#encriptar pasword

				if($_POST['c_password']!="")
				{
					$sql="update agentes set id_agencia='{$agencia}',nombre='{$nombre}',estatus='{$estatus}',password='{$pasword}',correo='{$correo}' where id_agente='{$id}'";
				}
				else{
					$sql="update agentes set id_agencia='{$agencia}',nombre='{$nombre}',estatus='{$estatus}',correo='{$correo}' where id_agente='{$id}'";
				}

				//echo $sql;exit;

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#Modificacion correcta
					echo "<script>window.location='../Ventas/Agentes?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					echo "<script>window.location='../Ventas/Agentes?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
			}
			else#No cumple los Campos
			{
				echo "<script>window.location='../Ventas/Agentes?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#PARAM ELIMINAR SELECCIONADOS
		public function eliminar_selecciones()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Agentes=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if(isset($Array_Agentes))
			{
				/*inplode*/
				$agentes=implode(",",$Array_Agentes);

					$sql="DELETE from agentes where id_agente IN ({$agentes})";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						#eliminacion Exitosa
						echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&correcto=5&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
					}
					else{
						#error al Modificar
						echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
					}
			}
			else
			{
				#error al Modificar
				echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Agentes=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_Agentes)
			{
				/*inplode*/
				$agentes=implode(",",$Array_Agentes);

				$sql="update agentes set estatus='1' where id_agente IN ({$agentes})";
				if(mysqli_query(Conectar::con(),$sql))
				{
					#modificacion Exitosa
					echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Agentes?error=1?pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Agentes=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_Agentes)
			{
				/*inplode*/
				$agentes=implode(",",$Array_Agentes);

				$sql="update agentes set estatus='0' where id_agente IN ({$agentes})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Agentes?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}





		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agentes
			INNER JOIN
			 agencias
			 ON agencias.id_agencia=agentes.id_agencia";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}


		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function listar_todos(int $pagina, int $num_reg_x_pag):array
		{
			$sql="SELECT
				agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
			FROM
				agentes
			INNER JOIN
				agencias
				ON agencias.id_agencia=agentes.id_agencia order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag} ";

			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agentes[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_agentes;
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_nombre(string $nombre):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where agentes.nombre like '{$nombre}%'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		#@PARAM METHODO LISTAR POR NOMBRE
		public function listar_por_nombre(int $pagina, int $num_reg_x_pag, string $nombre):array
		{
			$sql="SELECT
			agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where
			agentes.nombre like '{$nombre}%' order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_agencias;
		}



		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_correo(string $correo):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where agentes.correo like '{$correo}%'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}


		#@PARAM METHODO LISTAR POR CORREO
		public function listar_por_correo(int $pagina, int $num_reg_x_pag, string $correo):array
		{
			$sql="SELECT
			agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where
			agentes.correo like '{$correo}%' order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_agencias;
		}



		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_agencia(string $id_agencia):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where agentes.id_agencia = '{$id_agencia}'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		
		#@PARAM METHODO LISTAR POR NOMBRE
		public function listar_por_agencia(int $pagina, int $num_reg_x_pag, string $id_agencia):array
		{
			$sql="SELECT
			agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where
			agentes.id_agencia = '{$id_agencia}' order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_agencias;
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_estatus(int $estatus):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
			agentes
			where agentes.estatus = '{$estatus}' ";

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}


		#@PARAM METHODO LISTAR POR ESTATUS
		public function listar_por_estatus(int $pagina, int  $num_reg_x_pag, int $estatus):array
		{
			$sql="SELECT
				agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
			FROM
				agentes
			INNER JOIN
				agencias
			ON agencias.id_agencia=agentes.id_agencia
			where agentes.estatus = '{$estatus}' order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_agencias;
		}



#----------------------------------------------------------------------------------------------
		#@PARAM METHODO MODIFICAR
		public function modificar_password(int $id,string $pass)
		{
			$pasword=trim(strip_tags($pass));
			$pasword=mysqli_real_escape_string(Conectar::con(),$pasword);
			$pasword=sha1((string)$pasword);//convertir a string
			$pasword=md5($pasword);#encriptar pasword
						
			$sql="UPDATE agentes SET password='{$pasword}' where id_agente='{$id}'";
			if(mysqli_query(Conectar::con(),$sql))
			{					
				//echo "<script>window.location='../Ventas/Agentes?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				return true;
			}
			else
			{
				echo "<script>window.location='../Ventas/Agentes?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
			}		
		}





		public function __desturct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_agencias);
			unset($this->lista_oficinas);
			unset($this->oficina);
			unset($this->imagen);
		}

	}//FIN DE LA CLASE
?>
