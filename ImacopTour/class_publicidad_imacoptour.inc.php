<?php 
 class PublicidadImacopTour
 {
	public function obtener_modulos_publicidad()
	{
		$crud = new Crud;
		$resultado = $crud 
		->select("id","modulo")
		->from("modulos_publicidad_imacoptour")
		->where("estatus='1'")
		->execute();
		return $crud ->listar($resultado);
	}

	public function guardar()
	{
		$titulo = $_POST['c_titulo'] ?? '';
		$id_modulo = $_POST['c_tipo'] ?? '';
		$subcategoria = $_POST['c_subcategoria'] ?? '';
		$fecha_inicio = $_POST['c_fecha_inicio'] ?? '';
		$fecha_fin = $_POST['c_fecha_fin'] ?? '';
		$imagen= $_FILES['c_imagen'];

		$array_documentos = [];
		if (isset($_FILES['c_imagen']) && $_FILES['c_imagen']['error'] === UPLOAD_ERR_OK) {
			$array_documentos[] = "c_imagen";
		} 

		if (isset($_FILES['c_imagen2']) && $_FILES['c_imagen2']['error'] === UPLOAD_ERR_OK) {
			$array_documentos[] = "c_imagen2";
		} 

		if (isset($_FILES['c_imagen3']) && $_FILES['c_imagen3']['error'] === UPLOAD_ERR_OK) {
			$array_documentos[] = "c_imagen3";
		} 

		if (isset($_FILES['c_imagen4']) && $_FILES['c_imagen4']['error'] === UPLOAD_ERR_OK) {
			$array_documentos[] = "c_imagen4";
		} 

		$ruta="../../Upload/ImacopTour/Publicidad/";
		$rutaSave="Upload/ImacopTour/Publicidad/";

		if(!file_exists($ruta))
		{
			mkdir($ruta, 0777, true);
		}
		$array_documentos_guardados = 
		[
			"ruta_imagen" => "",
			"ruta_itinerario" => "",
			"ruta_documento_informativo" => "",
			"ruta_imagen_agencia" => ""
		];
		
		foreach($array_documentos as $documento)
		{
			$imagen= $_FILES[$documento];
			$ruta_bd="";
			$nombre_imagen="";
			$renombre="";
			$tamano_max_permitido = (1024*300)*10; //1 mb o 3000kb
			#Generar ramdom para el nombre
			$numerodado="";
			for($cont=1;$cont<=19;$cont++){$numerodado.=rand(1,9);}

			$nombre_imagen=$imagen['name'];#obtener nombre de la imagen
			$tipo_archivo=$imagen['type'];#obtener el tipo de archivo
			$tam_archivo=$imagen['size'];#obtener el tamaño del archivo
			$error_archivo=$imagen['error'];
			$archivo_temporal=$imagen['tmp_name'];

			
			#verificar qeu sean del tipo Imagen
			if (
				$tipo_archivo != "image/jpeg" &&
				$tipo_archivo != "image/png" &&
				$tipo_archivo != "image/gif" &&
				$tipo_archivo != "image/bmp" &&
				$tipo_archivo != "application/pdf"
			) 
			{return 0;}


			#validar que no exeda el tamaño limite
			if($tam_archivo>$tamano_max_permitido){	return 0;	}
			#si contiene un error de servidor
			if($error_archivo!=0){return 0;	}

			$renombre=$numerodado."_".date("Y_m_d_i_s")."_".Helper::obtener_extension_image($nombre_imagen);#generar nombre irrepetible
			#Rutas Absolutas
			$ruta_upload=$ruta.$renombre;#ruta renombrada para subir el archivo
			$ruta_bd=$rutaSave.$renombre;#ruta renombrada para guardar en bd
			//echo $ruta_upload;exit;
			if(move_uploaded_file($imagen['tmp_name'],$ruta_upload))
			{
				switch($documento)
				{
					case "c_imagen":
						$array_documentos_guardados["ruta_imagen"] = $ruta_bd;
					break;
					case "c_imagen2":
						$array_documentos_guardados["ruta_itinerario"] = $ruta_bd;
					break;
					case "c_imagen3":
						$array_documentos_guardados["ruta_documento_informativo"] = $ruta_bd;
					break;
					case "c_imagen4":
						$array_documentos_guardados["ruta_imagen_agencia"] = $ruta_bd;
					break;
				}
			}
		}
		
	

	
			// Este es solo para confirmar que la submodulo sea del mismo modulo y no se inyecte submodulo de otro modulo.
			$crud = new Crud;
			$resultado = $crud
			->select("count(*) as cuantos")
			->from("submodulo_publicidad_imacoptour")
			->where("id='{$subcategoria}'","id_modulo='{$id_modulo}'")
			->execute();
			$resultado = $crud ->listar($resultado);
			$existencia_submodulo_correcto = $resultado[0]['cuantos'];
			if($existencia_submodulo_correcto == 0)
			{
				$subcategoria = "NULL";
			}

			$crud=new Crud();
			$resultado=$crud->insert("publicidad_imacoptour")
			->columns("titulo","ruta_imagen","ruta_itinerario","ruta_documento_informativo","ruta_imagen_agencia","id_modulo","fecha_inicio","fecha_fin","id_submodulo")
			->values("'{$titulo}'","'{$array_documentos_guardados["ruta_imagen"]}'","'{$array_documentos_guardados["ruta_itinerario"]}'","'{$array_documentos_guardados["ruta_documento_informativo"]}'","'{$array_documentos_guardados["ruta_imagen_agencia"]}'","'{$id_modulo}'","'{$fecha_inicio}'","'{$fecha_fin}'","{$subcategoria}")
			->execute();


			
	
		if ($resultado) {

			echo "<script>
					alert('Registro guardado correctamente');
					window.location='https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Correcto=1';
				</script>";

		} else {

			echo "<script>
					alert('Error al guardar en la base de datos');
					history.back();
				</script>";
		}
	}

	public function listar_todos(string $opcion = 'Todos', string $titulo = '', string $tipo = '', $offset = null, $limit = null): array
	{
		$crud = new Crud();

		$crud->select("publicidad_imacoptour.*","submodulo_publicidad_imacoptour.nombre AS submodulo")
			->from("publicidad_imacoptour")
			->leftjoin("submodulo_publicidad_imacoptour","submodulo_publicidad_imacoptour.id","publicidad_imacoptour.id_submodulo");

		$where = [];
		if ($opcion === 'Titulo' && $titulo !== '') {
			$where[] = "publicidad_imacoptour.titulo LIKE '%{$titulo}%'";
		} elseif ($opcion === 'Tipo' && $tipo !== '') {
			$where[] = "publicidad_imacoptour.id_modulo = '{$tipo}'";
		} elseif ($opcion === 'Todos') {
			if ($titulo !== '') {
				$where[] = "publicidad_imacoptour.titulo LIKE '%{$titulo}%'";
			}
			if ($tipo !== '') {
				$where[] = "publicidad_imacoptour.id_modulo = '{$tipo}'";
			}
		}

		if (!empty($where)) {
			$crud->where(implode(" AND ", $where));
		}

		$crud->order("id_publicidad DESC");

		if ($offset !== null && $limit !== null) {
			$crud->limit((int)$offset, (int)$limit);
		}

		$resultado = $crud->execute();
		return $crud->listar($resultado);
	}

	public function contar_todos(string $opcion = 'Todos', string $titulo = '', string $tipo = ''): int
	{
		$crud = new Crud();

		$crud->select("COUNT(*) as total")
			->from("publicidad_imacoptour");

		$where = [];
		if ($opcion === 'Titulo' && $titulo !== '') {
			$where[] = "publicidad_imacoptour.titulo LIKE '%{$titulo}%'";
		} elseif ($opcion === 'Tipo' && $tipo !== '') {
			$where[] = "publicidad_imacoptour.id_modulo = '{$tipo}'";
		} elseif ($opcion === 'Todos') {
			if ($titulo !== '') {
				$where[] = "publicidad_imacoptour.titulo LIKE '%{$titulo}%'";
			}
			if ($tipo !== '') {
				$where[] = "publicidad_imacoptour.id_modulo = '{$tipo}'";
			}
		}

		if (!empty($where)) {
			$crud->where(implode(" AND ", $where));
		}

		$resultado = $crud->execute();
		$lista = $crud->listar($resultado);
		return (int)($lista[0]['total'] ?? 0);
	}


	public function obtener_modulo($id_modulo)
	{
		$crud = new Crud;
		$resultado = $crud 
		->select("*")
		->from("modulos_publicidad_imacoptour")
		->where("id = {$id_modulo}")
		->execute();
		return $crud ->listar($resultado);
	}

	public function obtener_submodulos_activos_fetch($id_modulo)
	{
		$crud = new Crud;
		$resultado = $crud 
		->select("*")
		->from("submodulo_publicidad_imacoptour")
		->where("id_modulo = '{$id_modulo}'","estatus_visible = '1'","estatus = '1'")
		->execute();
		return $crud->listar($resultado);
	}


	public function actualizar_documento($id_publicidad, $campo, $file_key)
	{
		if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
			return false;
		}

		$imagen = $_FILES[$file_key];
		$ruta = "../../Upload/ImacopTour/Publicidad/";
		$rutaSave = "Upload/ImacopTour/Publicidad/";

		if(!file_exists($ruta))
		{
			mkdir($ruta, 0777, true);
		}

		$nombre_imagen = $imagen['name'];
		$tipo_archivo = $imagen['type'];
		$tam_archivo = $imagen['size'];
		$error_archivo = $imagen['error'];
		$archivo_temporal = $imagen['tmp_name'];

		$tamano_max_permitido = (1024 * 300) * 20; // 3 MB

		if (
			$tipo_archivo != "image/jpeg" &&
			$tipo_archivo != "image/png" &&
			$tipo_archivo != "image/gif" &&
			$tipo_archivo != "image/bmp" &&
			$tipo_archivo != "application/pdf"
		) {
			return false;
		}

		if ($tam_archivo > $tamano_max_permitido) {
			return false;
		}

		if ($error_archivo != 0) {
			return false;
		}

		$numerodado = "";
		for ($cont = 1; $cont <= 19; $cont++) {
			$numerodado .= rand(1, 9);
		}

		$renombre = $numerodado . "_" . date("Y_m_d_i_s") . "_" . Helper::obtener_extension_image($nombre_imagen);
		$ruta_upload = $ruta . $renombre;
		$ruta_bd = $rutaSave . $renombre;

		if (move_uploaded_file($archivo_temporal, $ruta_upload)) {
			$crud = new Crud();
			$resultado = $crud->update("publicidad_imacoptour")
				->set("{$campo}='{$ruta_bd}'")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();
			return $resultado;
		}

		return false;
	}

	public function eliminar($id_publicidad)
		{
			$crud = new Crud();

			$resultado = $crud->select(
					"ruta_imagen,
					ruta_itinerario,
					ruta_documento_informativo"
				)
				->from("publicidad_imacoptour")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();

			if($resultado)
			{
				$lista = $crud->listar($resultado);

				if(isset($lista[0]))
				{
					// Imagen principal
					if(!empty($lista[0]['ruta_imagen']))
					{
						$archivo = "../../" . $lista[0]['ruta_imagen'];

						if(file_exists($archivo))
						{
							unlink($archivo);
						}
					}

					// Itinerario
					if(!empty($lista[0]['ruta_itinerario']))
					{
						$archivo = "../../" . $lista[0]['ruta_itinerario'];

						if(file_exists($archivo))
						{
							unlink($archivo);
						}
					}

					// Documento informativo
					if(!empty($lista[0]['ruta_documento_informativo']))
					{
						$archivo = "../../" . $lista[0]['ruta_documento_informativo'];

						if(file_exists($archivo))
						{
							unlink($archivo);
						}
					}

					// Documento informativo
					if(!empty($lista[0]['ruta_imagen_agencia']))
					{
						$archivo = "../../" . $lista[0]['ruta_imagen_agencia'];

						if(file_exists($archivo))
						{
							unlink($archivo);
						}
					}
				}
			}

			$crud->delete()
				->from("publicidad_imacoptour")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();

			header("Location: https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Correcto=1");
			exit;
		}

		public function actualizar()
		{
			$id_publicidad = $_POST['id_publicidad_edit'] ?? '';
			$titulo = $_POST['c_titulo'] ?? '';
			$id_modulo = $_POST['c_tipo'] ?? '';
			$subcategoria = $_POST['c_subcategoria'] ?? '';
			$fecha_inicio = $_POST['c_fecha_inicio'] ?? '';
			$fecha_fin = $_POST['c_fecha_fin'] ?? '';

			if($id_publicidad == '') {
				echo "<script>
						alert('ID de publicidad no válido');
						history.back();
					</script>";
				exit;
			}

			// Validar si el submódulo es un ID numérico o debe guardarse como NULL
			$submodulo_val = (is_numeric($subcategoria) && (int)$subcategoria > 0) ? (int)$subcategoria : "NULL";

			$crud = new Crud();
			$resultado = $crud->update("publicidad_imacoptour")
				->set("titulo='{$titulo}', id_modulo='{$id_modulo}', id_submodulo={$submodulo_val}, fecha_inicio='{$fecha_inicio}', fecha_fin='{$fecha_fin}'")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();

			if ($resultado) {
				echo "<script>
						alert('Registro actualizado correctamente');
						window.location='https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Correcto=1';
					</script>";
			} else {
				echo "<script>
						alert('Error al actualizar en la base de datos: " . addslashes(mysqli_error(Conectar::con())) . "');
						history.back();
					</script>";
			}
		}

		public function eliminar_documento($id_publicidad, $campo)
		{
			$valid_campos = [
				'ruta_imagen' => true,
				'ruta_imagen_agencia' => true,
				'ruta_itinerario' => true,
				'ruta_documento_informativo' => true
			];

			if(!isset($valid_campos[$campo])) {
				return false;
			}

			$crud = new Crud();
			$resultado = $crud->select($campo)
				->from("publicidad_imacoptour")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();

			if($resultado)
			{
				$lista = $crud->listar($resultado);
				if(isset($lista[0][$campo]) && !empty($lista[0][$campo]))
				{
					$archivo = "../../" . $lista[0][$campo];
					if(file_exists($archivo))
					{
						unlink($archivo);
					}
				}
			}

			$resultado = $crud->update("publicidad_imacoptour")
				->set("{$campo}=''")
				->where("id_publicidad='{$id_publicidad}'")
				->execute();

			return $resultado;
		}

 }
?>
