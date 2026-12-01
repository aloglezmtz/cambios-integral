<?php
	declare(strict_types=1);#modo estricto

	#clase Restricciones de EncuestaImacoins
	class Test_Capacitaciones
	{
		#Atributos
		private $lista_preguntas;
		private $total_registros;
		private $obtener;
		private $lista_posiciones;


		public function __construct(){
			$this->total_registros=0;
			$this->obtener=array();
			$this->lista_preguntas=array();
			$this->lista_posiciones=array();

		}


		/**
		*@return String
		*get name section
		*/
		public function getModule(int $id_modulo):string
		{
			$sql="SELECT  titulo FROM micrositios_modulos WHERE id_modulo='{$id_modulo}' LIMIT 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				$row=mysqli_fetch_assoc($resultado);
				mysqli_free_result($resultado);
			}
			return $row['titulo']??"";
		}


		/**
		*@return String
		*get name section
		*/
		public function getSection(int $id_section):string
		{
			$sql="SELECT  titulo FROM micrositios_sections WHERE id_sections='{$id_section}' LIMIT 1 ";
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				$row=mysqli_fetch_assoc($resultado);
				mysqli_free_result($resultado);
			}
			return $row['titulo']??"";
		}



		public function guardar()
		{

			if($_POST['c_respuesta'] && $_POST['c_pregunta'])
			{
						$pregunta=trim((addslashes($_POST['c_pregunta'])));
						$respuesta=trim((addslashes($_POST['c_respuesta'])));

						$num_opciones=$_POST['c_num_opciones'];

						$opciones="";
						for($op=1;$op<=$num_opciones;$op++)
						{
							$opciones.=$_POST['c_opcion'.$op].",";
						}
						$opciones=trim($opciones,",");


						$sql="INSERT into cuestionario_preguntas (id_cuestionario,pregunta,opciones,respuesta)
						values
						('{$_GET['id']}','{$pregunta}','{$opciones}','{$respuesta}')";

                       
                        //echo $sql;exit;
						if(mysqli_query(Conectar::con(),$sql))
						{
							#Incersion correcta
							echo "<script>window.location='../Online/PreguntasCuestionario?id=".$_GET['id']."&Correcto=1';</script>";
						}
						else
						{
							#Insercion Erronea
							echo "<script>window.location='../Online/PreguntasCuestionario?id=".$_GET['id']."&Error=1'; </script>";
						}

			}#TERMINA LA VALIDACION DE LADO SERVIDOR
			else
			{
				#Insercion Erronea
				echo "<script>	window.location='../Online/PreguntasCuestionario?error=1&id=".$_GET['id']."'; </script>";
			}
		}#TERMINA METHODO GUARDAR




		#--------------------------------------------------------------------------------------
		#@PARAM ELIMINAR
		public function eliminar(int $id_pregunto)
		{
			
			
			$sql="DELETE FROM cuestionario_preguntas WHERE id_pregunta='{$id_pregunto}'";
		//	echo $sql;exit;
			if(mysqli_query(Conectar::con(),$sql))
			{
				#Eliminado Correctamente
				echo "<script>window.location='../Online/PreguntasCuestionario?id=".$_GET['id']."'; </script>";
			}
			else{
				#registro ligado a otro
				echo "<script>window.location='../Online/PreguntasCuestionario?id=".$_GET['id']."'; </script>";
			}
		}






		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function listar_todos($id):array
		{
			//echo 'entre';
			$sql="SELECT * FROM cuestionario_preguntas WHERE id_capacitacion='{$id}' ";
           // echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_preguntas[]=$row;
				}
				mysqli_free_result($resultado);
			}
			
			return $this->lista_preguntas;
			
		}

		
		public function agregar_respuestas($id,$usuario):array
		{
			//Revisar si hay resultados
			$sql="SELECT id_resultado FROM resultados_test_capacitaciones WHERE id_capacitacion='{$id}' AND id_usuario='{$usuario}' ";
           // echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $lista_id[]=$row;
				}
				mysqli_free_result($resultado);
              //echo  $lista_id[0]['id_resultado'];exit;
			}

            if($lista_id[0]['id_resultado']!=''){
				
			$sql="SELECT respuesta FROM cuestionario_preguntas WHERE id_capacitacion='{$id}' ";
           // echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $lista_respuestas[]=$row;
				}
				mysqli_free_result($resultado);
			}
			

			$numero_preguntas =count($lista_respuestas);
			$porcenta_respuesta= 100/$numero_preguntas;
            $contador_correcta=0;
			for($i=0;$i<$numero_preguntas;$i++)
			{
			 
			  $respuesta=$_POST['c_respuesta_'.$i];


				if($_POST['c_respuesta_'.$i]==$lista_respuestas[$i]['respuesta'])
			  {
				
				$contador_correcta++;
				# Aqui es que es la respuesta	echo $contador_correcta;
			  }
			   
			}
			$total_resultado= $contador_correcta*$porcenta_respuesta;

				$crud=new Crud();
				$resultados=$crud->update("resultados_test_capacitaciones")
				->set("resultado_total='{$total_resultado}'")
				->where("id_capacitacion='{$id}' AND id_usuario='{$usuario}'")->execute();
				if($resultados)
				{						

					echo "<script>
							window.location='./CapacitacionesTest?id=".$_GET["id"]."&user=".$usuario."&Correcto=1'
						  </script>
					     ";
				}
				else
				{
					echo "
					<script>
						window.location='./CapacitacionesTest?id=".$_GET["id"]."&user=".$usuario."&errror=3'
					</script>
					";
				}
			}else{

				$sql="SELECT respuesta FROM cuestionario_preguntas WHERE id_capacitacion='{$id}' ";
				// echo $sql;exit;
				 if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
				 {
					 while($row=mysqli_fetch_assoc($resultado))
					 {
					   $lista_respuestas[]=$row;
					 }
					 mysqli_free_result($resultado);
				 }
				 
	 
				 $numero_preguntas =count($lista_respuestas);
				 $porcenta_respuesta= 100/$numero_preguntas;
				 $contador_correcta=0;
				 for($i=0;$i<$numero_preguntas;$i++)
				 {
				  
				   $respuesta=$_POST['c_respuesta_'.$i];
	 
	 
					 if($_POST['c_respuesta_'.$i]==$lista_respuestas[$i]['respuesta'])
				   {
					 
					 $contador_correcta++;
					 # Aqui es que es la respuesta	echo $contador_correcta;
				   }
					
				 }
				 $total_resultado= $contador_correcta*$porcenta_respuesta;



	
				$sql="INSERT into resultados_test_capacitaciones (id_capacitacion,resultado_total,id_usuario)
				values	('{$_GET['id']}','{$total_resultado}','{$usuario}')";
				  
				  //echo 'Tu porcentaje es: '. $total_resultado;
				// echo '<br>'. $sql;exit;

			  if(mysqli_query(Conectar::con(),$sql))
				{
					#Incersion correcta
					echo "<script>window.location='../CapacitacionesTest?id=".$_GET['id']."&user=".$usuario."&Correcto=1';</script>";
				}
				else
				{
					#Insercion Erronea
					echo "<script>window.location='../CapacitacionesTest?id=".$_GET['id']."&user=".$usuario."&Error=1'; </script>";
				}


			}



			  //echo 'entre';
			
		
		}







		/**
		*@return Array
		*/
		public function obtener_registro_cuestionario(int $id):array
		{
			//echo 'entre a funcion';exit;
			$crud=new Crud();
			$resultado=$crud->select("*")->from("cuestionario_preguntas")->where(" id_pregunta='{$id}' ")->execute();
			if($resultado)
			{
				$lista=$crud->listar($resultado);			
			}
			return $lista;
		}
