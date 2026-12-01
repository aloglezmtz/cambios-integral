<?php
	declare(strict_types=1);#modo estricto
	#clase
	class Agencia
	{

		#Atributos
		private $lista_agencias;		
		private $total_registros;
		private $imagen;
		#Paginado
		private $param;
		private $bus;
		private $pagina;

		public $obtener;
		public $lista_oficinas;
		public $oficina;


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
		}


		#--------------------------------------------------------------------------------------
		#METHODO DE GUARDAR
		public function guardar(int $pagina, string $buscar, string $parametro)
		{
			#Validacion Nivel Servidor datos no Nulos
			if($_POST['c_nombre']!="")
			{
				#limpiar variables
				/*$id_agencia_towers=Conectar::limpiar_comandos($_POST['c_id_agencia_towers']);
				if($id_agencia_towers==""){
					$id_agencia_towers=0;
				}*/

				$nombre= mysqli_real_escape_string(Conectar::con(),trim($_POST['c_nombre']));

				//!Validar que no den de alta otra oficina de imacop eso solo lo puede hacer Desarrollo
				if (stripos($nombre, "imacop") !== false || stripos($nombre, "imc") !== false) {
					echo "<script>  alert('Lo sentimos no tienes permitido ingresar oficinas del corporativo si necesitas algo solicitalo al departamente de Desarollo'); </script>";
					echo "<script>window.location='../Ventas/Agencias?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
				}



				$representante=Conectar::limpiar_cadena($_POST['c_representante']);
				$direccion=Conectar::limpiar_cadena($_POST['c_direccion']);

				#identificar la Oficina
				$sql="SELECT id_oficina from oficinas where siglas='".$_POST['c_oficina']."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$oficina=trim(strip_tags($row['id_oficina']));

				$telefono=Conectar::limpiar_cadena($_POST['c_telefono']);
				$rfc=Conectar::limpiar_cadena($_POST['c_rfc']);
				$valoracion=$_POST['c_valoracion'];

				$latitud=$_POST['c_latitud'];
				$longitud=$_POST['c_longitud'];



				//! Validar restricción de comisiones > 18% 
				$rol_usuario = (int)($_SESSION['rol'] ?? 0);
				if ($rol_usuario !== 207 && $rol_usuario !== 179) {
					$campos_comision = [
						'c_com_td'               => 'Comisión Tarjeta de Débito (Nacional)',
						'c_com_inter'            => 'Comisión Internacional',
						'c_com_td_internacional' => 'Comisión Tarjeta de Débito (Inter)',
						'c_com_tc'               => 'Comisión Tarjeta de Crédito (Nacional)',
						'c_com_tc_internacional' => 'Comisión Tarjeta de Crédito (Inter)'
					];
					foreach ($campos_comision as $campo_key => $campo_nombre) {
						if (isset($_POST[$campo_key]) && (float)$_POST[$campo_key] >= 18.0) {
							echo "<script>alert('Error: Solo los usuarios con rol autorizado (207 o 179) pueden asignar mas del 18% en {$campo_nombre}.'); window.history.back();</script>";
							exit;
						}
					}
				}

				$com_nac=$_POST['c_com_nac']!=""?$_POST['c_com_nac']:0;			
				$com_tc=$_POST['c_com_tc']!=""?$_POST['c_com_tc']:0;
				$com_td=$_POST['c_com_td']!=""?$_POST['c_com_td']:0;
				$com_3=$_POST['c_com_3']!=""?$_POST['c_com_3']:0;
				$com_6=$_POST['c_com_6']!=""?$_POST['c_com_6']:0;
				$com_9=$_POST['c_com_9']!=""?$_POST['c_com_9']:0;
				$com_12=$_POST['c_com_12']!=""?$_POST['c_com_12']:0;
				$com_grupos=$_POST['c_com_grupal']!=""?$_POST['c_com_grupal']:0;

				$com_inter=$_POST['c_com_inter']!=""?$_POST['c_com_inter']:0;
				$com_tc_internacional=$_POST['c_com_tc_internacional']!=""?$_POST['c_com_tc_internacional']:0;
				$com_td_internacional=$_POST['c_com_td_internacional']!=""?$_POST['c_com_td_internacional']:0;
				$com_3_internacional=$_POST['c_com_3_internacional']!=""?$_POST['c_com_3_internacional']:0;
				$com_6_internacional=$_POST['c_com_6_internacional']!=""?$_POST['c_com_6_internacional']:0;
				$com_9_internacional=$_POST['c_com_9_internacional']!=""?$_POST['c_com_9_internacional']:0;
				$com_12_internacional=$_POST['c_com_12_internacional']!=""?$_POST['c_com_12_internacional']:0;
				$com_grupos_internacional=$_POST['c_com_grupal_internacional']!=""?$_POST['c_com_grupal_internacional']:0;

				$convenio=$_POST['c_convenio'];
				$referencia=$_POST['c_referencia'];
				$observaciones=$_POST['c_observaciones'];

				$tiene_credito=0;
				if(isset($_POST['c_tiene_credito'])){
					if($tiene_credito=="on"){	$tiene_credito=1;}
					else{	$tiene_credito=0;	}
				}
				$limite_credito=$_POST['c_limite_credito']!=""?$_POST['c_limite_credito']:0;
				


				$correo=Conectar::limpiar_cadena($_POST['c_correo']);
				$estatus=$_POST['c_estatus'];
				$dia_corte=$_POST['c_dia_pago'];


					#Validar que no sea un Repetido
					$sql="SELECT count(*) as cuantos from agencias where nombre='{$nombre}'  and correo='{$correo}'";
					$resultado=mysqli_query(Conectar::con(),$sql);
					$row=mysqli_fetch_array($resultado);
					$total=$row['cuantos'];#tomar el valor de resultados

					if($total<=0)
					{						
						$sql="INSERT INTO agencias
						(nombre,id_oficina,representante_legal,telefono,rfc,direccion,valoracion,com_nacional,com_internacional,com_tc,correo,estatus,com_3,
						com_6,com_9,com_12,com_grupos,convenio,referencia,com_td,observaciones,tiene_credito,limite_credito,dia_corte_credito,latitud,longitud
						,com_tc_internacional,com_3_internacional,com_6_internacional,com_9_internacional,com_12_internacional,com_grupos_internacional,com_td_internacional,id_usuario_capturo
						)
						values
						('{$nombre}','{$oficina}','{$representante}','{$telefono}','{$rfc}','{$direccion}','{$valoracion}',{$com_nac},{$com_inter},
						{$com_tc},'{$correo}','{$estatus}',{$com_3},{$com_6},{$com_9},{$com_12},{$com_grupos},'{$convenio}','{$referencia}','{$com_td}','{$observaciones}','{$tiene_credito}',{$limite_credito},
						'{$dia_corte}','{$latitud}','{$longitud}'
						,{$com_tc_internacional},{$com_3_internacional},{$com_6_internacional},{$com_9_internacional},{$com_12_internacional},{$com_grupos_internacional},{$com_td_internacional},'{$_SESSION['identidad']}'
						) ";						
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{
							 #si se inserto el Usuario insertar la Imagen
							 $tabla="imagenes_agencias";
							 $nombre_campo_id="id_agencia";
							 $ruta="Agencias/";
							 $imagen=$_FILES['c_imagen'];#almacenar array
							 
							 #obtener el ultimo id Ingresado
							$sql="SELECT MAX(id_agencia) as id from agencias";
							$resultado=mysqli_query(Conectar::con(),$sql);
							$row=mysqli_fetch_row($resultado);
							$ultimo_id=(int)trim($row[0]);
							
							#Registrar en historial
							$this->registrar_historial($ultimo_id, 'Alta');

							if(isset($imagen) && isset($imagen['error']) && $imagen['error'] == 0)#si se capturo imagen
							 {
								Helper::subir_imagen_individual($imagen, $ruta, $tabla,$ultimo_id,$nombre_campo_id);
							 }
							#Incersion correcta
							echo "<script>window.location='../Ventas/Agencias?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Ventas/Agencias?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
						}
					}#Validacion de no Repetidos
					else
					{
						#Insercion Erronea
						echo "<script>window.location='../Ventas/Agencias?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
					}
			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				#Insercion Erronea
				echo "<script>	window.location='../Ventas/Agencias?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}'; </script>";
			}

		}#TERMINA METHODO GUARDAR




		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id)
		{

			#Primero eliminar imagenes ligadas
			$tabla="imagenes_agencias";
			$nombre_campo_id="id_agencia";
			$ruta=Helper::consultar_ruta_imagen($tabla, $nombre_campo_id, $id);
			if($ruta!=""){
				unlink($ruta);
				Helper::borrar_imagen_bd($tabla, $nombre_campo_id, $id);
			}

			$sql="delete from agencias where id_agencia='{$id}'";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&correcto=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METHODO OBTENER DATOS DEL REGISTRO A MODIFICAR
		public function obtener_registro(int $id):array
		{
			$sql="SELECT * from agencias where id_agencia='{$id}'";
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
			//echo "<pre>";
			//print_r($_POST);
			//echo "</pre>";
			//exit;
			//validacion del servidor
			if($_POST['c_nombre']!="")
			{

				#limpiar variables
				//$id_agencia_towers=Conectar::limpiar_comandos($_POST['c_id_agencia_towers']);
				$nombre= mysqli_real_escape_string(Conectar::con(),trim($_POST['c_nombre']));
				$representante=Conectar::limpiar_cadena($_POST['c_representante']);
				$direccion=Conectar::limpiar_cadena($_POST['c_direccion']);

				#identificar la Oficina
				$sql="SELECT id_oficina from oficinas where siglas='".$_POST['c_oficina']."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$oficina=trim(strip_tags($row['id_oficina']));

				$latitud=$_POST['c_latitud'];
				$longitud=$_POST['c_longitud'];

				$telefono=Conectar::limpiar_cadena($_POST['c_telefono']);
				$rfc=Conectar::limpiar_cadena($_POST['c_rfc']);
				$valoracion=$_POST['c_valoracion'];

				//! Validar restricción de comisiones > 18% para roles no autorizados (solo roles 207 y 179 pueden asignar > 18%)
				$rol_usuario = (int)($_SESSION['rol'] ?? 0);
				if ($rol_usuario !== 207 && $rol_usuario !== 179) {
					$campos_comision = [
						'c_com_td'               => 'Comisión Tarjeta de Débito (Nacional)',
						'c_com_inter'            => 'Comisión Internacional',
						'c_com_td_internacional' => 'Comisión Tarjeta de Débito (Inter)',
						'c_com_tc'               => 'Comisión Tarjeta de Crédito (Nacional)',
						'c_com_tc_internacional' => 'Comisión Tarjeta de Crédito (Inter)'
					];
					foreach ($campos_comision as $campo_key => $campo_nombre) {
						if (isset($_POST[$campo_key]) && (float)$_POST[$campo_key] >= 18.0) {
							echo "<script>alert('Error: Solo los usuarios con rol autorizado (207 o 179) pueden asignar mas del 18% en {$campo_nombre}.'); window.history.back();</script>";
							exit;
						}
					}
				}

				$com_nac=$_POST['c_com_nac']!=""?$_POST['c_com_nac']:0;				
				$com_tc=$_POST['c_com_tc']!=""?$_POST['c_com_tc']:0;
				$com_td=$_POST['c_com_td']!=""?$_POST['c_com_td']:0;
				$com_3=$_POST['c_com_3']!=""?$_POST['c_com_3']:0;
				$com_6=$_POST['c_com_6']!=""?$_POST['c_com_6']:0;
				$com_9=$_POST['c_com_9']!=""?$_POST['c_com_9']:0;
				$com_12=$_POST['c_com_12']!=""?$_POST['c_com_12']:0;
				$com_grupos=$_POST['c_com_grupal']!=""?$_POST['c_com_grupal']:0;

				$com_inter=$_POST['c_com_inter']!=""?$_POST['c_com_inter']:0;
				$com_tc_internacional=$_POST['c_com_tc_internacional']!=""?$_POST['c_com_tc_internacional']:0;
				$com_td_internacional=$_POST['c_com_td_internacional']!=""?$_POST['c_com_td_internacional']:0;
				$com_3_internacional=$_POST['c_com_3_internacional']!=""?$_POST['c_com_3_internacional']:0;
				$com_6_internacional=$_POST['c_com_6_internacional']!=""?$_POST['c_com_6_internacional']:0;
				$com_9_internacional=$_POST['c_com_9_internacional']!=""?$_POST['c_com_9_internacional']:0;
				$com_12_internacional=$_POST['c_com_12_internacional']!=""?$_POST['c_com_12_internacional']:0;
				$com_grupos_internacional=$_POST['c_com_grupal_internacional']!=""?$_POST['c_com_grupal_internacional']:0;

				$convenio=$_POST['c_convenio'];
				$referencia=$_POST['c_referencia'];
				$observaciones=$_POST['c_observaciones'];

				$correo=Conectar::limpiar_cadena($_POST['c_correo']);
				$estatus=$_POST['c_estatus'];
				$dia_corte=Conectar::limpiar_cadena($_POST['c_dia_pago'] ?? '');

				$tiene_credito=0;
				if(isset($_POST['c_tiene_credito'])){
					$tiene_credito=1;
				}
				$limite_credito=isset($_POST['c_limite_credito'])?$_POST['c_limite_credito']:0;

				$id_usuario_modifico = (int)($_SESSION['identidad'] ?? 0);

					$sql="UPDATE agencias set
					nombre='{$nombre}',
					id_oficina='{$oficina}',
					representante_legal='{$representante}',
					telefono='{$telefono}',
					rfc='{$rfc}',
					direccion='{$direccion}',
					valoracion='{$valoracion}',
					latitud='{$latitud}',
					longitud='{$longitud}',

					com_nacional='{$com_nac}',					
					com_td='{$com_td}',
					com_tc='{$com_tc}',
					com_3='{$com_3}',
					com_6='{$com_6}',
					com_9='{$com_9}',
					com_12='{$com_12}',
					com_grupos='{$com_grupos}',

					com_internacional='{$com_inter}',
					com_td_internacional='{$com_td_internacional}',
					com_tc_internacional='{$com_tc_internacional}',
					com_3_internacional='{$com_3_internacional}',
					com_6_internacional='{$com_6_internacional}',
					com_9_internacional='{$com_9_internacional}',
					com_12_internacional='{$com_12_internacional}',
					com_grupos_internacional='{$com_grupos_internacional}',


					correo='{$correo}',
					estatus='{$estatus}',
					convenio='{$convenio}',
					referencia='{$referencia}',
					observaciones='{$observaciones}',
					tiene_credito='{$tiene_credito}',
					limite_credito='{$limite_credito}',
					dia_corte_credito='{$dia_corte}',
					id_usuario_modifico='{$id_usuario_modifico}'
					where id_agencia='{$id}'";

					

				//echo "<pre>";
				//echo $sql;
				//echo "</pre>";
				//exit;

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					 #Registrar en historial de auditoría
					 $this->registrar_historial($id, 'Modificacion');

					 #si se inserto el Usuario insertar la Imagen
					 $tabla="imagenes_agencias";
					 $nombre_campo_id="id_agencia";
					 $ruta="Agencias/";
					 
					 if(isset($_FILES['c_imagen']) && $_FILES['c_imagen']['error'] == 0)#si se capturo imagen
					 {
						 $imagen=$_FILES['c_imagen'];
						 #consultar si existe imagen anterior
						 $ruta_borrar=Helper::consultar_ruta_imagen($tabla, $nombre_campo_id, $id);
						 if($ruta_borrar!=""){#si existia imagen eliminarla
							 @unlink($ruta_borrar);
							 Helper::borrar_imagen_bd($tabla, $nombre_campo_id, $id);
						 }
						 #invocar auxiliar de subir Imagen
						 Helper::subir_imagen_individual($imagen, $ruta, $tabla,$id,$nombre_campo_id);
					 }


					#Modificacion correcta
					echo "<script>window.location='../Ventas/Agencias?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
				else
				{
					echo "<script>window.location='../Ventas/Agencias?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
				}
			}
			else#No cumple los Campos
			{
				echo "<script>window.location='../Ventas/Agencias?pagina={$this->pagina}&error=1&bus={$this->bus}&param={$this->param}#mytable';</script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#PARAM ELIMINAR SELECCIONADOS
		public function eliminar_selecciones()
		{
			#validar que si a seleccionado alguna casilla
			$Array_Areas=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if(isset($Array_Areas))
			{
				/*inplode*/
				$agencias=implode(",",$Array_Areas);

					#ELIMINAR IMAGEN
					#---------------------------------------------------------------------------------------
					$tabla="imagenes_agencias";
					$nombre_campo_id="id_agencia";
					$ruta="Agencias/";

					//listar agencias qeu contienen imagen dentro de la Lista para borrar
					$sql="SELECT
					  agencias.id_agencia as id_agencia,
					  imagenes_agencias.ruta as ruta
					FROM
						agencias
					inner join imagenes_agencias
					on agencias.id_agencia=imagenes_agencias.id_agencia
					WHERE
						agencias.id_agencia IN ({$agencias})
					";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
							$id=(int)$row['id_agencia'];
							$ruta_borrar="../../".$row['ruta'];
							 unlink($ruta_borrar);
							 Helper::borrar_imagen_bd($tabla, $nombre_campo_id, $id);
						}
						mysqli_free_result($resultado);
					}
				   #-----------------------------------------------------------------------------------------


					$sql="delete from agencias where id_agencia IN ({$agencias})";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						#eliminacion Exitosa
						echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&correcto=5&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
					}
					else{
						#error al Modificar
						echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=2&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
					}
			}
			else
			{
				#error al Modificar
				echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
			}
		}


		#----------------------------------------------------------------------------------------------
		#@PARAM METODO ACTIVAR SELECCIONADOS
		public function activar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_area=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_area)
			{
				/*inplode*/
				$agencias=implode(",",$Array_area);

				$sql="update agencias set estatus='1' where id_agencia IN ({$agencias})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					foreach($Array_area as $id_ag) {
						$this->registrar_historial((int)$id_ag, 'Activacion');
					}
					#modificacion Exitosa
					echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&correcto=4&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Agencias?error=1&pagina=".$this->pagina."&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";

			}
		}



		#----------------------------------------------------------------------------------------------
		#@PARAM METODO INACTIVAR SELECCIONADOS
		public function inactivar()
		{
			#validar que si a seleccionado alguna casilla
			$Array_area=$_POST['check_seleccion']??null;#si no contiene valor asignarle valor Null

			if($Array_area)
			{
				/*inplode*/
				$agencias=implode(",",$Array_area);

				$sql="UPDATE agencias set estatus='0' where id_agencia IN ({$agencias})";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					foreach($Array_area as $id_ag) {
						$this->registrar_historial((int)$id_ag, 'Inactivacion');
					}
					echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&correcto=3&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
				else
				{
					#error al Modificar
					echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable';</script>";
				}
			}
			else
			{
				/*echo "No seleccionaste ninguna Oficina";*/
				echo "<script>window.location='../Ventas/Agencias?pagina=".$this->pagina."&error=1&bus=".$this->bus."&param=".$this->param."#mytable'; </script>";
			}

		}



		#--------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE TODOS
		public function contar_todos():int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agencias
			INNER JOIN
			 oficinas
			 ON agencias.id_oficina=oficinas.id_oficina";
			$resultado=mysqli_query(Conectar::con(),$sql);
			$row=mysqli_fetch_assoc($resultado);
			$this->total_registros=(int)$row['cuantos'];
			return $this->total_registros;
		}

		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function listar_todos(int $pagina, int $num_reg_x_pag)
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		    oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina order by oficinas.siglas asc limit {$pagina},{$num_reg_x_pag} ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_agencias[]=$row;
				}
				mysqli_free_result($resultado);
				return $this->lista_agencias;
			}
		}


		#----------------------------------------------------------------------------------------------
		#@CONTADOR PARA PAGINADO DE OFICINA
		public function contar_todos_por_oficina(int $id_oficina):int
		{
			$sql="SELECT
			count(*) as cuantos	FROM agencias INNER JOIN oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.id_oficina = '{$id_oficina}'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		
		#@PARAM METHODO LISTAR POR OFICINA
		public function listar_por_oficina(int $pagina, int $num_reg_x_pag, int $id_oficina):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		  	oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where	agencias.id_oficina = '{$id_oficina}' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";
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
		public function contar_todos_por_nombre(string $nombre):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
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
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		    oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where
			nombre like '{$nombre}%' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";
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




		/**
		 *@return Int
		 *#regresa el total de registos encontrados
		*/
		public function contar_todos_por_correo(string $correo):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.correo like '%{$correo}%'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		
		/**
		 *@return Array
		 *#registro de agencias por nombre
		*/
		public function listar_por_correo(int $pagina, int $num_reg_x_pag, string $correo):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		    oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where
			agencias.correo like '%{$correo}%' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";
			//echo $sql;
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




		/**
		 *@return Int
		 *#regresa el total de registos encontrados
		*/
		public function contar_todos_por_telefono(string $telefono):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.telefono like '%{$telefono}%'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		
		/**
		 *@return Array
		 *#registro de agencias por nombre
		*/
		public function listar_por_telefono(int $pagina, int $num_reg_x_pag, string $telefono):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		    oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.telefono like '%{$telefono}%' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";
			//echo $sql;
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

		public function contar_todos_por_representante(string $representante):int
			{
				$sql="SELECT
				count(*) as cuantos
				FROM
					agencias
				INNER JOIN
					oficinas
				ON agencias.id_oficina=oficinas.id_oficina
				where agencias.representante_legal like '%{$representante}%' ";

				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					$this->total_registros=(int)$row['cuantos'];
				}

				return $this->total_registros??0;
			}


		public function listar_por_representante(
			int $pagina,
			int $num_reg_x_pag,
			string $representante
		):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.representante_legal,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
			oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
				oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.representante_legal like '%{$representante}%'
			order by agencias.nombre asc
			limit {$pagina},{$num_reg_x_pag} ";

			if($resultado=mysqli_query(Conectar::con(),$sql))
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
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.estatus = '{$estatus}' ";

			$resultado=mysqli_query(Conectar::con(),$sql);
			$row=mysqli_fetch_assoc($resultado);
			$this->total_registros=(int)$row['cuantos'];
			return $this->total_registros;
		}
		
		
		#@PARAM METHODO LISTAR POR ESTATUS
		public function listar_por_estatus(int $pagina, int  $num_reg_x_pag, int $estatus):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		    oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.estatus = '{$estatus}' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";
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
		public function contar_todos_por_referencia(string $referencia):int
		{
			$sql="SELECT
			count(*) as cuantos
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where agencias.referencia = '{$referencia}'	 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_registros=(int)$row['cuantos'];
			}
			return $this->total_registros??0;
		}
		
		#@PARAM METHODO LISTAR POR NOMBRE
		public function listar_por_referencia(int $pagina, int $num_reg_x_pag, string $referencia):array
		{
			$sql="SELECT
			agencias.id_agencia,
			agencias.id_usuario_capturo,
			agencias.fecha_creacion,
			agencias.fecha_ultima_mod,
			agencias.telefono,
			agencias.convenio,
			agencias.referencia,
			agencias.correo,
			agencias.estatus,
			agencias.nombre,
			agencias.com_nacional,
			agencias.com_internacional,
			agencias.com_tc,
			agencias.com_td,
		  	oficinas.siglas,
			agencias.id_negociador,
			agencias.fecha_negociacion
			FROM
				agencias
			INNER JOIN
			 oficinas
			ON agencias.id_oficina=oficinas.id_oficina
			where
			referencia = '{$referencia}' order by nombre asc limit {$pagina},{$num_reg_x_pag} ";			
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


		#@PARAM METHODO LISTAR OFICINAS
		public function listar_oficinas()
		{
			$sql="SELECT nombre_oficina,siglas,id_oficina from oficinas where estatus='1' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->lista_oficinas[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $this->lista_oficinas;
		}



		public function obtener_imagen(int $id):string
		{
			$sql="SELECT ruta from imagenes_agencias where id_agencia='{$id}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->imagen=$row['ruta'];
				}
				mysqli_free_result($resultado);
			}
			return $this->imagen;
		}


		#@PARAM METHODO OBTENER OFICINA
		public function obtener_oficina(int $id):string
		{
			$sql="SELECT siglas from oficinas where id_oficina='{$id}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$this->oficina=$row['siglas'];
				}
				mysqli_free_result($resultado);
			}
			return $this->oficina;
		}

			#--------------------------------------------------------------------------------------
			# LISTAR USUARIOS NEGOCIADORES (SOLO IDS PERMITIDOS)
			public function listar_negociadores(): array
			{
				$lista = [];

				$sql = "
					SELECT id_usuario, nombre
					FROM usuarios
					WHERE estatus = 1
					AND id_usuario IN (28, 171, 813, 34, 109)
					ORDER BY nombre ASC
				";

				if ($resultado = mysqli_query(Conectar::con(), $sql)) {
					while ($row = mysqli_fetch_assoc($resultado)) {
						$lista[] = $row;
					}
					mysqli_free_result($resultado);
				}

				return $lista;
			}
			//funcion para agregar a la tabla de agencias el id del negociador y la fecha de negociacion
			public function asignar_negociador(
				int $id_agencia,
				int $id_negociador,
				string $fecha_negociacion
			): bool
			{
				$conn = Conectar::con();
				mysqli_begin_transaction($conn);

				try {

					// 1️⃣ Actualiza la agencia
					$sqlAgencia = "
						UPDATE agencias
						SET 
						id_negociador = {$id_negociador},
						fecha_negociacion = '{$fecha_negociacion}'
						WHERE id_agencia = {$id_agencia}
						LIMIT 1
					";

					if (!mysqli_query($conn, $sqlAgencia)) {
						throw new Exception('Error al actualizar agencia');
					}

					// 2️⃣ Actualiza reservaciones relacionadas
					$sqlReservaciones = "
						UPDATE reservaciones
						SET 
							id_usuario_negocio = {$id_negociador}
						WHERE id_agencia = {$id_agencia}
					";

					if (!mysqli_query($conn, $sqlReservaciones)) {
						throw new Exception('Error al actualizar reservaciones');
					}

					mysqli_commit($conn);
					$this->registrar_historial($id_agencia, 'Negociacion');
					return true;

				} catch (Exception $e) {
					mysqli_rollback($conn);
					return false;
				}
			}
					//funcion que elimina un negociador de la tabla de agencias, eliminando el id del negociador y la fecha de negociacion
			public function quitar_negociador(
					int $id_agencia
				): bool
				{
					$conn = Conectar::con();
					mysqli_begin_transaction($conn);

					try {

						// 1️⃣ Limpia la agencia
						$sqlAgencia = "
							UPDATE agencias
							SET 
								id_negociador = NULL,
								fecha_negociacion = NULL
							WHERE id_agencia = {$id_agencia}
							LIMIT 1
						";

						if (!mysqli_query($conn, $sqlAgencia)) {
							throw new Exception('Error al limpiar agencia');
						}

						// 2️⃣ Limpia negociador en reservaciones
						$sqlReservaciones = "
							UPDATE reservaciones
							SET 
								id_usuario_negocio = NULL
							WHERE id_agencia = {$id_agencia}
						";

						if (!mysqli_query($conn, $sqlReservaciones)) {
							throw new Exception('Error al limpiar reservaciones');
						}

						mysqli_commit($conn);
						$this->registrar_historial($id_agencia, 'Negociacion');
						return true;

					} catch (Exception $e) {
						mysqli_rollback($conn);
						return false;
					}
				}
					//funcion para obtener la venta toal de la agencia
			public function obtener_monto_agencia_2025($id_agencia)
				{

					$sql = "
						SELECT SUM(total_general_publico) AS total
						FROM reservaciones
						WHERE id_agencia = {$id_agencia}
						AND YEAR(fecha_reservacion) = 2025
						AND estatus = 'cerrada'
					";

					$resultado = mysqli_query(Conectar::con(), $sql);
					$row = mysqli_fetch_assoc($resultado);

					return $row['total'] ?? 0;

				}
				//funcion para obtener la venta toal de la agencia en el año 2026
				public function obtener_monto_agencia_2026($id_agencia)
				{

					$sql = "
						SELECT SUM(total_general_publico) AS total
						FROM reservaciones
						WHERE id_agencia = {$id_agencia}
						AND fecha_reservacion BETWEEN '2026-01-01' AND '2026-12-31'
						AND estatus = 'cerrada'
					";

					$resultado = mysqli_query(Conectar::con(), $sql);
					$row = mysqli_fetch_assoc($resultado);

					return $row['total'] ?? 0;

				}



		public function getNombreUsuario(int $id):string
		{
			$crud=new Crud();
			$resultado=$crud->select("nombre")
			->from("usuarios")
			->where("id_usuario = '{$id}'")
			->execute();

			$lista=$crud->listar($resultado);
			return $lista[0]['nombre']??"";
		}


		/**
		 * Registra un snapshot de la agencia en agencias_historial para auditoría.
		 */
		public function registrar_historial(int $id_agencia, string $tipo = 'Modificacion'): bool
		{
			$conn = Conectar::con();
			$id_usuario_modifico = (int)($_SESSION['identidad'] ?? 0);
			
			$sql = "INSERT INTO agencias_historial (
				id_agencia, id_oficina, nombre, id_agencia_towers, representante_legal, telefono, correo, rfc, direccion, valoracion,
				com_nacional, com_internacional, com_td, com_tc, estatus, com_3, com_6, com_9, com_12, com_grupos,
				convenio, referencia, observaciones, tiene_credito, limite_credito, dia_corte_credito, latitud, longitud, sitio_web,
				com_td_internacional, com_tc_internacional, com_3_internacional, com_6_internacional, com_9_internacional, com_12_internacional, com_grupos_internacional,
				rutas, fecha_creacion, fecha_ultima_mod, id_usuario_capturo, id_usuario_modifico, tipo
			)
			SELECT 
				id_agencia, id_oficina, nombre, id_agencia_towers, representante_legal, telefono, correo, rfc, direccion, valoracion,
				com_nacional, com_internacional, com_td, com_tc, estatus, com_3, com_6, com_9, com_12, com_grupos,
				convenio, referencia, observaciones, tiene_credito, limite_credito, dia_corte_credito, latitud, longitud, sitio_web,
				com_td_internacional, com_tc_internacional, com_3_internacional, com_6_internacional, com_9_internacional, com_12_internacional, com_grupos_internacional,
				rutas, fecha_creacion, NOW(), id_usuario_capturo, {$id_usuario_modifico}, '{$tipo}'
			FROM agencias
			WHERE id_agencia = {$id_agencia}";

			return (bool)mysqli_query($conn, $sql);
		}

		public function obtener_historial(int $id_agencia): array
		{
			$lista = [];
			$sql = "
				SELECT h.*, u.nombre AS nombre_usuario, u2.nombre AS nombre_usuario_modifico
				FROM agencias_historial h
				LEFT JOIN usuarios u ON h.id_usuario_capturo = u.id_usuario
				LEFT JOIN usuarios u2 ON h.id_usuario_modifico = u2.id_usuario
				WHERE h.id_agencia = {$id_agencia}
				ORDER BY h.fecha_ultima_mod DESC, h.id_historial DESC
			";

			if ($resultado = mysqli_query(Conectar::con(), $sql)) {
				while ($row = mysqli_fetch_assoc($resultado)) {
					$lista[] = $row;
				}
				mysqli_free_result($resultado);
			}
			
			return $lista;
		}


		/**
			 * Asigna o actualiza el usuario que "capturó" la agencia.
			 */
			public function asignar_usuario_capturo(int $id_agencia, int $id_usuario): bool
			{
				$conn = Conectar::con();
				$sql = "UPDATE agencias SET id_usuario_capturo = {$id_usuario} WHERE id_agencia = {$id_agencia} LIMIT 1";
				$res = (bool) mysqli_query($conn, $sql);
				if ($res) {
					$this->registrar_historial($id_agencia, 'Modificacion');
				}
				return $res;
			}

		public function __destruct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_agencias);
			unset($this->lista_oficinas);
			unset($this->oficina);
			unset($this->imagen);
		}


	}
?>
