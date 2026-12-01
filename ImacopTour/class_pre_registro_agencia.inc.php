<?php
class PreRegistroAgencia
{
    /**
     * Contar total de pre-registros de agencias según el filtro de búsqueda
     *
     * @param string $buscar (Todos | Estatus | Nombre | Correo | Fecha)
     * @param string $parametro
     * @return int
     */
    public function contar_registros($buscar = "Todos", $parametro = "")
    {
        $crud = new Crud();
        $crud->select("COUNT(*) AS total")
             ->from("pre_registro_agencias");

        $param_escaped = mysqli_real_escape_string(Conectar::con(), trim((string)$parametro));

        if ($buscar == "Ultimas50") {
            // No filtramos; el total lo limitamos a 50 o al total real si es menor
            $resultado = $crud->execute();
            $lista = $crud->listar($resultado);
            $total = isset($lista[0]['total']) ? (int)$lista[0]['total'] : 0;
            return min($total, 50);
        } else if ($buscar == "Estatus" && $param_escaped !== "" && $param_escaped !== "Todos") {
            $crud->where("pre_registro_agencias.estatus = '{$param_escaped}'");
        } else if ($buscar == "Nombre" && $param_escaped !== "") {
            $crud->where("pre_registro_agencias.nombre_agencia LIKE '%{$param_escaped}%'");
        } else if ($buscar == "Correo" && $param_escaped !== "") {
            $crud->where("pre_registro_agencias.correo LIKE '%{$param_escaped}%'");
        } else if ($buscar == "Fecha" && $param_escaped !== "") {
            $crud->where("DATE(pre_registro_agencias.fecha_creacion) = '{$param_escaped}'");
        }

        $resultado = $crud->execute();
        $lista = $crud->listar($resultado);
        return isset($lista[0]['total']) ? (int)$lista[0]['total'] : 0;
    }

    /**
     * Listar pre-registros de agencias paginados con filtro de búsqueda y JOIN con tabla oficinas
     *
     * @param int $inicio
     * @param int $limite
     * @param string $buscar (Todos | Estatus | Nombre | Correo | Fecha)
     * @param string $parametro
     * @return array
     */
    public function listar_registros($inicio, $limite, $buscar = "Todos", $parametro = "")
    {
        $crud = new Crud();
        $crud->select("pre_registro_agencias.*", "oficinas.nombre_oficina")
             ->from("pre_registro_agencias")
             ->leftjoin("oficinas", "oficinas.id_oficina", "pre_registro_agencias.id_oficina");

        $param_escaped = mysqli_real_escape_string(Conectar::con(), trim((string)$parametro));

        if ($buscar == "Ultimas50") {
            // Sin filtro adicional; traemos siempre los últimos 50 por ID
            $crud->order("pre_registro_agencias.id DESC");
            $crud->limit("0", "50");
        } else {
            if ($buscar == "Estatus" && $param_escaped !== "" && $param_escaped !== "Todos") {
                $crud->where("pre_registro_agencias.estatus = '{$param_escaped}'");
            } else if ($buscar == "Nombre" && $param_escaped !== "") {
                $crud->where("pre_registro_agencias.nombre_agencia LIKE '%{$param_escaped}%'");
            } else if ($buscar == "Correo" && $param_escaped !== "") {
                $crud->where("pre_registro_agencias.correo LIKE '%{$param_escaped}%'");
            } else if ($buscar == "Fecha" && $param_escaped !== "") {
                $crud->where("DATE(pre_registro_agencias.fecha_creacion) = '{$param_escaped}'");
            }
            $crud->order("pre_registro_agencias.id DESC");
            $crud->limit("{$inicio}", "{$limite}");
        }

        $resultado = $crud->execute();
        return $crud->listar($resultado);
    }

    /**
     * Cambiar el estatus de la agencia (0: Pendiente, 1: Registrada)
     *
     * @param int $id
     * @param int $estatus
     * @return mixed
     */
    public function cambiar_estatus($id, $estatus)
    {
        $crud = new Crud();
        $id_escaped = (int)$id;
        $estatus_escaped = (int)$estatus;

        return $crud->update("pre_registro_agencias")
                    ->set("estatus = '{$estatus_escaped}'")
                    ->where("id = '{$id_escaped}'")
                    ->execute();
    }

    // Métodos específicos para mantener compatibilidad
    public function contar_todos()
    {
        return $this->contar_registros("Todos");
    }

    public function contar_por_nombre($nombre)
    {
        return $this->contar_registros("Nombre", $nombre);
    }

    public function contar_por_correo($correo)
    {
        return $this->contar_registros("Correo", $correo);
    }

    public function contar_por_fecha($fecha)
    {
        return $this->contar_registros("Fecha", $fecha);
    }

    public function listar_todos($inicio, $limite)
    {
        return $this->listar_registros($inicio, $limite, "Todos");
    }

    public function listar_por_nombre($inicio, $limite, $nombre)
    {
        return $this->listar_registros($inicio, $limite, "Nombre", $nombre);
    }

    public function listar_por_correo($inicio, $limite, $correo)
    {
        return $this->listar_registros($inicio, $limite, "Correo", $correo);
    }

    public function listar_por_fecha($inicio, $limite, $fecha)
    {
        return $this->listar_registros($inicio, $limite, "Fecha", $fecha);
    }

    public function obtener_por_id($id)
    {
        $crud = new Crud();
        $id_escaped = (int)$id;
        $resultado = $crud->select("pre_registro_agencias.*", "oficinas.nombre_oficina")
            ->from("pre_registro_agencias")
            ->leftjoin("oficinas", "oficinas.id_oficina", "pre_registro_agencias.id_oficina")
            ->where("pre_registro_agencias.id = '{$id_escaped}'")
            ->execute();
        $lista = $crud->listar($resultado);
        return $lista[0] ?? null;
    }
}
?>
