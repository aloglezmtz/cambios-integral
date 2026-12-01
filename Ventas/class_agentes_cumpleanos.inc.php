<?php
    declare(strict_types=1);


    class Cumpleanos {

        # Atributos principales
        private $id_cumpleanos;
        private $nombre;
        private $apellido;
        private $fecha_nacimiento;
        private $correo;
        private $telefono;
        private $id_agencia;
        private $id_agente;
        private $observaciones;
        private $estatus;
        private $fecha_registro;

        # Listas
        private $lista_agencias = array();
        private $lista_agentes = array();
        private $lista_cumpleanos = array();

        # Paginado y filtros
        private $param;
        private $bus;
        private $pagina;
        private $total_registros;
        private $obtener;
        private $mes;
        private $fecha_inicio;
        private $fecha_fin;
        
        # Auditoría del registro
        private $id_usuario_registro;
    

          public function __construct()
        {
            $this->total_registros=0;
            $this->obtener=array();
            $this->lista_agencias=array();
            $this->lista_agentes=array();
            $this->lista_cumpleanos=array();
            $this->param=$_GET['param']??"Todos";
            $this->bus=$_GET['bus']??"Todos";
            $this->pagina=$_GET['pagina']??0;
        }

        public function getNombre(): string
        {
            return $this->nombre;
        }

        public function getEdad(): int
        {
            $hoy = new DateTime();
            $nacimiento = new DateTime($this->fecha_nacimiento);
            $edad = $hoy->diff($nacimiento)->y;
            return $edad;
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

		#METODO listar agencias solo de oficina
		public function listar_agencias():array
		{

			$oficinas=$this->oficinas_permitidas();
			$oficinas=explode(",",$oficinas); 	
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
			

			$sql="SELECT nombre,id_agencia from agencias where estatus='1' and id_oficina IN ({$ids_oficinas}) ";
			
			$resultado=mysqli_query(Conectar::con(),$sql);
			while($row=mysqli_fetch_assoc($resultado))
			{
				$this->lista_agencias[]=$row;
			}
			return $this->lista_agencias;
		}
          public function listar_agentes_por_agencia(string $nombre_agencia):array
        {
            $nombre_agencia=mysqli_real_escape_string(Conectar::con(),$nombre_agencia);
            $sql="SELECT agentes.nombre FROM agentes INNER JOIN agencias ON agencias.id_agencia=agentes.id_agencia
                    WHERE agencias.nombre='{$nombre_agencia}' AND agentes.estatus='1' ORDER BY agentes.nombre ASC";
            if($resultado=mysqli_query(Conectar::con(),$sql))
            {
                while($row=mysqli_fetch_assoc($resultado))
                {
                    $this->lista_agentes[]=$row;
                }
                mysqli_free_result($resultado);
            }
            return $this->lista_agentes;
        }

        #agencia
        public function obtener_nombre(int $id_agencia):string
		{
			$sql="SELECT nombre from agencias where id_agencia='{$id_agencia}'  ";
			if($resultado=mysqli_query(Conectar::con(),$sql))
			{
				$row=mysqli_fetch_assoc($resultado);
			}
			return $row['nombre']??"";
		}

        #agente
        public function obtener_nombre_agente(int $id_agente):string
        {
            $sql="SELECT nombre from agentes where id_agente='{$id_agente}'  ";
            if($resultado=mysqli_query(Conectar::con(),$sql))
            {
                $row=mysqli_fetch_assoc($resultado);
            }
            return $row['nombre']??"";
        }




        #----------------------------------------------------------
        #guardar
        public function guardar(int  $pagina, string $buscar, string $parametro)
        {
            if (!empty($_POST['c_nombre']) && !empty($_POST['c_fecha_nacimiento'])) 
            {
                $this->nombre = Conectar::limpiar_nombre_propio($_POST['c_nombre']);
                $this->apellido = Conectar::limpiar_nombre_propio($_POST['c_apellido'] ?? '');
                $this->fecha_nacimiento = Conectar::limpiar_cadena($_POST['c_fecha_nacimiento']);
                $this->correo = Conectar::limpiar_cadena($_POST['c_correo'] ?? '');
                $this->telefono = Conectar::limpiar_cadena($_POST['c_telefono'] ?? '');
                $this->estatus = Conectar::limpiar_cadena($_POST['c_estatus'] ?? '');
                $this->id_usuario_registro = $_SESSION['identidad'];
            
                #identificar a la agencia
                $agencia_post = $_POST['c_agencia'] ?? '';
                $this->id_agencia = null;
                if ($agencia_post !== '') {
                    $sql_agencia = "SELECT id_agencia FROM agencias WHERE nombre ='" . mysqli_real_escape_string(Conectar::con(), $agencia_post) . "'";
                    $res_agencia = mysqli_query(Conectar::con(), $sql_agencia);
                    if ($row_ag = mysqli_fetch_array($res_agencia)) {
                        $this->id_agencia = (int)$row_ag['id_agencia'];
                    }
                }
                
                #identificar el agente 
                $agente_post = $_POST['c_agente'] ?? '';
                $this->id_agente = null;
                if ($agente_post !== '') {
                    $sql_agente = "SELECT id_agente FROM agentes WHERE nombre ='" . mysqli_real_escape_string(Conectar::con(), $agente_post) . "' AND id_agencia ='{$this->id_agencia}'";
                    $res_agente = mysqli_query(Conectar::con(), $sql_agente);
                    if ($row_age = mysqli_fetch_array($res_agente)) {
                        $this->id_agente = (int)$row_age['id_agente'];
                    }
                }

                $total = 0;
                $sql_duplicado ="SELECT COUNT(*) as cuantos FROM cumpleanos 
                                WHERE nombre ='{$this->nombre}' 
                                AND apellido ='{$this->apellido}'
                                AND fecha_nacimiento ='{$this->fecha_nacimiento}'";
                
                if ($resultado = mysqli_query(Conectar::con(), $sql_duplicado)) {
                    $row = mysqli_fetch_array($resultado);
                    $total = (int)$row['cuantos'] ?? 0;
                }

                if ($total <= 0)
                {
                    $db_agencia = is_null($this->id_agencia) ? "NULL" : "'{$this->id_agencia}'";
                    $db_agente = is_null($this->id_agente) ? "NULL" : "'{$this->id_agente}'";

                    $sql_insert = "INSERT INTO cumpleanos (nombre, apellido, fecha_nacimiento, correo, telefono, id_agencia, id_agente, estatus, id_usuario_registro) 
                                VALUES ('{$this->nombre}', '{$this->apellido}', '{$this->fecha_nacimiento}', '{$this->correo}', '{$this->telefono}', {$db_agencia}, {$db_agente}, '{$this->estatus}', '{$this->id_usuario_registro}')";
                    if (mysqli_query(Conectar::con(), $sql_insert))
                    {
                        # redireccion correcta
                        echo "<script>window.location='../Ventas/AgentesCumpleanos?correcto=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
                        exit;
                    }
                    else
                    {
                        # Redirección con error
                        echo "<script>window.location='../Ventas/AgentesCumpleanos?error=1&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
                        exit;
                    }
                }
                else
                {
                    # Redirección con error de duplicado
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?error=3&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
                    exit;
                }
            }
            else
            {
                # Redirección con error de campos vacíos
                echo "<script>window.location='../Ventas/AgentesCumpleanos?error=2&pagina={$pagina}&bus={$buscar}&param={$parametro}';</script>";
                exit;
            }
        } #termina metodo guardar


        #-------------------------------------
        #@param eliminar
        public function eliminar(int $id)
        {
            $sql_delete = "DELETE FROM cumpleanos WHERE id_cumpleanos='{$id}'";
            if (mysqli_query(Conectar::con(), $sql_delete))
            {
                # eliminado correctamente
                echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina . "&correcto=2&bus=" . $this->bus. "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
            else
            {
                # Error al eliminar
                echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina . "&error=1&bus=" . $this->bus. "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
        } #termina metodo eliminar

        #----------------------------------
        #@param Metodo obtener datos
        public function obtener_registro(int $id):array
        {
            $sql = "SELECT * FROM cumpleanos WHERE id_cumpleanos='{$id}'";
            if($resultado=mysqli_query(Conectar::con(),$sql))
            {
                while($row=mysqli_fetch_assoc($resultado))
                {
                    $this->obtener[] = $row;
                }
                mysqli_free_result($resultado);
            }
            return $this->obtener;
        } #termina metodo obtener_registro


        #----------------------------------
        #@param Metodo modificar
        public function modificar(int $id)
        {
            //validacion
            if (!empty($_POST['c_nombre']) && !empty($_POST['c_fecha_nacimiento'])) {
            
                $nombre = Conectar::limpiar_name_propio($_POST['c_nombre'] ?? '');
                $apellido = Conectar::limpiar_name_propio($_POST['c_apellido'] ?? '');
                $fecha_nacimiento = Conectar::limpiar_name_propio($_POST['c_fecha_nacimiento'] ?? '');
                $correo = Conectar::limpiar_name_propio($_POST['c_correo'] ?? '');
                $telefono = Conectar::limpiar_name_propio($_POST['c_telefono'] ?? '');
                $estatus = Conectar::limpiar_name_propio($_POST['c_estatus'] ?? '');
                $id_usuario_registro = $_SESSION['identidad'];

                #identificar a la agencia
                $agencia_post = $_POST['c_agencia'] ?? '';
                $id_agencia = NULL;
                if ($agencia_post !== '') {
                    $sql_agencia = "SELECT id_agencia FROM agencias WHERE nombre ='" . mysqli_real_escape_string(Conectar::con(), $agencia_post) . "'";
                    $res_agencia = mysqli_query(Conectar::con(), $sql_agencia);
                    if ($row_ag = mysqli_fetch_array($res_agencia)) {
                        $id_agencia = (int)$row_ag['id_agencia'];
                    }
                }
                
                #identificar el agente 
                $agente_post = $_POST['c_agente'] ?? '';
                $id_agente = null;
                if ($agente_post !== '') {
                    $sql_agente = "SELECT id_agente FROM agentes WHERE nombre ='" . mysqli_real_escape_string(Conectar::con(), $agente_post) . "' AND id_agencia ='{$id_agencia}'";
                    $res_agente = mysqli_query(Conectar::con(), $sql_agente);
                    if ($row_age = mysqli_fetch_array($res_agente)) {
                        $id_agente = (int)$row_age['id_agente'];
                    }
                }

                #construir la consulta de actualización
                $db_agencia = is_null($id_agencia) ? "NULL" : "'{$id_agencia}'";
                $db_agente = is_null($id_agente) ? "NULL" : "'{$id_agente}'";
                $sql = "UPDATE cumpleanos SET 
                        id_agencia={$db_agencia},
                        id_agente={$db_agente},
                        nombre='{$nombre}', 
                        apellido='{$apellido}', 
                        fecha_nacimiento='{$fecha_nacimiento}', 
                        correo='{$correo}', 
                        telefono='{$telefono}', 
                        estatus='{$estatus}' 
                    WHERE id_cumpleanos='{$id}'";
                if (mysqli_query(Conectar::con(), $sql)) {
                    echo "<script>window.location='../Ventas/AgentesCumpleanios?pagina={$this->pagina}&correcto=6&bus={$this->bus}&param={$this->param}#mytable';</script>";
                    exit;
                } else {
                    # no cumple con los campos obligatorios
                    echo "<script>window.location='../Ventas/AgentesCumpleanios?error=1&pagina={$this->pagina}&bus={$this->bus}&param={$this->param}#mytable';</script>";
                    exit;
                }
            } else {
                
                # no cumple con los campos obligatorios
                echo "<script>window.location='../Ventas/AgentesCumpleanios?pagina=" . $this->pagina . "&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
        }



        #@param eliminar seleccionados
        public function eliminar_selecciones()
        {
            #validar seleccion de casilla
            $Array_Cumpleanos = $_POST['check_seleccion'] ?? null;

            if (isset($Array_Cumpleanos)) {
                /*implode*/
                $cumpleanos_ids = implode(",", array_map('intval', $Array_Cumpleanos));

                //cambio a la tabla cumpleanos y su id 
                $sql ="DELETE FROM cumpleanos WHERE id_cumpleanos IN ({$cumpleanos_ids})";

                if (mysqli_query(Conectar::con(), $sql)) {
                    # Eliminación correcta
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&correcto=5&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                    exit;
                } else {
                    # Error al eliminar
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&error=2&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                    exit;
                }
            } else {
                # No se seleccionó ningún registro
                echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina . "&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
        }


        #---------------------------------
        # @param metodo activar
        public function activar()
        {
            #validar si seleccionó casilla
            $Array_Cumpleanos = $_POST['check_seleccion'] ?? null;

            if ($Array_Cumpleanos) {
                /* implode*/
                $ids = implode(",", array_map('intval', $Array_Cumpleanos));

                //Actualizar estatus en tabla cumpleanos
                $sql = "UPDATE cumpleanos SET estatus='1' WHERE id_cumpleanos IN ({$ids})";
                
                if (mysqli_query(Conectar::con(), $sql)) {
                    #modificacion exitosa
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&correcto=4&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                
                exit;
                } else {
                    #error al modificar
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                    exit;
                }
            } else {
                #no seleccionó ninguna casilla
                echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina . "&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
        }

        #---------------------------------
        # @param metodo inactivar seleccionados
        public function inactivar()
        {
            #validar si seleccionó casilla
            $Array_Cumpleanos = $_POST['check_seleccion'] ?? null;

            if ($Array_Cumpleanos) {
                /* implode*/
                $ids = implode(",", $Array_Cumpleanos);

                //Actualizar estatus en tabla cumpleanos
                $sql = "UPDATE cumpleanos SET estatus='0' WHERE id_cumpleanos IN ({$ids})";
                
                if (mysqli_query(Conectar::con(), $sql)) {
                    #modificacion exitosa
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&correcto=3&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                
                exit;
                } else {
                    #error al modificar
                    echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina ."&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                    exit;
                }
            } else {
                #no seleccionó ninguna casilla
                echo "<script>window.location='../Ventas/AgentesCumpleanos?pagina=" . $this->pagina . "&error=1&bus=" . $this->bus . "&param=" . $this->param . "#mytable';</script>";
                exit;
            }
        }

        #---------------
        # @param contador para paginado de todos
        public function contar_todos(): int
        {
            // Contar todos los registros en la tabla cumpleanos
            $sql = "SELECT count(*) as cuantos
            FROM cumpleanos
            INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
            INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente";
            
            
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                $row = mysqli_fetch_assoc($resultado);
                $this->total_registros =(int)$row['cuantos'];
            }
            return $this->total_registros ?? 0;
        }

        #-----------------------
        # @param metodo listas los registros 
        public function listar_todos(int $pagina, int $num_reg_x_pag): array{
            //limpiar y evitar dubplicados
            $this->lista_cumpleanos =array();
            //seleccionar los campos de cumpleanños con los nombres de agente y agencia
            $sql = "SELECT 
                        cumpleanos.id_cumpleanos,
                        cumpleanos.nombre,
                        cumpleanos.apellido,
                        cumpleanos.fecha_nacimiento,
                        cumpleanos.correo,
                        cumpleanos.telefono,
                        cumpleanos.estatus,
                        agencias.nombre AS nombre_agencia,
                        agentes.nombre AS nombre_agente
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente
                    ORDER BY cumpleanos.nombre ASC
                    LIMIT {$pagina}, {$num_reg_x_pag}";
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    $this->lista_cumpleanos[] = $row;
                }
                mysqli_free_result($resultado);
            }

            return $this->lista_cumpleanos;
        }

        #--------------------------
        #@contador para paginado
        public function contar_todos_por_nombre(string $nombre): int 
        {
            $nombre = mysqli_real_escape_string(Conectar::con(), $nombre);
            //contamos los cumpleaños en cadena buscada
            $sql = "SELECT count(*) as cuantos
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente
                    WHERE cumpleanos.nombre LIKE '%{$nombre}%'";
            
            
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                $row = mysqli_fetch_assoc($resultado);
                $this->total_registros =(int)$row['cuantos'];
            }
            return $this->total_registros ?? 0;
        }

        #--------------------------
        # @param metodo de listar por nombre
        public function listar_por_nombre(int $pagina, int $num_reg_x_pag, string $nombre): array
        {
            //limpiar y evitar dubplicados
            $this->lista_cumpleanos =array();
            //seleccionar los campos de cumpleanños con los nombres de agente y agencia
            $sql = "SELECT 
                        cumpleanos.id_cumpleanos,
                        cumpleanos.nombre,
                        cumpleanos.apellido,
                        cumpleanos.fecha_nacimiento,
                        cumpleanos.correo,
                        cumpleanos.telefono,
                        cumpleanos.estatus,
                        agencias.nombre AS nombre_agencia,
                        agentes.nombre AS nombre_agente
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente
                    WHERE cumpleanos.nombre LIKE '%{$nombre}%'
                    ORDER BY cumpleanos.nombre ASC
                    LIMIT {$pagina}, {$num_reg_x_pag}";
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    $this->lista_cumpleanos[] = $row;
                }
                mysqli_free_result($resultado);
            }

            return $this->lista_cumpleanos;
        }


        #-----------------------------
        #@contador para paginado por correo
        public function contar_todos_por_correo(string $correo): int 
        {
            $correo = mysqli_real_escape_string(Conectar::con(), $correo);
            $sql="SELECT 
            count(*) as cuantos
                    FROM 
                        cumpleanos
                    INNER JOIN 
                        agencias 
                    ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN 
                        agentes 
                    ON agentes.id_agente = cumpleanos.id_agente
                    WHERE cumpleanos.correo LIKE '{$correo}%'	 ";
                    if($resultado=mysqli_query(Conectar::con(),$sql))
                    {
                        $row=mysqli_fetch_assoc($resultado);
                        $this->total_registros=(int)$row['cuantos'];
                    }
            return $this->total_registros ?? 0;
        }
        


        #-------------------------------
        #@param metodo listar por correo
        public function listar_por_correo(int $pagina, int $num_reg_x_pag, string $correo): array
        {
            $correo = mysqli_real_escape_string(Conectar::con(), $correo);
            //limpiar la lista apra evitar duplicados en mismma instancia
            $this->lista_cumpleanos =array();
            //traemos la infromacion de los cumpleaños con nombres de agente y agencia
            $sql = "SELECT 
                        cumpleanos.id_cumpleanos,
                        cumpleanos.nombre,
                        cumpleanos.apellido,
                        cumpleanos.fecha_nacimiento,
                        cumpleanos.correo,
                        cumpleanos.telefono,
                        cumpleanos.estatus,
                        agencias.nombre AS nombre_agencia,
                        agentes.nombre AS nombre_agente
                    FROM 
                        cumpleanos
                    INNER JOIN 
                        agencias 
                    ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN 
                        agentes 
                    ON agentes.id_agente = cumpleanos.id_agente
                    WHERE 
                        cumpleanos.correo LIKE '{$correo}%'
                    ORDER BY 
                        cumpleanos.nombre ASC
                    LIMIT {$pagina}, {$num_reg_x_pag}";

            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    //GUARDAR EN LA PROPIEDAD DE CUMPLEAÑOS
                    $this->lista_cumpleanos[] = $row;
                }   
            }
            return $this->lista_cumpleanos;
        }

        #---------------------------------------
        #@contador para paginado por agencia
        public function contar_todos_por_agencia(string $nombre_agencia): int
        {
            $nombre_agencia = mysqli_real_escape_string(Conectar::con(), $nombre_agencia);
            $sql = "SELECT count(*) as cuantos
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente
                    WHERE agencias.nombre = '{$nombre_agencia}'";
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                $row = mysqli_fetch_assoc($resultado);
                $this->total_registros =(int)$row['cuantos'];
            }
            return $this->total_registros ?? 0;
        }


        #---------------------------------------
        #@PARAM LISTAR POR NOMBRE
        public function listar_por_agencia(int $pagina, int $num_reg_x_pag, string $id_agencia):array
        {
            $sql="SELECT
            agentes.id_agente,agentes.nombre,agentes.estatus,agencias.nombre as nombre_agencia
            FROM
            agentes
            INNER JOIN
            agencias
            ON agentes.id_agencia = agencias.id_agencia
            WHERE
            agentes.id_agencia = '{$id_agencia}' order by agentes.nombre asc limit {$pagina},{$num_reg_x_pag}";
            if($resultado=mysqli_query(Conectar::con(),$sql))#si genero resultados
            {
                while($row=mysqli_fetch_assoc($resultado))
                {
                    $this->lista_agentes[]=$row;
                }
                mysqli_free_result($resultado);
            }
        }


        #----------------------------------
        #@contador para paginado por estatus
        public function contar_todos_por_estatus(string $estatus): int
        {
            $estatus = mysqli_real_escape_string(Conectar::con(), $estatus);
            $sql = "SELECT count(*) as cuantos
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes ON agentes.id_agente = cumpleanos.id_agente
                    WHERE cumpleanos.estatus = '{$estatus}'";
            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                $row = mysqli_fetch_assoc($resultado);
                $this->total_registros =(int)$row['cuantos'];
            }
            return $this->total_registros ?? 0;
        }

        
        #----------------------------------
        #@param metodo listar por estatus
        public function listar_por_estatus(int $pagina, int $num_reg_x_pag, string $estatus): array
        {
            $sql = "SELECT
                    agentes.id_agente, agentes.nombre,
                    agentes.estatus,agencias.nombre AS nombre_agencia
            FROM 
                cumpleanos
            INNER JOIN 
                agencias 
            ON agencias.id_agencia = cumpleanos.id_agencia
            INNER JOIN 
                agentes 
            ON agentes.id_agente = cumpleanos.id_agente
            WHERE 
                cumpleanos.estatus = '{$estatus}'
            ORDER BY 
                cumpleanos.nombre ASC
            LIMIT {$pagina}, {$num_reg_x_pag}";

            if($resultado=mysqli_query(Conectar::con(),$sql))#si generó resultados
            {
                while ($row=mysqli_fetch_assoc($resultado)) 
                {
                    $this->lista_cumpleanos[]=$row;
                }
                mysqli_free_result($resultado);
            }
            return $this->lista_cumpleanos;
        }


        public function listar_para_calendario(): array
        {
            $lista = array();

            $siglas = array_filter(array_map('trim', explode(",", $this->oficinas_permitidas())));
            $ids = array();
            foreach ($siglas as $s) {
                $id = (int)$this->get_id_oficina($s);
                if ($id > 0) { $ids[] = $id; }
            }
            if (count($ids) === 0) { return $lista; }

            $ids_oficinas = implode(",", $ids);

            $sql = "SELECT
                        agentes.id_agente AS id,
                        agentes.nombre,
                        '' AS apellido,
                        DAY(agentes.fecha_nacimiento)   AS dia,
                        MONTH(agentes.fecha_nacimiento) AS mes,
                        YEAR(agentes.fecha_nacimiento)  AS anio,
                        agentes.correo,
                        COALESCE(NULLIF(agentes.celular, ''), agentes.telefono, '') AS telefono,
                        agencias.nombre AS agencia,
                        agentes.nombre  AS agente
                    FROM agentes
                    INNER JOIN agencias ON agencias.id_agencia = agentes.id_agencia
                    WHERE agentes.estatus = '1'
                    AND agentes.fecha_nacimiento IS NOT NULL
                    AND agencias.id_oficina IN ({$ids_oficinas})
                    ORDER BY MONTH(agentes.fecha_nacimiento), DAY(agentes.fecha_nacimiento), agentes.nombre ASC";

            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    $row['dia']  = (int)$row['dia'];
                    $row['mes']  = (int)$row['mes'];
                    $row['anio'] = (int)$row['anio'];
                    $lista[] = $row;
                }
                mysqli_free_result($resultado);
            }

            $sql = "SELECT
                        cumpleanos.id_cumpleanos AS id,
                        cumpleanos.nombre,
                        cumpleanos.apellido,
                        DAY(cumpleanos.fecha_nacimiento)   AS dia,
                        MONTH(cumpleanos.fecha_nacimiento) AS mes,
                        YEAR(cumpleanos.fecha_nacimiento)  AS anio,
                        cumpleanos.correo,
                        cumpleanos.telefono,
                        agencias.nombre AS agencia,
                        agentes.nombre  AS agente
                    FROM cumpleanos
                    INNER JOIN agencias ON agencias.id_agencia = cumpleanos.id_agencia
                    INNER JOIN agentes  ON agentes.id_agente   = cumpleanos.id_agente
                    WHERE cumpleanos.estatus = '1'
                    AND agencias.id_oficina IN ({$ids_oficinas})
                    AND NOT EXISTS (SELECT 1 FROM agentes ag2 WHERE ag2.id_agente = cumpleanos.id_agente AND ag2.fecha_nacimiento = cumpleanos.fecha_nacimiento)
                    ORDER BY MONTH(cumpleanos.fecha_nacimiento), DAY(cumpleanos.fecha_nacimiento), cumpleanos.nombre ASC";

            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    $row['dia']  = (int)$row['dia'];
                    $row['mes']  = (int)$row['mes'];
                    $row['anio'] = (int)$row['anio'];
                    $lista[] = $row;
                }
                mysqli_free_result($resultado);
            }
            return $lista;
        }

        #calendario de AGENTES: usa solo la tabla agentes (no incluye la tabla cumpleanos)
        public function listar_agentes_para_calendario(): array
        {
            $lista = array();

            $siglas = array_filter(array_map('trim', explode(",", (string)$this->oficinas_permitidas())));
            $ids = array();
            foreach ($siglas as $s) {
                $id = (int)$this->get_id_oficina($s);
                if ($id > 0) { $ids[] = $id; }
            }
            if (count($ids) === 0) { return $lista; }

            $ids_oficinas = implode(",", $ids);

            $sql = "SELECT
                        agentes.id_agente AS id,
                        agentes.nombre,
                        DAY(agentes.fecha_nacimiento)   AS dia,
                        MONTH(agentes.fecha_nacimiento) AS mes,
                        YEAR(agentes.fecha_nacimiento)  AS anio,
                        agentes.correo,
                        COALESCE(NULLIF(agentes.celular, ''), agentes.telefono, '') AS telefono,
                        agencias.nombre AS agencia
                    FROM agentes
                    INNER JOIN agencias ON agencias.id_agencia = agentes.id_agencia
                    WHERE agentes.estatus = '1'
                    AND agentes.fecha_nacimiento IS NOT NULL
                    AND agentes.fecha_nacimiento > '1900-01-01'
                    AND agencias.id_oficina IN ({$ids_oficinas})
                    ORDER BY MONTH(agentes.fecha_nacimiento), DAY(agentes.fecha_nacimiento), agentes.nombre ASC";

            if ($resultado = mysqli_query(Conectar::con(), $sql)) {
                while ($row = mysqli_fetch_assoc($resultado)) {
                    $nombre = trim((string)preg_replace('/\s+/', ' ', (string)$row['nombre']));
                    $nombre = mb_convert_case(mb_strtolower($nombre, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
                    $lista[] = array(
                        'id'       => (int)$row['id'],
                        'nombre'   => $nombre,
                        'apellido' => '',
                        'dia'      => (int)$row['dia'],
                        'mes'      => (int)$row['mes'],
                        'anio'     => (int)$row['anio'],
                        'correo'   => (string)$row['correo'],
                        'telefono' => (string)$row['telefono'],
                        'agencia'  => trim((string)$row['agencia']),
                        'agente'   => $nombre
                    );
                }
                mysqli_free_result($resultado);
            }
            return $lista;
        }

        public function __destruct()
        {
            unset($this->total_registros);
            unset($this->obtener);
            unset($this->lista_agencias);
            unset($this->lista_agentes);
            unset($this->lista_cumpleanos);
        }
} // fin clase cumpleanos