/**
		*@return Array
		*/
		public function obtener_registro_resultado(int $id, $usuario):array
		{
			//echo 'entre a funcion';exit;
			$crud=new Crud();
			$resultado=$crud->select("*")
			->from("resultados_test_capacitaciones")
			->where(" id_capacitacion='{$id}' AND id_usuario='{$usuario}'")
			->execute();
			
			if($resultado)
			{
				$lista=$crud->listar($resultado);			
			}
			return $lista;
		}
/**
		*@return Array
		*/
		public function obtener_usuario_certificado(int $usuario):array
		{
			//echo 'entre a funcion';exit;
			$crud=new Crud();
			$resultado=$crud->select("*")
			->from("agencias")
			->where("id_agencia='{$usuario}'")
			->execute();
			
			if($resultado)
			{
				$lista=$crud->listar($resultado);			
			}
			return $lista;
		}
        /** 
        *@return Array
		*/
		public function obtener_nombre_capacitacion(int $id):array
		{
			//echo 'entre a funcion';exit;
			$crud=new Crud();
			$resultado=$crud->select("*")
			->from("capacitaciones")
			->where("id_capacitacion='{$id}'")
			->execute();
			
			if($resultado)
			{
				$lista=$crud->listar($resultado);			
			}
			return $lista;
		}
		 /** 
        *@return Array
		*/
		public function obtener_calificacion(int $id,$usuario):array
		{
			//echo 'entre a funcion';exit;
			$crud=new Crud();
			$resultado=$crud->select("*")
			->from("resultados_test_capacitaciones")
			->where("id_capacitacion='{$id}' AND id_usuario='{$usuario}'")
			->execute();
			
			if($resultado)
			{
				$lista=$crud->listar($resultado);			
			}
			return $lista;
		}


				/**
		* @return location
		*/
		public function modificar(int $id)
		{
			if($_POST['c_pregunta']!="" && $_POST['c_respuesta']!="")
			{			
				$pregunta=trim((addslashes($_POST['c_pregunta'])));
				$respuesta=trim((addslashes($_POST['c_respuesta'])));
				$num_opciones=$_POST['c_num_opciones'];
				$opciones="";
				for($op=1;$op<=$num_opciones;$op++)
				{
					$opciones.=$_POST['c_opcion'.$op].",";
				}
				$opciones=trim($opciones,",");

				$crud=new Crud();
				$resultado=$crud->update("cuestionario_preguntas")
				->set("pregunta='{$pregunta}'","opciones='{$opciones}'","respuesta='{$respuesta}'")
				->where("id_pregunta='{$id}'")->execute();
				if($resultado)
				{						

					echo "<script>
							window.location='./PreguntasCuestionario?id=".$_GET["id"]."#mytable'
						 </script>
					";
				}
				else
				{
					echo "
					<script>
						window.location='./PreguntasCuestionario?id=".$_GET["id"]."#mytable'
					</script>
					";
				}
			}
			else#No cumple los Campos
			{
				echo "
				<script>
					window.location='./PreguntasCuestionario?id=".$_GET["id"]."#mytable'
				</script>
				";
			}

		}


		#@PARAM METHODO LISTAR TODOS LOS REGISTROS
		public function obtener_tabla_posiciones():array
		{
			//echo 'entre';
			$sql="SELECT SUM(resultado_total) as puntos_acumulados,id_usuario FROM resultados_test_capacitaciones GROUP BY id_usuario ORDER BY puntos_acumulados DESC ";
             //echo $sql;exit;
			if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
			{
				while($row=mysqli_fetch_assoc($resultado))
				{
				  $this->lista_posiciones[]=$row;
				}
				mysqli_free_result($resultado);
			}
			
			return $this->lista_posiciones;
			
		}


		public function __destruct()
		{
			unset($this->total_registros);
			unset($this->obtener);
			unset($this->lista_preguntas);
		    unset($this->lista_posiciones);
		
		}











	}//FIN DE LA CLASE


?>
