<?php
	declare(strict_types=1);#modo estricto

	#clase Video
	class Visualpro
	{
		#Paginado
		private $param;
		private $bus;
		private $pagina;

		#Atributos
		private $lista_videos;
		private $total_registros;
		private $obtener;


		public function __construct()
		{
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_videos=array();
		}


		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
			#Validacion Nivel Servidor datos no Nulos
			if($_POST['c_video']!="")
			{

				#limpiar variables
				$ruta_visual=trim(strip_tags($_POST['c_video']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$ruta_sony=trim(strip_tags($_POST['c_ruta_sony']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$ruta_lg=trim(strip_tags($_POST['c_ruta_lg']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$estatus=$_POST['c_estatus'];
				$usuario = $_SESSION['identidad'];
					
					#Validar que no sea un Repetido
					$total=0;
					$sql="SELECT count(*) AS cuantos FROM visual_promotions WHERE ruta_visualpromotions='$ruta_visual'";
					//echo $sql;exit;
					$resultado=mysqli_query(Conectar::con(),$sql);
					$row=mysqli_fetch_array($resultado);
					$total=$row['cuantos'];#tomar el valor de resultados


					if($total<=0)
					{
						$crud = new Crud;
						$resultado = $crud 
						->insert("visual_promotions")
						->columns("ruta_visualpromotions","ruta_sony","ruta_lg","estatus","id_usuario_genero")
						->values("'{$ruta_visual}'","'{$ruta_sony}'","'{$ruta_lg}'","'{$estatus}'","'{$usuario}'")
						->execute();

						$id_visual = $crud -> lastId("id_visual","visual_promotions");
						
						if($resultado && $estatus=='1' && $id_visual!="")
						{
							$resultado = $crud 
							->update("visual_promotions")
							->set("estatus='0'")
							->where("id_visual!={$id_visual}")
							->execute();
						}

						//echo $sql;exit;
						if($resultado)
						{
							#Incersion correcta
							echo "<script>window.location='../Imacoptour.com/visual?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Imacoptour.com/visual?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}

					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Imacoptour.com/visual?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}



			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				#Insercion Erronea
				echo "<script>	window.location='../Imacoptour.com/visual?error=1&pagina={$pagina}&bus={$bus}&param={$param}'; </script>";
			}

		}#TERMINA METHODO GUARDAR




		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id)
		{
			$sql="DELETE FROM visual_promotions WHERE id_visual='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&correcto=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * FROM visual_promotions WHERE id_visual='{$id}'";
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
			if($_POST['c_video']!="")
			{
				$ruta_visual=trim(strip_tags($_POST['c_video']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$ruta_sony=trim(strip_tags($_POST['c_ruta_sony']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$ruta_lg=trim(strip_tags($_POST['c_ruta_lg']));//no modificar toda la cadena necesaria la sensibilidad de caracteres
				$estatus=$_POST['c_estatus'];
				$usuario = $_SESSION['identidad'];
				//Modificar
				$crud = new Crud;
				$resultado = $crud 
				->update("visual_promotions")
				->set("ruta_visualpromotions='{$ruta_visual}'","ruta_sony='{$ruta_sony}'","ruta_lg='{$ruta_lg}'","estatus='{$estatus}'","id_usuario_modifico='{$usuario}'")
				->where("id_visual='{$id}'")
				->execute();

				if($resultado && $estatus=='1')
				{
					$resultado = $crud 
					->update("visual_promotions")
					->set("estatus='0'")
					->where("id_visual!={$id}")
					->execute();
				}

				if($resultado)
				{
					#Modificacion correcta
					echo "<script>window.location='../Imacoptour.com/visual?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					echo "<script>window.location='../Imacoptour.com/visual?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
			}
			else#No cumple los Campos
			{
				echo "<script>window.location='../Imacoptour.com/visual?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#PARAM ELIMINAR SELECCIONADOS
		public function eliminar_selecciones()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Videos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_Videos)
			{
				/*inplode*/
				$id_visual=implode(",",$Array_Videos);

				$sql="DELETE FROM visual_promotions WHERE id_visual IN ({$id_visual})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#eliminacion Exitosa
					echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&correcto=5&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
				}
				else{
					#error al Modificar
					echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				#error al Modificar
				echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Videos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_Videos)
			{
				/*inplode*/
				$id_visual=implode(",",$Array_Videos);

				$sql="UPDATE visual_promotions SET estatus='1' WHERE id_visual IN ({$id_visual})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#modificacion Exitosa
					echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Imacoptour.com/visual?error=1?pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Videos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_Videos)
			{
				/*inplode*/
				$videoteca=implode(",",$Array_Videos);

				$sql="UPDATE visual_promotions SET estatus='0' WHERE id_visual IN ({$videoteca})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Imacoptour.com/visual?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}





		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT count(*) AS cuantos FROM visual_promotions ";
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
			$sql="SELECT *FROM visual_promotions ORDER BY id_visual DESC LIMIT {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_videos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_videos;
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE FECHA
		public function contar_todos_por_fecha(string $fecha):int
		{
			$sql="SELECT count(*) as cuantos FROM visual_promotions WHERE DATE(fecha_creacion) ='{$fecha}'  ";
			//echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		#@PARAM METHODO LISTAR POR FECHA
		public function listar_por_fecha(int $pagina, int $num_reg_x_pag, string $fecha):array
		{
			$sql="SELECT * FROM visual_promotions WHERE DATE(fecha_creacion)='{$fecha}' ORDER BY id_visual DESC LIMIT {$pagina},{$num_reg_x_pag} ";
			//echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_videos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_videos;
		}



		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_estatus(int $estatus):int
		{
			$sql="SELECT count(*) AS cuantos FROM visual_promotions WHERE estatus = '{$estatus}' ";
			//echo $sql;exit;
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
			$sql="SELECT * FROM visual_promotions WHERE estatus = '{$estatus}' ORDER BY id_visual DESC LIMIT {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_videos[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_videos;
		}


		public function __destruct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_videos);
		}



	}


?>
