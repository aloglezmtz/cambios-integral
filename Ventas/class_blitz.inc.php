<?php
	declare(strict_types=1);#modo estricto

	#clase Blitz
	class Blitz
	{
		#Paginado
		private $param;
		private $bus;
		private $pagina;

		#Atributos
		private $lista_blitz=array();
		private $lista_cita=array();
		private $lista_hoteles=array();
		private $lista_imagenes=array();
		private $horario=array();
		private $total_registros;
		private $nombre_empleado;
		private $agencias;


		public function __construct()
		{
			#Paginado Control
			$this->param=$_GET['param']??"Todos";
			$this->bus=$_GET['bus']??"Todos";
			$this->pagina=$_GET['pagina']??0;

			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_blitz=array();
			$this->lista_hoteles=array();
			$this->lista_imagenes=array();
			$this->agencias=array();
			$this->lista_cita=array();
			$this->horario=array();
			$this->nombre_empleado="";
		}


		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
				#limpiar variables
				$titulo=Conectar::limpiar_cadena($_POST['c_titulo']);
				$ruta=$_POST['c_ruta'];
				$descripcion=Conectar::limpiar_cadena($_POST['c_descripcion']);
				$avisos=Conectar::limpiar_cadena($_POST['c_avisos']);
				$estatus=$_POST['c_estatus'];
				$fecha=$_POST['c_fecha'];
				$hora=$_POST['c_hora'];
				$room=Conectar::limpiar_cadena($_POST['c_room']);

				#validar que si a seleccionado alguno
				$Array_oficinas=$_POST['c_estados']??null;#validar si no tiene valor declararlo nulo
				if(isset($Array_oficinas))
				{
					#Procesar la Informacion
					$oficinas=implode(",",$Array_oficinas);
				}
				else{$oficinas="";/*echo "No seleccionaste ninguna Oficina";*/}


				#identificar el Id del Empleado
				$sql="SELECT id_empleado FROM empleados WHERE nombre='".$_POST['c_empleado']."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$num=mysqli_num_rows($resultado);
				if($num>0){$id_empleado=$row['id_empleado'];}
				else{$id_empleado=0;}

				//echo $id_empleado."<br />".$sql;exit;
					/**
					*EL BLITZ ES CORPORATIVO Y SE PUEDE HACER MULTIPLES EN UN DIA DETERMINANDO SIEMPRE Y CUANDO SEAN CANALES DISTINTOS DEFINIDOS POR UN AGENTE DE IMACOP DIFERENTE
					*NO PUEDE AVER UN MISMI BLITZ MISMA FECHA MISMO AGENTE
					*/
					$sql="SELECT count(*) as cuantos FROM blitz  WHERE	id_empleado='{$id_empleado}' AND fecha='{$fecha}' AND oficinas='{$oficinas}' ";
					if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
					{
							$row=mysqli_fetch_assoc($resultado);
					}
					$row['cuantos']??0;



					/*validar que no se duplique el blitz por agente*/
					if($row['cuantos']<=0)
					{
							#Sin Imagenes de Menciones Especiales
							$sql="INSERT
							into blitz (estatus,ruta,descripcion,avisos,oficinas,fecha,hora,room,id_empleado,titulo)
							values
							('{$estatus}','{$ruta}','{$descripcion}','{$avisos}','{$oficinas}','{$fecha}','{$hora}','{$room}','{$id_empleado}','{$titulo}')";

							//echo $sql;exit;

							if(mysqli_query(Conectar::con(),$sql))
							{

								#obtener el ultimo id Ingresado
								$sql="SELECT MAX(id_blitz) as id FROM blitz";
								$resultado=mysqli_query(Conectar::con(),$sql);
								$row=mysqli_fetch_row($resultado);
								$ultimo_id=trim($row[0]);


								$imagen=$_FILES['c_imagen'];#almacenar array
								$num_imagenes=sizeof($imagen['name']);

								//echo $num_imagenes;exit;

								if($num_imagenes>0)
								{
									for($i=0;$i<$num_imagenes;$i++)
									{
									  $tamano_max_permitido = (1024*300)*10; //1 mb o 3000kb
									  #Generar ramdom para el nombre
									  $numerodado="";
									  for($cont=1;$cont<=19;$cont++){$numerodado.=rand(1,9);}

										$error_img=0;
									  $nombre=$imagen['name'][$i];#obtener nombre de la imagen
									  $tipo_archivo=$imagen['type'][$i];#obtener el tipo de archivo
									  $tam_archivo=$imagen['size'][$i];#obtener el tamaño del archivo
									  $error_archivo=$imagen['error'][$i];
									  $archivo_temporal=$imagen['tmp_name'][$i];

									  $ruta_upload="../../Upload/Blitz/";
									  $ruta_bd="Upload/Blitz/";
									  #verificar qeu sean del tipo Imagen
									  if( $tipo_archivo!="image/jpeg" && $tipo_archivo!="image/png" && $tipo_archivo!="image/gif" &&  $tipo_archivo!="image/bmp" ){
											$error_img++;#formato no valido
									  }

									  #validar que no exeda el tamaño limite
									  if($tam_archivo>$tamano_max_permitido){
											$error_img++;#supera el limite de peso
									  }

									  #si contiene un error de servidor
									  if($error_archivo!=0){
											$error_img++;
									  }


										if($error_img<=0)
										{
											$renombre=$numerodado."_".date("Y_m_d")."_".$nombre;#generar nombre irrepetible
											#Rutas Absolutas
											$ruta_upload=$ruta_upload.$renombre;#ruta renombrada para subir el archivo
											$ruta_bd=$ruta_bd.$renombre;#ruta renombrada para guardar en bd

											if(move_uploaded_file($imagen['tmp_name'][$i],$ruta_upload))
											{
												$sql="INSERT into imagenes_blitz (id_blitz,ruta) values ('{$ultimo_id}','{$ruta_bd}')";
												$resultado=mysqli_query(Conectar::con(),$sql);
											}
										}

									}//for
								}


								#Incersion correcta
								echo "<script>window.location='../Ventas/Blitz?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
							}
							else
							{
								#Insercion Erronea
								echo "<script>window.location='../Ventas/Blitz?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
							}
					}//valida no se repita agente misma fecha
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Ventas/Blitz?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}

			}#TERMINA METHODO GUARDAR







		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id)
		{

			$sql="SELECT ruta FROM imagenes_blitz WHERE id_blitz='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					if($row['ruta']!=""){
						if (file_exists($row['ruta'])) {
						unlink("../../".$row['ruta']);
						}
					}
				}
			}
			//exit;
			$sql="DELETE FROM imagenes_blitz WHERE id_blitz='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
					$sql="DELETE FROM blitz WHERE id_blitz='{$id}'";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						#Eliminado Correctamente
						echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&correcto=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
					}
					else{
						#registro ligado a otro
						echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
					}
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * FROM blitz WHERE id_blitz='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->obtener[]=$row;
				}
				mysqli_free_result($resultado);
				return $this->obtener;
			}
		}

		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO MODIFICAR
		public function modificar(int $id)
		{
				#limpiar variables
				$titulo=Conectar::limpiar_cadena($_POST['c_titulo']);
				$ruta=$_POST['c_ruta'];
				$descripcion=Conectar::limpiar_cadena($_POST['c_descripcion']);
				$avisos=Conectar::limpiar_cadena($_POST['c_avisos']);
				$estatus=$_POST['c_estatus'];
				$fecha=$_POST['c_fecha'];
				$hora=$_POST['c_hora'];
				$room=Conectar::limpiar_cadena($_POST['c_room']);


				#validar que si a seleccionado alguno
				$Array_oficinas=$_POST['c_estados']??null;#validar si no tiene valor declararlo nulo
				if(isset($Array_oficinas))
				{
					#Procesar la Informacion
					$oficinas=implode(",",$Array_oficinas);
				}
				else{$oficinas="";/*echo "No seleccionaste ninguna Oficina";*/}


				#identificar el Id del Empleado
				$sql="SELECT id_empleado FROM empleados WHERE nombre='".$_POST['c_empleado']."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$num=mysqli_num_rows($resultado);
				if($num>0){$id_empleado=$row['id_empleado'];}
				else{$id_empleado=0;}

				#No subio Imagen
				$sql="UPDATE blitz set
				estatus='{$estatus}',
				ruta='{$ruta}',
				descripcion='{$descripcion}',
				avisos='{$avisos}',
				oficinas='{$oficinas}',
				fecha='{$fecha}',
				hora='{$hora}',
				room='{$room}',
				id_empleado='{$id_empleado}',
				titulo='{$titulo}'
				WHERE id_blitz='{$id}'";

				if($resultado=mysqli_query(Conectar::con(),$sql)){#Incersion correcta
					echo "<script>window.location='../Ventas/Blitz?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					#Insercion Erronea
					echo "<script>window.location='../Ventas/Blitz?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable' ; </script>";
				}
		}



		#--------------------------------------------------------------------------------------
		#PARAM ELIMINAR SELECCIONADOS
		public function eliminar_selecciones()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Blitz=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null
			if($Array_Blitz)
			{
				/*inplode*/
				$blitz=implode(",",$Array_Blitz);


				$sql="SELECT ruta FROM imagenes_blitz WHERE id_blitz in ({$blitz}) ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
						if($row['ruta']!=""){
							if (file_exists($row['ruta'])) {
								unlink("../../".$row['ruta']);
							 }
						}
					}
				}

				$sql="DELETE FROM imagenes_blitz WHERE id_blitz IN ({$blitz})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$sql="DELETE FROM blitz WHERE id_blitz IN ({$blitz})";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						#eliminacion Exitosa
						echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&correcto=5&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
					}
					else{
						#error al Modificar
						echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
					}
				}//borrado de imagenes

			}
			else
			{
				#error al Modificar
				echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_grupos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_grupos)
			{
				/*inplode*/
				$blitz=implode(",",$Array_grupos);

				$sql="UPDATE blitz set estatus='1' WHERE id_blitz IN ({$blitz})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#modificacion Exitosa
					echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Blitz?error=1?pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_grupos=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_grupos)
			{
				/*inplode*/
				$blitz=implode(",",$Array_grupos);

				$sql="UPDATE blitz set estatus='0' WHERE id_blitz IN ({$blitz})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Blitz?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}





		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT count(*) as cuantos FROM blitz ";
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
				$sql="SELECT * FROM blitz order by id_blitz ASC limit {$pagina},{$num_reg_x_pag} ";
				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
					  $this->lista_blitz[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista_blitz;
		}





		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos_por_estatus(int $estatus):int
		{
			$sql="SELECT count(*) as cuantos FROM blitz WHERE estatus = '{$estatus}' ";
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
				$sql="SELECT * FROM blitz WHERE estatus = '{$estatus}' order by id_blitz ASC limit {$pagina},{$num_reg_x_pag} ";
				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
					  $this->lista_blitz[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista_blitz;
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



		#@PARAM METHODO LISTAR HOTELES
		public function listar_hoteles()
		{
			$sql="SELECT id_hotel,nombre FROM hoteles_informacion WHERE estatus='1' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->lista_hoteles[]=$row;
				}
				mysqli_free_result($resultado);//liberar Memoria asociada
			}
			return $this->lista_hoteles;
		}




		#@PARAM METHODO LISTAR IMAGENES
		public function listar_imagenes(int $id_blitz):array
		{
				$sql="SELECT id_imagen,ruta FROM imagenes_blitz WHERE id_blitz='{$id_blitz}'  ";
				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
					  $this->lista_imagenes[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista_imagenes;
		}






		public function eliminar_imagen(int $id_imagen,int $id)
		{
			$sql="SELECT ruta FROM imagenes_blitz WHERE id_imagen='{$id_imagen}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				if($row['ruta']!=""){
					if (file_exists($row['ruta'])) {
						unlink("../../".$row['ruta']);
					}
				}
			}


			$sql="DELETE FROM imagenes_blitz WHERE id_imagen='{$id_imagen}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/BlitzImagenes?id={$id}&correcto=2'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/BlitzImagenes?id={$id}&error=2'; </script>";
			}
		}




		public function subir_solo_imagenes(int $id_blitz)
		{

			$imagen=$_FILES['c_imagen'];#almacenar array
			$num_imagenes=sizeof($imagen['name']);
			if(!empty($_FILES) && is_array($_FILES) && $imagen['name'][0]!="" )
			{
				for($i=0;$i<$num_imagenes;$i++)
				{
				  $tamano_max_permitido = (1024*300)*10; //1 mb o 3000kb
				  #Generar ramdom para el nombre
				  $numerodado="";
				  for($cont=1;$cont<=19;$cont++){$numerodado.=rand(1,9);}


				  $nombre=$imagen['name'][$i];#obtener nombre de la imagen
				  $tipo_archivo=$imagen['type'][$i];#obtener el tipo de archivo
				  $tam_archivo=$imagen['size'][$i];#obtener el tamaño del archivo
				  $error_archivo=$imagen['error'][$i];
				  $archivo_temporal=$imagen['tmp_name'][$i];

				  $ruta_upload="../../Upload/Blitz/";
				  $ruta_bd="Upload/Blitz/";
				  #verificar qeu sean del tipo Imagen
				  if( $tipo_archivo!="image/jpeg" && $tipo_archivo!="image/png" && $tipo_archivo!="image/gif" &&  $tipo_archivo!="image/bmp" ){
						return 0;#formato no valido
				  }

				  #validar que no exeda el tamaño limite
				  if($tam_archivo>$tamano_max_permitido){
						return 0;#supera el limite de peso
				  }

				  #si contiene un error de servidor
				  if($error_archivo!=0){
					return 0;
				  }


					$renombre=$numerodado."_".date("Y_m_d")."_".$nombre;#generar nombre irrepetible
					#Rutas Absolutas
					$ruta_upload=$ruta_upload.$renombre;#ruta renombrada para subir el archivo
					$ruta_bd=$ruta_bd.$renombre;#ruta renombrada para guardar en bd

					if(move_uploaded_file($imagen['tmp_name'][$i],$ruta_upload))
					{
						$sql="INSERT into imagenes_blitz (id_blitz,ruta) values ('{$id_blitz}','{$ruta_bd}')";
						$resultado=mysqli_query(Conectar::con(),$sql);
					}
				}//for

				#Correcto
				echo "<script>window.location='./BlitzImagenes?id={$id_blitz}&correcto=1'; </script>";
			}
			else
			{
				#Correcto
				echo "<script>alert('Seleccione una Imagen Porfavor');</script>";
				echo "<script>window.location='./BlitzImagenes?id={$id_blitz}&error=1'; </script>";
			}


		}






		#@PARAM METHODO TOTAL DE IMAGENES
		public function total_imagenes(int $id_blitz):int
		{
			$sql="SELECT count(*) as cuantos FROM imagenes_blitz WHERE id_blitz='{$id_blitz}'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				$row=mysqli_fetch_assoc($resultado);
				$cuantos=(int)$row['cuantos']??0;
				mysqli_free_result($resultado);
				return $cuantos;
			}
		}



		public function guardar_expositor()
		{
				#limpiar variables
				$id_blitz=$_POST['c_id_blitz'];
				$hotel=$_POST['c_hotel'];
				$expositor=Conectar::limpiar_cadena($_POST['c_expositor']);
				$cargo=Conectar::limpiar_cadena($_POST['c_cargo']);

				$sql="INSERT INTO blitz_expositores (id_hotel,expositor,cargo,id_blitz) values ('{$hotel}','{$expositor}','{$cargo}','{$id_blitz}') ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#Incersion correcta
					echo "<script>window.location='../Ventas/ExpositoresBlitz?correcto=1';</script>";
				}
				else{
					#Incersion correcta
					echo "<script>window.location='../Ventas/ExpositoresBlitz?error=1';</script>";
				}
		}



		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function listar_todos_expositores($id_blitz):array
		{
				$sql="SELECT
				blitz_expositores.id_expositor,
				blitz_expositores.id_blitz,
				blitz_expositores.id_hotel,
				blitz_expositores.expositor,
				blitz_expositores.cargo,
				hoteles_informacion.nombre as hotel
				FROM
				blitz_expositores
				INNER JOIN hoteles_informacion ON hoteles_informacion.id_hotel = blitz_expositores.id_hotel
				WHERE blitz_expositores.id_blitz='{$id_blitz}'
				order by blitz_expositores.id_expositor ASC";

				//echo $sql;

				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
					  $this->lista_blitz[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista_blitz;
		}


		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar_expositor(int $id_expositor,int $id_blitz)
		{

			$sql="DELETE FROM blitz_expositores  WHERE id_expositor='{$id_expositor}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/ExpositoresBlitz?id=".$id_blitz."&correcto=2#mytable'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/ExpositoresBlitz?id=".$id_blitz."&error=2#mytable'; </script>";
			}

		}


		#@PARAM METHODO LISTAR TODOS LOS EMPLEADOS
		public function listar_empleados($id_oficina):array
		{
			$sql="SELECT nombre FROM empleados WHERE id_oficina='{$id_oficina}' order by nombre ASC ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_empleados[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_empleados;
		}



		#@PARAM METHODO Obtener Empleado
		public function set_empleado(int $id):string
		{
			$sql="SELECT nombre FROM empleados WHERE id_empleado='{$id}' order by nombre ASC ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
					while($row=mysqli_fetch_assoc($resultado))
					{
					  $this->nombre_empleado=$row['nombre'];
					}
					mysqli_free_result($resultado);
			}
			return $this->nombre_empleado??"";
		}



	/**
	*@return Array //listado de agencias
	*/
		public function listar_agencias(int $id_oficina):array
		{
			$sql="SELECT id_agencia,nombre FROM	agencias	WHERE estatus='1' AND id_oficina='{$id_oficina}'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->agencias[]=$row;
				}
			}
			return $this->agencias??array();
		}



		public function listar_todas_las_citas(int $id_oficina)
		{
				$fecha_actual=date("Y-m-d");
				$sql="SELECT * FROM blitz_citas	WHERE fecha>='{$fecha_actual}' AND id_oficina='{$id_oficina}'  ORDER BY id_blitz ASC, hora ASC,id_cita ASC";

				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$this->lista_cita[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->lista_cita;
		}




		public function guardar_cita()
		{

			#limpiar variables
			$id_blitz=$_POST['c_blitz'];

			/*OBTENER FECHA DEL BLITZ*/
			$blitz=$this->obtener_registro((int)$id_blitz);

			$agencia=$_POST['c_agencia'];
			$hora=$_POST['c_hora'];
			$duracion=$_POST['c_duracion'];
			$fecha=$blitz[0]['fecha'];
			$id_oficina=$_POST['c_oficina'];

			#Validar que no sea un Repetido
			$total=0;
			$sql="SELECT count(*) as cuantos FROM blitz_citas WHERE fecha='{$fecha}' AND  id_agencia='{$agencia}'  ";
			$resultado=mysqli_query(Conectar::con(),$sql);
			$row=mysqli_fetch_array($resultado);
			$total=$row['cuantos'];#tomar el valor de resultados

			//echo $id_oficina;exit;

			if($total<=0)
			{
				$sql="INSERT INTO blitz_citas (id_blitz,id_agencia,hora,duracion,fecha,id_oficina,estatus) values ('{$id_blitz}','{$agencia}','{$hora}','{$duracion}','{$fecha}','{$id_oficina}','1') ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					#Incersion correcta
					echo "<script>window.location='../Ventas/CitasProgramadasBlitz?correcto=1&id=".$id_blitz."';</script>";
				}
				else{
					#Incersion correcta
					echo "<script>window.location='../Ventas/CitasProgramadasBlitz?error=1&id=".$id_blitz."';</script>";
				}
			}
			else
			{
				echo "<script>window.location='../Ventas/CitasProgramadasBlitz?error=3&id=".$id_blitz."';</script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR CITA
		public function eliminar_cita(int $id_cita)
		{
			$sql="DELETE FROM blitz_citas  WHERE id_cita='{$id_cita}'";
			//echo $sql; exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/CitasProgramadasBlitz?correcto=2#mytable'; </script>";
			}
			else
			{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/CitasProgramadasBlitz?error=2#mytable'; </script>";
			}
		}


		#--------------------------------------------------------------------------------------
		#@CONFIRMAR CITA
		public function confirmar_cita(int $id_cita)
		{

			$sql="UPDATE  blitz_citas SET estatus='1'  WHERE id_cita='{$id_cita}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/CitasProgramadasBlitz?correcto=6#mytable'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/CitasProgramadasBlitz?error=1#mytable'; </script>";
			}
		}




	 /**
	 *@return Array
	 */
		public function set_agencia(int $id):string
		{
			$sql="SELECT nombre FROM agencias WHERE id_agencia='{$id}' LIMIT 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
					$row=mysqli_fetch_assoc($resultado);
					mysqli_free_result($resultado);
			}
			return $row['nombre']??"";
		}


	 /**
	 *@return Array
	 */
		public function set_oficina(int $id):string
		{
			$sql="SELECT siglas FROM oficinas WHERE id_oficina='{$id}' LIMIT 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
					$row=mysqli_fetch_assoc($resultado);
					mysqli_free_result($resultado);
			}
			return $row['siglas']??"";
		}





		public function listar_fechas_ocupadas(int $id_blitz)
		{
				$sql="SELECT hora FROM blitz_citas	WHERE id_blitz='{$id_blitz}' ORDER BY hora ASC";
				if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$this->horario[]=$row;
					}
					mysqli_free_result($resultado);
				}
				return $this->horario;
		}




		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DE LA CITA
		public function obtener_cita(int $id):array
		{
			$sql="SELECT * FROM blitz_citas WHERE id_cita='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->obtener[]=$row;
				}
				mysqli_free_result($resultado);
				return $this->obtener;
			}
		}




		/**
		*@return Array //listado de blitz
		*/
			public function listar_blitz(int $oficina):array
			{
				$fecha_actual=date("Y-m-d");
				$sql="SELECT id_blitz,titulo FROM	blitz	WHERE estatus='1' AND oficinas='{$oficina}'	AND fecha >= '{$fecha_actual}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$this->lista_blitz[]=$row;
					}
				}
				return $this->lista_blitz??array();
			}





			public function modificar_cita(int $id_cita)
			{

					#limpiar variables
					$id_blitz=$_POST['c_blitz'];

					/*OBTENER FECHA DEL BLITZ*/
					$blitz=$this->obtener_registro((int)$id_blitz);

					$agencia=$_POST['c_agencia'];
					$hora=$_POST['c_hora'];
					$duracion=$_POST['c_duracion'];
					$fecha=$blitz[0]['fecha'];
					$id_oficina=$_POST['c_oficina'];


					$sql="UPDATE  blitz_citas
						SET
						id_blitz='{$id_blitz}',
						id_agencia='{$agencia}',
						hora='{$hora}',
						duracion='{$duracion}',
						fecha='{$fecha}',
						id_oficina='{$id_oficina}'
						WHERE id_cita='{$id_cita}'
					";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						#Incersion correcta
						echo "<script>window.location='../Ventas/CitasProgramadasBlitz?correcto=1&id=".$id_blitz."';</script>";
					}
					else{
						#Incersion correcta
						echo "<script>window.location='../Ventas/CitasProgramadasBlitz?error=1&id=".$id_blitz."';</script>";
					}
			}




			/**
	 	 *@return Array
	 	 */
	 		public function get_agencia_cita(int $id_cita):string
	 		{
	 			$sql="SELECT id_agencia FROM blitz_citas WHERE id_cita='{$id_cita}' LIMIT 1 ";
	 			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
	 			{
	 					$row=mysqli_fetch_assoc($resultado);
	 					mysqli_free_result($resultado);
	 			}
	 			return $row['id_agencia']??0;
	 		}


			/**
	 	 *@return String //obtener le nombre del blitz
	 	 */
	 		public function get_titulo_blitz(int $id_blitz):string
	 		{
	 			$sql="SELECT titulo FROM blitz WHERE id_blitz='{$id_blitz}' LIMIT 1 ";
	 			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
	 			{
	 					$row=mysqli_fetch_assoc($resultado);
	 					mysqli_free_result($resultado);
	 			}
	 			return $row['titulo']??"";
	 		}




		public function __destruct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_blitz);
			unset($this->lista_hoteles);
			unset($this->lista_imagenes);
		}





}
?>
