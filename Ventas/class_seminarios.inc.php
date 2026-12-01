<?php
	declare(strict_types=1);#modo estricto
	#clase
	class Seminario
	{

		#Atributos
		private $lista_seminarios=array();

		#Paginado
		private $param;
		private $bus;
		private $pagina;

		public function __construct()
		{
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_seminarios=array();
			$this->lista_oficinas=array();
			$this->oficina="";
			$this->imagen="";
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;
			$this->lista_seminarios=array();
		}





		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
			#Validacion Nivel Servidor datos no Nulos
			if($_POST['c_nombre']!="")
			{
				$id_usuario_accion=$_SESSION['identidad'];

				#limpiar variables
				$nombre=Conectar::limpiar_cadena($_POST['c_nombre']);
				$fecha=$_POST['c_fecha'];
				$hora=$_POST['c_hora'];//plan anual
				$estatus=$_POST['c_estatus'];

				#validar que si a seleccionado alguno
				$Array_oficinas=$_POST['c_estados']??null;#validar si no tiene valor declararlo nulo
				if(isset($Array_oficinas))
				{
					#Procesar la Informacion
					$oficinas=implode(",",$Array_oficinas);
				}
				else{$oficinas="";/*echo "No seleccionaste ninguna Oficina";*/}


					#Validar que no sea un Repetido
					$total=0;
					$sql="SELECT count(*) as cuantos from seminarios where nombre='{$nombre}' ";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_array($resultado);
					}
					$total=$row['cuantos']??0;#tomar el valor de resultados

					if($total<=0)
					{
						$sql="INSERT into seminarios
						(nombre,fecha,hora,estatus,id_usuario_accion,oficinas)
						values
						('{$nombre}','{$fecha}','{$hora}','{$estatus}','{$id_usuario_accion}','{$oficinas}')";
						//echo $sql;exit;
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{
							#Incersion correcta
							echo "<script>window.location='../Ventas/Seminarios?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Ventas/Seminarios?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}
					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Ventas/Seminarios?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}
			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				exit;
				#Insercion Erronea
				echo "<script>	window.location='../Ventas/Seminarios?error=1&pagina={$pagina}&bus={$bus}&param={$param}'; </script>";
			}

		}#TERMINA METHODO GUARDAR





		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$array_seminarios=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($array_seminarios)
			{
				/*inplode*/
				$seminarios=implode(",",$array_seminarios);

				$sql="update seminarios set estatus='1' where id_seminario IN ({$seminarios})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#modificacion Exitosa
					echo "<script>window.location='../Ventas/Seminarios?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Seminarios?error=1?pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Seminarios?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$array_seminarios=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($array_seminarios)
			{
				/*inplode*/
				$seminarios=implode(",",$array_seminarios);

				$sql="update seminarios set estatus='0' where id_seminario IN ({$seminarios})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					echo "<script>window.location='../Ventas/Seminarios?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Seminarios?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Seminarios?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT	count(*) as cuantos	FROM seminarios 	";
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
				seminarios.id_seminario,
				seminarios.nombre,
				seminarios.fecha,
				seminarios.estatus,
				seminarios.hora,
				seminarios.estatus
			FROM
				seminarios
			order by seminarios.fecha asc limit {$pagina},{$num_reg_x_pag} ";


			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_seminarios[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_seminarios;
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_nombre(string $nombre):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				seminarios
			where nombre like '{$nombre}%'	 ";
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
			id_seminario,nombre,fecha,hora,estatus
			FROM
				seminarios
			where
			nombre like '{$nombre}%' order by fecha asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_seminarios[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_seminarios;
		}



		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_estatus(int $estatus):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
			seminarios
			where estatus = '{$estatus}' ";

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
				id_seminario,fecha,nombre,hora,estatus
			FROM
				seminarios
			where estatus = '{$estatus}' order by fecha asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_seminarios[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_seminarios;
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * FROM seminarios WHERE id_seminario='{$id}'";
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
				$id_usuario_accion=$_SESSION['identidad'];
				#limpiar variables
				#identificar la Agencia
				$sql="SELECT id_agencia from agencias where nombre='".$_POST['c_agencia']."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$agencia=trim(strip_tags($row['id_agencia']));
				$costo=Conectar::limpiar_cadena($_POST['c_costo']);
				$fecha_inicio_contratato=Conectar::limpiar_cadena($_POST['c_fecha_contratacion']);
				$fecha_fin_contratato=Helper::sumar_dias($fecha_inicio_contratato,365);//plan anual
				$dominio=Conectar::limpiar_cadena($_POST['c_dominio']);
				$estatus=$_POST['c_estatus'];

				//Modificar
				$sql="UPDATE seminarios SET
				fecha_inicio_contrato='{$fecha_inicio_contratato}',
				fecha_fin_contrato='{$fecha_fin_contratato}',
				costo='{$costo}',
				dominio='{$dominio}',
				estatus='{$estatus}',
				id_usuario_accion='{$id_usuario_accion}'
				WHERE id_seminario='{$id}'";

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#Modificacion correcta
					echo "<script>window.location='../Ventas/Seminarios?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					echo "<script>window.location='../Ventas/Seminarios?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
		}



		/**
		*@return Boolean
		*/
		public function eliminar(int $id)
		{
			$sql="DELETE FROM seminarios WHERE id_seminario='{$id}' ";
			//echo $sql;exit;
			if(mysqli_query(Conectar::con(),$sql))
			{
				#Incersion correcta
				echo "<script>window.location='../Ventas/Seminarios?correcto=2';</script>";//&pagina={$pagina}&bus={$buscar}&param={$parametro}
			}
			else
			{
				#Incersion correcta
				echo "<script>window.location='../Ventas/Seminarios?error=2';</script>";//&pagina={$pagina}&bus={$buscar}&param={$parametro}
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO PARA LISTAR OFICINAS
		public function listar_oficinas()
		{
			$sql="SELECT id_oficina,siglas FROM oficinas WHERE estatus='1' order by siglas ASC";
			#si obtiene resultado y es ok
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->oficinas[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->oficinas;
		}#fin methodo Listar Oficinas




		public function __desturct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_seminarios);
			unset($this->lista_oficinas);
			unset($this->oficina);
			unset($this->imagen);
		}

	}//FIN DE LA CLASE
?>
