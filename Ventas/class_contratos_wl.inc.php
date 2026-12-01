<?php
	declare(strict_types=1);#modo estricto
	#clase
	class Contrato
	{

		#Atributos
		private $lista_wl_contratos=array();

		#Paginado
		private $param;
		private $bus;
		private $pagina;

		public function __construct()
		{
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_wl_contratos=array();
			$this->lista_oficinas=array();
			$this->oficina="";
			$this->imagen="";
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;
			$this->lista_wl_contratos=array();
		}



		#METODO LISTAR AGENCIOAS SOLO DE LA OFICINA CORRES´PONDIENTE AL USUARIO
		public function listar_agencias():array
		{
			$sql="SELECT nombre from agencias where estatus='1' and id_oficina='{$_SESSION['ses_oficina']}'  ";
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$this->lista_wl_contratos[]=$row;
			}
			return $this->lista_wl_contratos;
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
			if($_POST['c_agencia']!="")
			{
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

					#Validar que no sea un Repetido
					$total=0;
					$sql="SELECT count(*) as cuantos from wl_contratos where id_agencia='{$agencia}' ";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_array($resultado);
					}
					$total=$row['cuantos']??0;#tomar el valor de resultados

					if($total<=0)
					{
						$sql="INSERT into wl_contratos
						(id_agencia,costo,fecha_inicio_contrato,fecha_fin_contrato,dominio,estatus,id_usuario_accion)
						values
						('{$agencia}','{$costo}','{$fecha_inicio_contratato}','{$fecha_fin_contratato}','{$dominio}','1','{$id_usuario_accion}')";
						//echo $sql;exit;
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{
							#Incersion correcta
							echo "<script>window.location='../Ventas/WLcontratos?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Ventas/WLcontratos?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}
					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Ventas/WLcontratos?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}
			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				exit;
				#Insercion Erronea
				echo "<script>	window.location='../Ventas/WLcontratos?error=1&pagina={$pagina}&bus={$bus}&param={$param}'; </script>";
			}

		}#TERMINA METHODO GUARDAR





		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_wl_contratos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_wl_contratos)
			{
				/*inplode*/
				$wl_contratos=implode(",",$Array_wl_contratos);

				$sql="update wl_contratos set estatus='1' where id_contratacion IN ({$wl_contratos})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#modificacion Exitosa
					echo "<script>window.location='../Ventas/WLcontratos?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/WLcontratos?error=1?pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/WLcontratos?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_wl_contratos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_wl_contratos)
			{
				/*inplode*/
				$wl_contratos=implode(",",$Array_wl_contratos);

				$sql="update wl_contratos set estatus='0' where id_contratacion IN ({$wl_contratos})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					echo "<script>window.location='../Ventas/WLcontratos?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/WLcontratos?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/WLcontratos?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}





		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				wl_contratos
			INNER JOIN
			 agencias
			 ON agencias.id_agencia=wl_contratos.id_agencia ";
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
				wl_contratos.id_contratacion,
				wl_contratos.fecha_inicio_contrato,
				wl_contratos.fecha_fin_contrato,
				wl_contratos.estatus,
				wl_contratos.dominio,
				wl_contratos.costo,
				agencias.nombre as nombre_agencia
			FROM
				wl_contratos
			INNER JOIN
				agencias
				ON agencias.id_agencia=wl_contratos.id_agencia order by wl_contratos.fecha_inicio_contrato asc limit {$pagina},{$num_reg_x_pag} ";


			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_wl_contratos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_wl_contratos;
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_nombre(string $nombre):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				wl_contratos
			INNER JOIN
				agencias
			ON agencias.id_agencia=wl_contratos.id_agencia
			where agencias.nombre like '{$nombre}%'	 ";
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
			wl_contratos.id_contratacion,
			wl_contratos.fecha_inicio_contrato,
			wl_contratos.fecha_fin_contrato,
			wl_contratos.estatus,
			wl_contratos.dominio,
			wl_contratos.costo,
			agencias.nombre as nombre_agencia
			FROM
				wl_contratos
			INNER JOIN
				agencias
			ON agencias.id_agencia=wl_contratos.id_agencia
			where
			agencias.nombre like '{$nombre}%' order by wl_contratos.fecha_inicio_contrato asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_wl_contratos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_wl_contratos;
		}



		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_estatus(int $estatus):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
			wl_contratos
			where wl_contratos.estatus = '{$estatus}' ";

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
				wl_contratos.id_contratacion,
				wl_contratos.fecha_inicio_contrato,
				wl_contratos.fecha_fin_contrato,
				wl_contratos.estatus,
				wl_contratos.dominio,
				wl_contratos.costo,
				agencias.nombre as nombre_agencia
			FROM
				wl_contratos
			INNER JOIN
				agencias
			ON agencias.id_agencia=wl_contratos.id_agencia
			where wl_contratos.estatus = '{$estatus}' order by wl_contratos.fecha_inicio_contrato asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_wl_contratos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_wl_contratos;
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * FROM wl_contratos WHERE id_contratacion='{$id}'";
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
				$sql="UPDATE wl_contratos SET
				fecha_inicio_contrato='{$fecha_inicio_contratato}',
				fecha_fin_contrato='{$fecha_fin_contratato}',
				costo='{$costo}',
				dominio='{$dominio}',
				estatus='{$estatus}',
				id_usuario_accion='{$id_usuario_accion}'
				WHERE id_contratacion='{$id}'";

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#Modificacion correcta
					echo "<script>window.location='../Ventas/WLcontratos?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					echo "<script>window.location='../Ventas/WLcontratos?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
		}









		public function __desturct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_wl_contratos);
			unset($this->lista_oficinas);
			unset($this->oficina);
			unset($this->imagen);
		}

	}//FIN DE LA CLASE
?>
