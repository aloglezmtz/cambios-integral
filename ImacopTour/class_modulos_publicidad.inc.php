<?php

    class ModulosPublicidad
    {
        public function contar_modulo($parametro,$nombre,$estatus)
        {
            if($parametro == "Todos")
            {
                $crud = new Crud;
                $resultado = $crud 
                ->select("count(*) as cuantos")
                ->from("modulos_publicidad_imacoptour")
                ->execute();
                $resultado = $crud -> listar($resultado);
                
            }else
            {
                $filtro = "";
                if($parametro == "Nombre")
                {
                    $filtro = "modulo='{$nombre}'";
                }

                if($parametro == "Estatus")
                {
                    $filtro = "estatus='{$estatus}'";
                }

                $crud = new Crud;
                $resultado = $crud
                ->select("count(*) as cuantos")
                ->from("modulos_publicidad_imacoptour")
                ->where("{$filtro}")
                ->execute();
                $resultado = $crud -> listar($resultado);

            }
            
            return $resultado[0]['cuantos']??0;

        }


        public function listar_registros( $pagina,  $num_reg_x_pag,$parametro,$nombre,$estatus)
        {
            if($parametro == "Todos")
            {
                $crud = new Crud;
                $resultado = $crud 
                ->select("*")
                ->from("modulos_publicidad_imacoptour")
                ->limit("{$pagina}","{$num_reg_x_pag}")
                ->execute();
                $resultado = $crud -> listar($resultado);
                
            }else
            {
                $filtro = "";
                if($parametro == "Nombre")
                {
                    $filtro = "modulo='{$nombre}'";
                }

                if($parametro == "Estatus")
                {
                    $filtro = "estatus='{$estatus}'";
                }

                $crud = new Crud;
                $resultado = $crud
                ->select("*")
                ->from("modulos_publicidad_imacoptour")
                ->where("{$filtro}")
                ->limit("{$pagina}","{$num_reg_x_pag}")
                ->execute();
                $resultado = $crud -> listar($resultado);

            }
            
            return $resultado;

        }

        public function guardar()
        {
            $nombre =  Helper::limpiar_cadena($_POST['c_nombre']);
            $estatus = $_POST['c_estatus'];
            $id_usuario = $_SESSION['identidad'];

                
            if($nombre!="")
            {
                $crud = new Crud;
                $resultado = $crud 
                ->insert("modulos_publicidad_imacoptour")
                ->columns("modulo","estatus","id_usuario_creo")
                ->values("'{$nombre}'","'{$estatus}'","{$id_usuario}")
                ->execute();
                if($resultado)
                {
                    $id_modulo = $crud->lastId("id","modulos_publicidad_imacoptour");
                    
                    
                    $string_ids = $_POST['c_ids_modulos'];
                    $array_ids = $string_ids!=""? explode(",",$string_ids):[];
                   
                    if(!empty($array_ids))
                    {
                        foreach($array_ids AS $id)
                        {
                            $nombre_submodulo = ucfirst(Helper::limpiar_cadena($_POST['c_nombre_submodulo_'.$id])) ??"";
                            $nombre_submodulo = mb_strtoupper(mb_substr($nombre_submodulo, 0, 1)) . mb_substr($nombre_submodulo, 1);
                            $estatus_submodulo = $_POST['c_estatus_submodulo_'.$id]??"";
                    
                            $ruta_submodulo = "";
                            if (isset($_FILES['c_imagen_submodulo_'.$id]) && $_FILES['c_imagen_submodulo_'.$id]['error'] === UPLOAD_ERR_OK) {
                                $ruta_submodulo = $this->subir_imagen($_FILES['c_imagen_submodulo_'.$id]);
                            }

                            if( $nombre_submodulo != "" && $id_modulo!="")
                            {
                                $crud = new Crud;
                                $resultado = $crud 
                                ->insert("submodulo_publicidad_imacoptour")
                                ->columns("id_modulo","nombre","estatus","ruta")
                                ->values("{$id_modulo}","'{$nombre_submodulo}'","'{$estatus_submodulo}'","'{$ruta_submodulo}'")
                                ->execute();
                            }
                        }
                    }

                    header('Location: ./ModulosPublicidadImacopTour?correcto=1');
		            exit;
                }else
                {
                    header('Location: ./ModulosPublicidadImacopTour?error=1');
		            exit;
                }
            }else
            {
                header('Location: ./ModulosPublicidadImacopTour?error=1');
                exit;
            }
        }

        public function modificar()
        {
            $nombre = Helper::limpiar_cadena($_POST['c_nombre']);
            $estatus = $_POST['c_estatus'];
            $id_usuario = $_SESSION['identidad'];
            $id_editar = $_GET['edit'];

       
            if($nombre!="" &&  $id_editar!="")
            {
                $crud = new Crud;
                $resultado = $crud 
                ->update("modulos_publicidad_imacoptour")
                ->set("modulo='{$nombre}'","estatus='{$estatus}'","id_usuario_modifico='{$id_usuario}'")
                ->where("id='{$id_editar}'")
                ->execute();
                if($resultado)
                {
                    $crud = new Crud;
                    $resultado = $crud 
                    ->select("*")
                    ->from("submodulo_publicidad_imacoptour")
                    ->where("id_modulo = '{$id_editar}'","estatus_visible = '1'")
                    ->execute();
                    $lista_submodlos = array_column($crud -> listar($resultado), 'id');

                    $string_ids = $_POST['c_ids_modulos'];
                    $array_ids = $string_ids!=""? explode(",",$string_ids):[];
                   
                    $array_ids_submodulos = []; 
                    if(!empty($array_ids))
                    {
                        foreach($array_ids AS $id)
                        {
                            $nombre_submodulo = ucfirst(Helper::limpiar_cadena($_POST['c_nombre_submodulo_'.$id])) ??"";
                            $nombre_submodulo = mb_strtoupper(mb_substr($nombre_submodulo, 0, 1)) . mb_substr($nombre_submodulo, 1);
                      

                            $estatus_submodulo = $_POST['c_estatus_submodulo_'.$id]??"";
                            $id_submodulo_existente = $_POST['c_id_submodulo_existente_'.$id]??"";

                            if( $nombre_submodulo != "")
                            {
                                if( $id_submodulo_existente!="")
                                {
                                    $array_ids_submodulos[] = $id_submodulo_existente;
                                    $ruta_submodulo = $_POST['c_ruta_actual_submodulo_'.$id] ?? "";
                                    if (isset($_FILES['c_imagen_submodulo_'.$id]) && $_FILES['c_imagen_submodulo_'.$id]['error'] === UPLOAD_ERR_OK) {
                                        $nueva_ruta = $this->subir_imagen($_FILES['c_imagen_submodulo_'.$id]);
                                        if (!empty($nueva_ruta)) {
                                            $ruta_submodulo = $nueva_ruta;
                                        }
                                    }

                                    $crud = new Crud;
                                    $resultado = $crud 
                                    ->update("submodulo_publicidad_imacoptour")
                                    ->set("nombre = '{$nombre_submodulo}'","estatus = '{$estatus_submodulo}'","ruta = '{$ruta_submodulo}'")
                                    ->where("id = '{$id_submodulo_existente}'")
                                    ->execute();
                                }else
                                {
                                    $ruta_submodulo = "";
                                    if (isset($_FILES['c_imagen_submodulo_'.$id]) && $_FILES['c_imagen_submodulo_'.$id]['error'] === UPLOAD_ERR_OK) {
                                        $ruta_submodulo = $this->subir_imagen($_FILES['c_imagen_submodulo_'.$id]);
                                    }

                                    $crud = new Crud;
                                    $resultado = $crud 
                                    ->insert("submodulo_publicidad_imacoptour")
                                    ->columns("id_modulo","nombre","estatus","ruta")
                                    ->values("{$id_editar}","'{$nombre_submodulo}'","'{$estatus_submodulo}'","'{$ruta_submodulo}'")
                                    ->execute();
                                }
                            }

                        
                        }
                       
                       
                    }

                    $array_ids_no_mostrar = implode(',', array_diff($lista_submodlos, $array_ids_submodulos));

                    if(!empty($array_ids_no_mostrar))
                    {
                        $crud = new Crud;
                        $resultado = $crud 
                        ->update("submodulo_publicidad_imacoptour")
                        ->set("estatus_visible = '0'")
                        ->where("id IN ($array_ids_no_mostrar)")
                        ->execute();
                    }


                    header('Location: ./ModulosPublicidadImacopTour?correcto=1');
		            exit;
                }else
                {
                    header('Location: ./ModulosPublicidadImacopTour?error=1');
		            exit;
                }
            }else
            {
                header('Location: ./ModulosPublicidadImacopTour?error=1');
                exit;
            }
        }

        private function subir_imagen($file): string
        {
            if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
                return "";
            }

            $ruta_base = $_SERVER['DOCUMENT_ROOT'] . "/Upload/submodulos_imacoptour/";
            $ruta_bd_base = "Upload/submodulos_imacoptour/";

            if (!is_dir($ruta_base)) {
                mkdir($ruta_base, 0777, true);
            }

            $tipos_permitidos = ["image/jpeg", "image/png", "image/gif", "image/webp", "image/svg+xml"];
            $tipo_archivo = strtolower($file['type']);
            $nombre_archivo = $file['name'];
            $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
            $ext_permitidas = ["jpg", "jpeg", "png", "gif", "webp", "svg"];

            if (in_array($tipo_archivo, $tipos_permitidos) || in_array($extension, $ext_permitidas)) {
                $nombre_unico = uniqid("submodulo_", true) . "." . ($extension ?: "jpg");
                $ruta_final = $ruta_base . $nombre_unico;
                $ruta_bd = $ruta_bd_base . $nombre_unico;

                if (move_uploaded_file($file['tmp_name'], $ruta_final)) {
                    return $ruta_bd;
                }
            }

            return "";
        }

        public function obtener_registro($id)
        {
            $crud = new Crud;
            $resultado = $crud 
            ->select("*")
            ->from("modulos_publicidad_imacoptour")
            ->where("id='{$id}'")
            ->execute();
            return $crud -> listar($resultado);
        }

        public function obtener_submodulos($id_modulo)
        {
            $crud = new Crud;
            $resultado = $crud 
            ->select("*")
            ->from("submodulo_publicidad_imacoptour")
            ->where("id_modulo = {$id_modulo}","estatus_visible = '1'")
            ->execute();
            return $crud -> listar($resultado);
        }

    }
?>