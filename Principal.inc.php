<?php
	declare(strict_types=1);


	class Principio
	{
		private $num_notificaciones;
		private $total_usuarios;
		private $total_oficinas;
		private $lista_notificaciones;
		private $info_solicitud;
		private $gerente;
		private $area;
		private $lista_sol_gastos;
		private $solicitud;
		private $reservas_tl;
		private $empleados;
		private $empleado;
		private $lista_solicitudes_sin_pago;


		public function __construct()
		{
			 $this->num_notificaciones=0;
			 $this->total_usuarios=0;
			 $this->total_oficinas=0;
			 $this->lista_notificaciones=array();
			 $this->lista_solicitudes_sin_pago=array();
			 $this->info_solicitud=array();
			 $this->gerente="";
			 $this->area="";
			 $this->lista_sol_gastos=array();
			 $this->solicitud=array();
			 $this->empleados=array();
			 $this->reservas_tl=array();
		}

		/**
		*@return Array
		*/
		public function get_reservas_en_tl(int $id_empleado=null)
		{
			/*$sql="SELECT	reservaciones.id_reservacion FROM
				reservacionesINNER JOIN confirmaciones_tiempos_limites ON confirmaciones_tiempos_limites.id_reservacion=reservaciones.id_reservacion
				WHERE
				reservaciones.id_empleado = '{$_SESSION["ses_empleado"]}'
				AND reservaciones.estatus='pendiente'
				AND confirmaciones_tiempos_limites.tipo='Hotel'
				AND	confirmaciones_tiempos_limites.tiempo_limite_agencia=date_format(NOW(), '%Y-%m-%d')
				GROUP BY reservaciones.id_reservacion
			";*/
			$sql="SELECT
				count(*) as cuantos
				FROM
				reservaciones
				INNER JOIN confirmaciones_tiempos_limites ON
				confirmaciones_tiempos_limites.id_reservacion=reservaciones.id_reservacion
				WHERE
				reservaciones.id_empleado = '{$id_empleado}'
				AND reservaciones.estatus='pendiente'
				AND confirmaciones_tiempos_limites.tipo='Hotel'
				AND	confirmaciones_tiempos_limites.tiempo_limite_agencia=date_format(NOW(), '%Y-%m-%d')				
			";			
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
					$row=mysqli_fetch_assoc($resultado);
					mysqli_free_result($resultado);
			}
			return $row['cuantos']??0;
		}

		/**
		*@return Array
		*/
		public function empleados_festejados($mes)
		{
					$id_oficina=$_SESSION['ses_oficina']!=""?$_SESSION['ses_oficina']:1;
					$sql="SELECT
								id_empleado,
								sexo,
								nombre,
								id_oficina,
								correo,
								fecha_nacimiento
								FROM empleados
								WHERE date_format(fecha_nacimiento, '%m') = '{$mes}' AND id_oficina='{$id_oficina}' AND estatus='1'  ";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
							while($row=mysqli_fetch_assoc($resultado))
							{
								$this->empleados[]=$row;
							}
							mysqli_free_result($resultado);
					}
					return $this->empleados;
		}

		/**
		*@return Array
		*/
		public function empleados_aniversarios()
		{
					$id_oficina=$_SESSION['ses_oficina']!=""?$_SESSION['ses_oficina']:1;
					$sql="SELECT
								id_empleado,
								sexo,
								nombre,
								id_oficina,
								correo,
								fecha_ingreso
								FROM empleados
								WHERE id_oficina='{$id_oficina}' AND estatus='1' ORDER BY fecha_ingreso DESC   ";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
							while($row=mysqli_fetch_assoc($resultado))
							{
								$this->empleados[]=$row;
							}
							mysqli_free_result($resultado);
					}
					return $this->empleados;
		}

		/**
		*@return String
		*/
		public function foto_empleado(int $id_empleado)
		{
				$img="";
				$sql="SELECT ruta FROM imagenes_empleados WHERE id_empleado='{$id_empleado}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
						$row=mysqli_fetch_assoc($resultado);
						mysqli_free_result($resultado);
						$img=$row['ruta'];
				}
				return $img;
		}



		/**
		*@return Int
		*/
		public function total_usuarios()
		{
			$sql="SELECT count(*) as cuantos FROM usuarios ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_usuarios=(int)$row['cuantos'];
				mysqli_free_result($resultado);
				return $this->total_usuarios;
			}
			else{
				return 0;
			}
		}



		/**
		*@return Int
		*/
		public function total_oficinas()
		{
			$sql="SELECT count(*) as cuantos FROM oficinas WHERE estatus='1' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->total_oficinas=(int)$row['cuantos'];
				mysqli_free_result($resultado);
				return $this->total_oficinas;
			}
			else
			{
				return 0;
			}
		}




		/**
		*@return Int
		*/
		public function verificar_alertas_prestamos(int $id_empleado):int
		{
			if($_SESSION['ses_puesto']=="Gerente")
			{
				if($_SESSION['ses_area']==9)
				{
					$sql="SELECT count(*) as cuantos FROM solicitudes_de_prestamo WHERE
					(
						estatus_solicitud='Revisar'
						and aprovacion_gerente='0'
						and id_oficina='{$_SESSION['ses_oficina']}'
					)
					OR
				    (
					  id_area = '{$_SESSION['ses_area']}'
					  AND	estatus_solicitud = 'Revisar'
					  AND id_oficina = '{$_SESSION['ses_oficina']}'
					  AND id_empleado='{$_SESSION['ses_empleado']}'
					  AND estatus_empleado='0'
					 )
					";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_assoc($resultado);
						 $this->num_notificaciones=(int)$row['cuantos'];
						 mysqli_free_result($resultado);
					}
					else{
						 $this->num_notificaciones=0;
					}
				}
				else
				{
					#GERENTE_AREA
					$sql="SELECT count(*) as cuantos FROM solicitudes_de_prestamo WHERE
					(
						id_area = '{$_SESSION['ses_area']}'
						AND	estatus_solicitud = 'Revisar'
						AND aprovacion_jefe_area = '0'
						AND id_oficina = '{$_SESSION['ses_oficina']}'
					)
				  OR
				  (
					  id_area = '{$_SESSION['ses_area']}'
					  AND	estatus_solicitud = 'Revisar'
					  AND id_oficina = '{$_SESSION['ses_oficina']}'
					  AND id_empleado='{$_SESSION['ses_empleado']}'
					  AND estatus_empleado='0'
					)
					";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_assoc($resultado);
						 $this->num_notificaciones=(int)$row['cuantos'];
					}
					else{
						 $this->num_notificaciones=0;
					}
				}
			}
			else
			{
				#EMPLEADO
				$sql="SELECT count(*) as cuantos
				FROM solicitudes_de_prestamo WHERE id_empleado='{$_SESSION['ses_empleado']}'
				AND ( estatus_solicitud = 'Revisar' OR  estatus_solicitud = 'Aceptada' )
				AND id_oficina='{$_SESSION['ses_oficina']}'
				AND estatus_empleado='0' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					 $this->num_notificaciones=(int)$row['cuantos'];
				}
				else
				{
					 $this->num_notificaciones=0;
				}
			}
			return  $this->num_notificaciones;
		}


		/**
		*@return Array
		*/
		public function listar_todas_las_solicitudes_a_revisar(int $id_empleado,int $id_area):array
		{
			if($_SESSION['ses_puesto']=="Gerente")
			{
				if($_SESSION['ses_area']==9)
				{
					#Gerente General
					$sql="SELECT
						solicitudes_de_prestamo.*,empleados.nombre
					FROM
						solicitudes_de_prestamo
					INNER JOIN
					 empleados
					ON
					 solicitudes_de_prestamo.id_empleado=empleados.id_empleado
					WHERE
						(
							solicitudes_de_prestamo.estatus_solicitud = 'Revisar'
							AND solicitudes_de_prestamo.aprovacion_gerente = '0'
							AND solicitudes_de_prestamo.id_oficina = '{$_SESSION['ses_oficina']}'
						)
						OR
						(
							solicitudes_de_prestamo.id_area = '{$id_area}'
							AND solicitudes_de_prestamo.estatus_solicitud = 'Revisar'
							AND solicitudes_de_prestamo.id_empleado='{$id_empleado}'
							AND solicitudes_de_prestamo.estatus_empleado='0'
							AND solicitudes_de_prestamo.id_oficina = '{$_SESSION['ses_oficina']}'
						)

					";
					//echo $sql;
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
				}
				else
				{
					#Gerente de Area
					$sql="SELECT
						solicitudes_de_prestamo.*,empleados.nombre
					FROM
						solicitudes_de_prestamo
					INNER JOIN
					 empleados
					ON
					 solicitudes_de_prestamo.id_empleado=empleados.id_empleado
					WHERE
					(
						solicitudes_de_prestamo.id_area = '{$id_area}'
						AND solicitudes_de_prestamo.id_empleado <> '{$id_empleado}'
						AND solicitudes_de_prestamo.estatus_solicitud = 'Revisar'
						AND solicitudes_de_prestamo.id_oficina = '{$_SESSION['ses_oficina']}'
				    )
					OR
					(
						solicitudes_de_prestamo.id_area = '{$id_area}'
						AND solicitudes_de_prestamo.estatus_solicitud = 'Revisar'
						AND solicitudes_de_prestamo.id_empleado='{$id_empleado}'
						AND solicitudes_de_prestamo.estatus_empleado='0'
						AND solicitudes_de_prestamo.id_oficina = '{$_SESSION['ses_oficina']}'
					)
					";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
				}
			}
			else
			{
				#EMPLEADO
					$sql="SELECT
						solicitudes_de_prestamo.*, empleados.nombre
					FROM
						solicitudes_de_prestamo
					INNER JOIN empleados ON solicitudes_de_prestamo.id_empleado = empleados.id_empleado
					WHERE
					solicitudes_de_prestamo.id_empleado = '{$id_empleado}'
					AND solicitudes_de_prestamo.estatus_empleado='0'
					";
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
			}

			return $this->lista_notificaciones;
		}//publi function


		/**
		*@return Location
		*/
		public function aceptar_propuesta(int $id_solicitud,string $rango)
		{
			#si es Jefe
			if($rango=="Jefe")
			{
				$sql="UPDATE solicitudes_de_prestamo set aprovacion_jefe_area='1' WHERE id_solicitud='{$id_solicitud}' ";
			}
			else{
				#es gerente
				$sql="UPDATE solicitudes_de_prestamo set aprovacion_gerente='1' WHERE id_solicitud='{$id_solicitud}' ";
			}

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#verificar si los dos estan ya aceptados
				$sql="SELECT aprovacion_gerente,aprovacion_jefe_area FROM solicitudes_de_prestamo WHERE id_solicitud='{$id_solicitud}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='1' )
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Aceptada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							#solicitud reaccionada
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='1')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							#solicitud reaccionada
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							#solicitud reaccionada
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							#solicitud reaccionada
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else{
						#solicitud reaccionada
						echo "<script>window.location='SolicitarPrestamo';</script>";
					}
				}//validar verificar estatus de ambas


			}
		}



		/**
		*@return Location
		*/
		public function rechazar_propuesta(int $id_solicitud,string $rango)
		{
			#si es Jefe
			if($rango=="Jefe")
			{
				$sql="UPDATE solicitudes_de_prestamo set aprovacion_jefe_area='2' WHERE id_solicitud='{$id_solicitud}' ";
			}
			else{
				#es gerente
				$sql="UPDATE solicitudes_de_prestamo set aprovacion_gerente='2' WHERE id_solicitud='{$id_solicitud}' ";
			}

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$sql="SELECT aprovacion_gerente,aprovacion_jefe_area FROM solicitudes_de_prestamo WHERE id_solicitud='{$id_solicitud}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='1' )
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Aceptada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='1')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_prestamo set estatus_solicitud='Rechazada' WHERE id_solicitud='{$id_solicitud}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPrestamo';</script>";
						}
					}
					else{
						echo "<script>window.location='SolicitarPrestamo';</script>";
					}
				}


			}

		}


		/**
		*@return Location
		*/
		public function eliminar_solicitud_prestamo(int $id_solicitud)
		{
			$sql="UPDATE solicitudes_de_prestamo set estatus_empleado='1' WHERE id_solicitud='{$id_solicitud}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql)){
				echo "<script>window.location='Notificaciones';</script>";
			}
		}


		/**
		*@return Location
		*/
		public function eliminarVistaSol(int $id_solicitud)
		{
			$sql="UPDATE solicitudes_de_gasto set visible_gerente='0' WHERE id_solicitud='{$id_solicitud}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql)){
				echo "<script>window.location='Notificaciones';</script>";
			}
		}



		/**
		*@return Array
		*/
		public function get_solicitud(int $id_solicitud):array
		{
			$this->info_solicitud=array();
			$sql="SELECT solicitudes_de_prestamo.*,empleados.nombre as empleado
			FROM
			solicitudes_de_prestamo
			inner join
			empleados
			on
			solicitudes_de_prestamo.id_empleado=empleados.id_empleado
			WHERE solicitudes_de_prestamo.id_solicitud='{$id_solicitud}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->info_solicitud[]=$row;
			}
			return $this->info_solicitud;
		}


		/**
		*@return String
		*/
		public function get_gerente_general_oficina(int $id_oficina):string
		{

			$sql="SELECT nombre FROM empleados WHERE  id_oficina='{$id_oficina}' and puesto='Gerente' and empleados.id_area='9' and estatus='1' limit 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				mysqli_free_result($resultado);
				$this->gerente=$row['nombre'];
			}
			return $this->gerente;
		}


		/**
		*@return String
		*/
		public function get_gerente_administrativo_oficina(int $id_oficina):string
		{
			$this->gerente="";
			$sql="SELECT nombre FROM empleados WHERE  id_oficina='{$id_oficina}' and puesto='Gerente' and empleados.id_area='8' and estatus='1' limit 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				mysqli_free_result($resultado);
				if($row['nombre']!=""){
					$this->gerente=$row['nombre'];
				}
			}
			return $this->gerente;
		}


		/**
		*@return Int
		*/
		public function verificar_solicitudes_gasto(int $id_empleado):int
		{
			if($_SESSION['ses_puesto']=="Gerente" && ($_SESSION['rol']=='8' || $_SESSION['rol']=='1' || $_SESSION['rol']=='2' ) )
			{
				#gerente
					$sql="SELECT COUNT(*) AS cuantos
					FROM solicitudes_de_gasto
					WHERE
					estatus <> '2' AND estatus_pagos='0'
					AND estatus_gastos_identificados='0'
					AND id_oficina='{$_SESSION['ses_oficina']}'
					AND visible_gerente='1'
					";
			}
			else{
				#empleado solicitante
					$sql="SELECT COUNT(*) AS cuantos
					FROM solicitudes_de_gasto
					WHERE id_empleado='{$id_empleado}'
					AND estatus='0'";
			}
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				return (int)$row['cuantos']??0;
			}
		}


		/**
		*@return Array
		*/
		public function listar_solicitudes_gasto_solicitadas(int $id_empleado)
		{
			if($_SESSION['ses_puesto']=="Gerente" && ($_SESSION['rol']=='8' || $_SESSION['rol']=='1' || $_SESSION['rol']=='2' ) )
			{
				$sql="SELECT * FROM solicitudes_de_gasto WHERE estatus<>'2'  AND id_oficina='{$_SESSION['ses_oficina']}' AND visible_gerente='1' ORDER BY fecha_solicitud DESC LIMIT 50 ";
			}
			else{
					$sql="SELECT * FROM solicitudes_de_gasto WHERE id_empleado='{$id_empleado}' AND estatus_empleado='0' ORDER BY fecha_solicitud DESC LIMIT 50";
			}

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$this->lista_sol_gastos[]=$row;
					}
					mysqli_free_result($resultado);
			}
			return $this->lista_sol_gastos??array();
		}

		/**
		*@return INT
		*/
		public function verificar_alertas_permisos(int $id_empleado):int
		{
			//echo  $_SESSION['ses_area'];exit;
			if($_SESSION['ses_puesto']=="Gerente" || $_SESSION['ses_area']==10)
			{
				#gerente
				if($_SESSION['ses_area']==9 || $_SESSION['ses_area']==10)
				{
					#GERENTE GENERAL
					$sql="SELECT count(*) as cuantos FROM solicitudes_de_permisos WHERE					
						estatus_solicitud='Revisar'						
						and id_oficina='{$_SESSION['ses_oficina']}'										
					";
					/*
					OR
				    (
					  id_area = '{$_SESSION['ses_area']}'
					  AND	estatus_solicitud = 'Revisar'
					  AND id_oficina = '{$_SESSION['ses_oficina']}'
					  AND id_empleado='{$_SESSION['ses_empleado']}'
					  AND estatus_empleado='0'
					 )
					*///
					//echo $sql;exit;
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_assoc($resultado);
						 $this->num_notificaciones=(int)$row['cuantos'];
						 mysqli_free_result($resultado);
					}
					else{
						 $this->num_notificaciones=0;
					}
				}
				else
				{
					#GERENTE_AREA
					$sql="SELECT count(*) as cuantos FROM solicitudes_de_permisos WHERE
					(
						id_area='{$_SESSION['ses_area']}'
						and estatus_solicitud='Revisar'
						and aprovacion_jefe_area='0'
						and id_oficina='{$_SESSION['ses_oficina']}'
					)
					OR
				    (
					  id_area = '{$_SESSION['ses_area']}'
					  AND	estatus_solicitud = 'Revisar'
					  AND id_oficina = '{$_SESSION['ses_oficina']}'
					  AND id_empleado='{$_SESSION['ses_empleado']}'
					  AND estatus_empleado='0'
					)
					";
					//echo $sql;exit;
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						$row=mysqli_fetch_assoc($resultado);
						 $this->num_notificaciones=(int)$row['cuantos'];
					}
					else{
						 $this->num_notificaciones=0;
					}
				}
			}
			else
			{
				#EMPLEADO
				$sql="SELECT count(*) as cuantos FROM solicitudes_de_permisos WHERE
				id_empleado='{$_SESSION['ses_empleado']}'
				AND	(estatus_solicitud = 'Revisar' OR estatus_solicitud = 'Revisar' )
				AND id_oficina='{$_SESSION['ses_oficina']}'
				 ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					 $this->num_notificaciones=(int)$row['cuantos'];
				}
				else
				{
					 $this->num_notificaciones=0;
				}
			}
			return  $this->num_notificaciones;
		}//fin funcion de prestamos


		/**
		*@return Array
		*/
		public function listar_todas_las_solicitudes_de_permisos_a_revisar(int $id_empleado,int $id_area):array
		{
			if($_SESSION['ses_puesto']=="Gerente" || $_SESSION['ses_area']==10)
			{
				//echo $_SESSION['ses_area'];
				if($_SESSION['ses_area']==9 || $_SESSION['ses_area']==10)
				{
					//echo "Gerente General";
					$sql="SELECT
						solicitudes_de_permisos.*,empleados.nombre
					FROM
						solicitudes_de_permisos
					INNER JOIN
					 empleados
					ON
					 solicitudes_de_permisos.id_empleado=empleados.id_empleado
					WHERE
					(
						solicitudes_de_permisos.estatus_solicitud = 'Revisar'
						AND solicitudes_de_permisos.aprovacion_gerente = '0'
						AND solicitudes_de_permisos.id_oficina = '{$_SESSION['ses_oficina']}'
					)	
					";
					/**
					 * OR
					(
						solicitudes_de_permisos.id_area = '{$id_area}'
						AND solicitudes_de_permisos.estatus_solicitud = 'Revisar'
						AND solicitudes_de_permisos.id_empleado='{$id_empleado}'
						AND solicitudes_de_permisos.estatus_empleado='0'
						AND solicitudes_de_permisos.id_oficina = '{$_SESSION['ses_oficina']}'
					)
					 */
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
				}
				else
				{
					#Gerente de Area
					$sql="SELECT
						solicitudes_de_permisos.*,empleados.nombre
					FROM
						solicitudes_de_permisos
					INNER JOIN
					 empleados
					ON
					 solicitudes_de_permisos.id_empleado=empleados.id_empleado
					WHERE
					(
						solicitudes_de_permisos.id_area = '{$id_area}'
						AND solicitudes_de_permisos.id_empleado <> '{$id_empleado}'
						AND solicitudes_de_permisos.estatus_solicitud <> 'Rechazada'
						AND solicitudes_de_permisos.id_oficina = '{$_SESSION['ses_oficina']}'
					)
					OR
					(
						solicitudes_de_permisos.id_area = '{$id_area}'
						AND solicitudes_de_permisos.estatus_solicitud <> 'Rechazada'
						AND solicitudes_de_permisos.id_empleado='{$id_empleado}'
						AND solicitudes_de_permisos.estatus_empleado='0'
						AND solicitudes_de_permisos.id_oficina = '{$_SESSION['ses_oficina']}'
					)
						ORDER BY solicitudes_de_permisos.fecha_peticion DESC
					";

					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
				}
			}
			else
			{
				#EMPLEADO
					$sql="SELECT
						solicitudes_de_permisos.*, empleados.nombre
					FROM
						solicitudes_de_permisos
					INNER JOIN empleados ON solicitudes_de_permisos.id_empleado = empleados.id_empleado
					WHERE
					solicitudes_de_permisos.id_empleado = '{$id_empleado}'
					AND solicitudes_de_permisos.estatus_empleado='0';
					";
					//
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_notificaciones[]=$row;
						}
					}
					else
					{
						 $this->lista_notificaciones=array();
					}
			}

			return $this->lista_notificaciones;
		}//publi function


		/**
		*@return String
		*/
		public function get_empleado_sustituto(int $id_empleado):string
		{
			$this->empleado="";
			$sql="SELECT nombre FROM empleados WHERE  id_empleado='{$id_empleado}' limit 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				mysqli_free_result($resultado);
				if($row['nombre']!=""){
					$this->empleado=$row['nombre'];
				}
			}
			return $this->empleado;
		}


		/**
		*@return Location
		*/
		public function aceptar_permiso(int $id_permiso,string $rango)
		{
			#si es Jefe
			if($rango=="Jefe")
			{
				$sql="UPDATE solicitudes_de_permisos set aprovacion_jefe_area='1' WHERE id_permiso='{$id_permiso}' ";
			}
			else{
				$sql="UPDATE solicitudes_de_permisos set aprovacion_gerente='1' WHERE id_permiso='{$id_permiso}' ";
			}

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$sql="SELECT aprovacion_gerente,aprovacion_jefe_area FROM solicitudes_de_permisos WHERE id_permiso='{$id_permiso}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='1' )
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Aceptada' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql))
						{
							#id Empleado
							$idEmpleado=0;
							$sql="SELECT id_empleado,tipo_permiso,num_dias FROM solicitudes_de_permisos WHERE  id_permiso='{$id_permiso}' ";
							$resultado=mysqli_query(Conectar::con(),$sql);
							$row=mysqli_fetch_assoc($resultado);
							$idEmpleado=$row['id_empleado']??0;//id empleado
							$tipoPermiso=$row['tipo_permiso'];//tipo de permiso
							$numDias=$row['num_dias'];//num dias

							if($tipoPermiso=="vacaciones")
							{
								$dias_vacaciones=0;
								$sql="SELECT dias_vacaciones FROM empleados WHERE  id_empleado='{$idEmpleado}' ";
								$resultado=mysqli_query(Conectar::con(),$sql);
								$row=mysqli_fetch_assoc($resultado);
								$dias_vacaciones=$row['dias_vacaciones']??0;

								$dias_vacaciones=$dias_vacaciones-$numDias;
								$sql="UPDATE empleados set dias_vacaciones='{$dias_vacaciones}' WHERE id_empleado='{$idEmpleado}' ";
								$resultado=mysqli_query(Conectar::con(),$sql);//modificar el dia de vacaciones
							}
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='1')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='Notificaciones';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else{
						echo "<script>window.location='SolicitarPermiso';</script>";
					}
				}
			}
		}

		/**
		*@return Location
		*/
		public function eliminar_solicitud_permiso(int $id_permiso)
		{
			$sql="update solicitudes_de_permisos set estatus_empleado='1' WHERE id_permiso='{$id_permiso}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql)){
				#solicitud reaccionada
				echo "<script>window.location='Notificaciones';</script>";
			}
		}

		/**
		*@return Location
		*/
		public function rechazar_permiso(int $id_permiso,string $rango)
		{
			#si es Jefe
			if($rango=="Jefe")
			{
				$sql="UPDATE solicitudes_de_permisos set aprovacion_jefe_area='2' WHERE id_permiso='{$id_permiso}' ";
			}
			else{
				#es gerente
				$sql="UPDATE solicitudes_de_permisos set aprovacion_gerente='2' WHERE id_permiso='{$id_permiso}' ";
			}

			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				#verificar si los dos estan ya aceptados
				$sql="SELECT aprovacion_gerente,aprovacion_jefe_area FROM solicitudes_de_permisos WHERE id_permiso='{$id_permiso}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
					$row=mysqli_fetch_assoc($resultado);
					if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='1' )
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Aceptada',estatus_empleado='1' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' && $row['aprovacion_jefe_area']=='1')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada',estatus_empleado='1' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='1' && $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada',estatus_empleado='1' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else if($row['aprovacion_gerente']=='2' || $row['aprovacion_jefe_area']=='2')
					{
						$sql="UPDATE solicitudes_de_permisos set estatus_solicitud='Rechazada',estatus_empleado='1' WHERE id_permiso='{$id_permiso}' ";
						if($resultado=mysqli_query(Conectar::con(),$sql)){
							echo "<script>window.location='SolicitarPermiso';</script>";
						}
					}
					else{
						echo "<script>window.location='SolicitarPermiso';</script>";
					}
				}
			}
		}


		/**
		*@return Array
		*/
		public function get_permiso(int $id_permiso):array
		{
			$this->info_solicitud=array();
			$sql="SELECT solicitudes_de_permisos.*,
			empleados.nombre as empleado,
			empleados.fecha_ingreso,
			empleados.sueldo_fiscal,
			empleados.sueldo_ejecutivo,
			empleados.sueldo_integrado,
			empleados.id_empleado,
			empleados.id_area,
			empleados.dias_vacaciones
			FROM
			solicitudes_de_permisos
			inner join
			empleados
			on
			solicitudes_de_permisos.id_empleado=empleados.id_empleado
			WHERE solicitudes_de_permisos.id_permiso='{$id_permiso}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->info_solicitud[]=$row;
			}
			return $this->info_solicitud;
		}


		/**
		*@return String
		*/
		public function get_nombre_area(int $id_area):string
		{
			$this->area="";
			$sql="SELECT nombre	FROM areas	WHERE id_area='{$id_area}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->area=$row['nombre'];
			}
			return $this->area;
		}


		/**
		*@return Location
		*/
		public function eliminarSol(int $id_solicitud)
		{
			$sql="UPDATE solicitudes_de_gasto set estatus_empleado='1' WHERE id_solicitud='{$id_solicitud}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql)){
				echo "<script>window.location='Notificaciones';</script>";
			}
		}


		public function get_solicitud_gasto(int $id_solicitud)
		{
				$sql="SELECT * FROM solicitudes_de_gasto WHERE id_solicitud='{$id_solicitud}' ";
				if($resultado=mysqli_query(Conectar::con(),$sql))
				{
						while($row=mysqli_fetch_assoc($resultado))
						{
							$this->solicitud[]=$row;
						}
						mysqli_free_result($resultado);
						return $this->solicitud;
				}
		}


		/**
		*@return Int
		*/
		public function dias_vacaciones_permitidos(int $id_empleado):int
		{
			$sql="SELECT dias_vacaciones FROM empleados WHERE  id_empleado='{$id_empleado}' ";
			$resultado=mysqli_query(Conectar::con(),$sql);
			$row=mysqli_fetch_assoc($resultado);
			return (int)$row['dias_vacaciones']??0;
		}







		/**
		*@return Array
		*/
		public function listar_reservas_por_asignar(int $id_usuario):array
		{
			$lista=array();
			$crud=new Crud();
			$resultado=$crud->select("reservaciones_asignadas.id","reservaciones_asignadas.agente","reservaciones_asignadas.id_reservacion","reservaciones_asignadas.agencia","reservaciones.fecha_limite")
			->from("reservaciones_asignadas")
			->innerjoin("reservaciones","reservaciones.id_reservacion","reservaciones_asignadas.id_reservacion")
			->where("reservaciones_asignadas.id_usuario='{$id_usuario}' ","reservaciones_asignadas.estatus='0' ")
			->order("reservaciones.fecha_limite DESC")
			->execute();
			if($resultado)
			{
				$lista=$crud->listar($resultado);
			}						
			return $lista??array();
		}


		/**
		*@return Array
		*/
		public function buscar_Asignacion(int $id_reservacion)
		{
			$lista=array();
			$crud=new Crud();
			$resultado=$crud->select("count(*) as cuantos")
			->from("reservaciones_asignadas")			
			->where("id_reservacion='{$id_reservacion}' AND estatus <> '2' ")			
			->execute();
			$lista=$crud->listar($resultado);			
			return $lista[0]['cuantos']??0;
		}

		/**
		 * @return Location
		*/
		public function tomar_reserva(int $id,int $id_empleado,int $id_reservacion)
		{
			$crud=new Crud();
			$resultado=$crud->update("reservaciones_asignadas")
			->set("estatus='1' ")
			->where(" id = '{$id}' ")->execute();
			if($resultado)
			{

				$crud=new Crud();
				$resultado=$crud->update("reservaciones")
				->set("id_empleado='{$id_empleado}' ")
				->where(" id_reservacion = '{$id_reservacion}' ")->execute();


				echo "<script> location.href='./Home' </script>";
			}
		}


		/**
		 * @return Location
		 * rechazar la asignacion de reserva
		*/
		public function rechazar_reserva(int $id)
		{
			$crud=new Crud();
			$resultado=$crud->update("reservaciones_asignadas")
			->set("estatus='2' ")
			->where(" id = '{$id}' ")->execute();
			if($resultado)
			{
				echo "<script> location.href='./Home' </script>";
			}
		}



		/**
		 * @return Array
		 * listado de reservas sin tomar - refuse reservation
		*/
		public function listar_reservas_sin_tomar(int $id_oficina)
		{
			$lista=array();
			$crud=new Crud();
			$resultado=$crud->select(
				"reservaciones.id_reservacion",
				"reservaciones.fecha_limite",
				"agencias.nombre as agencia"
			)
			->from("reservaciones")
			->innerjoin("agencias","reservaciones.id_agencia","agencias.id_agencia")
			->innerjoin("reservaciones_asignadas","reservaciones_asignadas.ID_RESERVA","reservaciones.id_reserva")
			->where("reservaciones.id_oficina='{$id_oficina}' ","reservaciones.id_empleado IS NULL","reservaciones.estatus='pendiente' ","reservaciones_asignadas.estatus=2")
			->execute();
			if($resultado)
			{
				$lista=$crud->listar($resultado);
			}						
			return $lista??array();
		}


		/**
		 * @return Location
		 * reservacion robada - reservation stolen
		*/
		public function stolen_reservation(int $id_reservacion,int $id_empleado)
		{
			$crud=new Crud();
			$resultado=$crud->update("reservaciones_asignadas")
			->set("estatus='2' ")
			->where("id_reservacion = '{$id_reservacion}' ")->execute();
			if($resultado)
			{
				//asignar usuario -assign to user
				$crud=new Crud();
				$resultado=$crud->update("reservaciones")
				->set("id_empleado='{$id_empleado}' ")
				->where("id_reservacion = '{$id_reservacion}' ")->execute();
				echo "<script> location.href='./Home' </script>";
			}
		}



		public function asignar_nuevos_dias_de_vacaciones()
		{
			$lista=array();
			$fecha_actual=DATE("m-d");
			$crud=new Crud();
			$resultado=$crud->select("id_empleado,nombre,fecha_ingreso","dias_vacaciones")
			->from("empleados")
			->where("DATE_FORMAT(fecha_ingreso, '%m-%d') = '{$fecha_actual}' ","estatus='1' ")->execute();
			$lista=$crud->listar($resultado);			
			return $lista;
		}



		/**
		*@return Array
		*/
		public function get_empleado(int $id_empleado):array
		{
			$this->empleado=array();
			$sql="SELECT fecha_ingreso FROM empleados WHERE id_empleado='{$id_empleado}' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
				$this->empleado[]=$row;
			}
			return $this->empleado;
		}





		/**
		*@return Array
		*/
		public function listar_solicitudes_sin_pago_relacionado():array
		{
			if($_SESSION['ses_puesto']=="Gerente")
			{
					#Gerente de Area
					$sql="SELECT 
					solicitudes_pago.id_solicitud,
					solicitudes_pago.id_reservacion,
					solicitudes_pago.fecha_solicitud,
					solicitudes_pago.fecha_compromiso,
					reservaciones.id_oficina
					FROM solicitudes_pago 
					INNER JOIN reservaciones ON reservaciones.id_reservacion = solicitudes_pago.id_reservacion
					WHERE solicitudes_pago.estatus_recepcion='1' 
					AND solicitudes_pago.estatus_admin ='1' 
					AND solicitudes_pago.tipo='Hotel' AND reservaciones.id_oficina='{$_SESSION['ses_oficina']}'
					AND (solicitudes_pago.id_pagos_usados ='' OR solicitudes_pago.id_pagos_usados IS NULL  )
					";
					//echo $sql;
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_solicitudes_sin_pago[]=$row;
						}
					}
					else
					{
						 $this->lista_solicitudes_sin_pago=array();
					}
				}
				else
				{
					#EMPLEADO
					$sql="SELECT 
					solicitudes_pago.id_solicitud,
					solicitudes_pago.id_reservacion,
					solicitudes_pago.fecha_compromiso,
					reservaciones.id_oficina
					FROM solicitudes_pago 
					INNER JOIN reservaciones ON reservaciones.id_reservacion = solicitudes_pago.id_reservacion
					WHERE solicitudes_pago.estatus_recepcion='1' 
					AND solicitudes_pago.estatus_admin ='1' 
					AND solicitudes_pago.tipo='Hotel' AND id_usuario='{$_SESSION['identidad']}'
					AND (solicitudes_pago.id_pagos_usados ='' OR solicitudes_pago.id_pagos_usados IS NULL  ) 
					";
					//
					if($resultado=mysqli_query(Conectar::con(),$sql))
					{
						while($row=mysqli_fetch_assoc($resultado))
						{
						   $this->lista_solicitudes_sin_pago[]=$row;
						}
					}
					else
					{
						 $this->lista_solicitudes_sin_pago=array();
					}
			}

			return $this->lista_solicitudes_sin_pago;
		}//publi function






		/**
		*@return Array
		*/
		public function destinos_tours()
		{		
			$destinos=array();			
			$sql="SELECT id_destino,nombre	FROM destinos WHERE estatus='1' AND aplica_tours='1'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
					while($row=mysqli_fetch_assoc($resultado))
					{
						$destinos[]=$row;
					}
					mysqli_free_result($resultado);
			}
			return $destinos;
		}


		/**
		*@return Array
		*/
		public function getIdDestino(string $nombre)
		{							
			$sql="SELECT id_destino	FROM destinos WHERE nombre='{$nombre}'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);				
			}
			return $row['id_destino']??"";
		}



		/**
		*@return Array
		*/
		public function agencias()
		{		
			$agencias=array();			
			$sql="SELECT id_agencia,nombre	FROM agencias WHERE estatus='1'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $agencias;
		}


		/**
		*@return Array
		*/
		public function listar_presentaciones_tours(int $id_destino)
		{		
			$agencias=array();			
			$sql="SELECT flyer,titulo FROM tours WHERE '2023-04-03' BETWEEN fecha_inicio AND fecha_fin AND regimen='tour' AND id_destino ='{$id_destino}' AND estatus='1' ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
					$agencias[]=$row;
				}
				mysqli_free_result($resultado);
			}
			return $agencias;
		}





		/**
		 * @return Location
		 * reservacion robada - reservation stolen
		*/
		public function pagos_pendientes_agente(int $id_usuario)
		{
			$crud=new Crud();
			$resultado=$crud->select(
				"pagos.id_pago,pagos.id_reservacion,pagos.fecha_deposito,pagos.hora_pago,pagos.deposito_total,pagos.prioridad,pagos.estatus",
				"oficinas.siglas as  oficina"
				)
			->from("pagos")
			->leftjoin("reservaciones","reservaciones.id_reservacion","pagos.id_reservacion")
			->leftjoin("oficinas","oficinas.id_oficina","reservaciones.id_oficina")
			->where("pagos.validado='0' ","pagos.id_usuario='{$id_usuario}' ","pagos.estatus <> '2' ")->execute();
			if($resultado)
			{
				$lista=$crud->listar($resultado);				
			}
			return $lista??array();
		}


		/**
		 * @return Array
		 * reservacion robada - reservation stolen
		*/
		public function solicitudes_pendientes_agente(int $id_usuario)
		{
			$solicitudes=array();
			$crud=new Crud();
			$resultado=$crud->select("solicitudes_pago.id_solicitud,solicitudes_pago.id_reservacion,solicitudes_pago.fecha_solicitud,solicitudes_pago.tipo,solicitudes_pago.cantidad_solicitada,solicitudes_pago.estatus_recepcion,solicitudes_pago.estatus_admin,solicitudes_pago.pagado,solicitudes_pago.enviar_solicitud,solicitudes_pago.id_proveedor,solicitudes_pago.prioridad",
			"oficinas.siglas as  oficina")
			->from("solicitudes_pago")
			->leftjoin("reservaciones","reservaciones.id_reservacion","solicitudes_pago.id_reservacion")
			->leftjoin("oficinas","oficinas.id_oficina","reservaciones.id_oficina")
			->where("solicitudes_pago.enviar_solicitud='1' ","solicitudes_pago.pagado='0' ","solicitudes_pago.id_usuario='{$id_usuario}' ","solicitudes_pago.estatus_admin <> '2' ")
			->execute();
			if($resultado){
				$solicitudes=$crud->listar($resultado);				
			}
			return $solicitudes??array();
		}


		/**
		 * @return Array
		 * reservacion robada - reservation stolen
		*/
		public function solicitudes_pendientes_firma(int $id_usuario)
		{
			$solicitudes=array();	
			$crud=new Crud();
			$resultado=$crud->select(
			"solicitudes_pago.id_solicitud,solicitudes_pago.id_reservacion,solicitudes_pago.fecha_solicitud,solicitudes_pago.tipo,cantidad_solicitada,solicitudes_pago.estatus_recepcion,solicitudes_pago.estatus_admin,pagado,enviar_solicitud,solicitudes_pago.id_proveedor,solicitudes_pago.prioridad",
			"oficinas.siglas as  oficina")
			->from("solicitudes_pago")
			->leftjoin("reservaciones","reservaciones.id_reservacion","solicitudes_pago.id_reservacion")
			->leftjoin("oficinas","oficinas.id_oficina","reservaciones.id_oficina")
			->where("solicitudes_pago.enviar_solicitud='0' ","solicitudes_pago.estatus_admin='0' ","solicitudes_pago.id_usuario='{$id_usuario}' ","solicitudes_pago.solicitan_autorizacion=1","solicitudes_pago.solicitud_autorizada=0")//"estatus_admin <> '2' ",
			->execute();
			if($resultado){
				$solicitudes=$crud->listar($resultado);				
			}
			return $solicitudes??array();
		}





		public function __destruct()
		{
			unset($this->lista_sol_gastos);
			unset($this->area);
			unset($this->info_solicitud);
			unset($this->empleado);
			unset($this->lista_notificaciones);
			unset($this->solicitud);
		}

}//fin de clase


?>
