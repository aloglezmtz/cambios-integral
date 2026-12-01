<?php
class BannerPortada
{
    /* ─────────────────────────────────────────────
     *  GUARDAR  (INSERT)
     * ───────────────────────────────────────────── */
    public function guardar()
    {
        $titulo  = trim($_POST['c_titulo']  ?? '');
        $desde   = trim($_POST['c_desde']   ?? '');
        $hasta   = trim($_POST['c_hasta']   ?? '');
        $estatus = trim($_POST['c_estatus'] ?? '1');
        $ruta    = '';

        // ── subir imagen ──────────────────────────────
        if (isset($_FILES['c_imagen']) && $_FILES['c_imagen']['error'] === UPLOAD_ERR_OK) {
            $directorio = $_SERVER['DOCUMENT_ROOT'] . '/Upload/ImacopTour/Banners/';
            $rutaSave   = 'Upload/ImacopTour/Banners/';

            if (!file_exists($directorio)) {
                mkdir($directorio, 0777, true);
            }

            $ext    = strtolower(pathinfo($_FILES['c_imagen']['name'], PATHINFO_EXTENSION));
            $nombre = time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($_FILES['c_imagen']['tmp_name'], $directorio . $nombre)) {
                $ruta = $rutaSave . $nombre;
            }
        }

        // ── INSERT ────────────────────────────────────
        $con = Conectar::con();

        $titulo  = mysqli_real_escape_string($con, $titulo);
        $desde   = mysqli_real_escape_string($con, $desde);
        $hasta   = mysqli_real_escape_string($con, $hasta);
        $estatus = mysqli_real_escape_string($con, $estatus);
        $ruta    = mysqli_real_escape_string($con, $ruta);

        // Calcular siguiente ID (la columna no tiene AUTO_INCREMENT)
        $resMax  = mysqli_query($con, "SELECT COALESCE(MAX(id_banner), 0) + 1 AS next_id FROM banner_portada");
        $rowMax  = mysqli_fetch_assoc($resMax);
        $next_id = (int)$rowMax['next_id'];

        $sql = "INSERT INTO banner_portada
                    (id_banner, titulo_banner, desde, hasta, estatus, ruta_imagen)
                VALUES
                    ('{$next_id}', '{$titulo}', '{$desde}', '{$hasta}', '{$estatus}', '{$ruta}')";

        $resultado = mysqli_query($con, $sql);

        if (!$resultado) {
            $error = mysqli_error($con);
            throw new Exception("Error al guardar: {$error}");
        }

        return $resultado;
    }

    /* ─────────────────────────────────────────────
     *  LISTAR TODOS  (paginado)
     * ───────────────────────────────────────────── */
    public function listar_todos($inicio, $limite)
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('*')
            ->from('banner_portada')
            ->order('id_banner DESC')
            ->limit("{$inicio},{$limite}")
            ->execute();

        return $crud->listar($resultado);
    }

    /* ─────────────────────────────────────────────
     *  CONTAR TODOS
     * ───────────────────────────────────────────── */
    public function contar_todos()
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('COUNT(*) total')
            ->from('banner_portada')
            ->execute();

        $lista = $crud->listar($resultado);
        return (int)($lista[0]['total'] ?? 0);
    }

    /* ─────────────────────────────────────────────
     *  LISTAR / CONTAR POR FECHA
     * ───────────────────────────────────────────── */
    public function listar_por_fecha($inicio, $limite, $fecha)
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('*')
            ->from('banner_portada')
            ->where("desde <= '{$fecha}' AND hasta >= '{$fecha}'")
            ->order('id_banner DESC')
            ->limit("{$inicio},{$limite}")
            ->execute();

        return $crud->listar($resultado);
    }

    public function contar_todos_por_fecha($fecha)
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('COUNT(*) total')
            ->from('banner_portada')
            ->where("desde <= '{$fecha}' AND hasta >= '{$fecha}'")
            ->execute();

        $lista = $crud->listar($resultado);
        return (int)($lista[0]['total'] ?? 0);
    }

    /* ─────────────────────────────────────────────
     *  LISTAR / CONTAR POR ESTATUS
     * ───────────────────────────────────────────── */
    public function listar_por_estatus($inicio, $limite, $estatus)
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('*')
            ->from('banner_portada')
            ->where("estatus='{$estatus}'")
            ->order('id_banner DESC')
            ->limit("{$inicio},{$limite}")
            ->execute();

        return $crud->listar($resultado);
    }

    public function contar_todos_por_estatus($estatus)
    {
        $crud      = new Crud();
        $resultado = $crud
            ->select('COUNT(*) total')
            ->from('banner_portada')
            ->where("estatus='{$estatus}'")
            ->execute();

        $lista = $crud->listar($resultado);
        return (int)($lista[0]['total'] ?? 0);
    }

    /* ─────────────────────────────────────────────
     *  ELIMINAR (uno)
     * ───────────────────────────────────────────── */
    public function eliminar($id_banner)
    {
        // eliminar imagen del disco
        $crud = new Crud();
        $res  = $crud->select('ruta_imagen')
                     ->from('banner_portada')
                     ->where("id_banner='{$id_banner}'")
                     ->execute();
        $lista = $crud->listar($res);

        if (!empty($lista[0]['ruta_imagen'])) {
            $archivo = $_SERVER['DOCUMENT_ROOT'] . '/' . $lista[0]['ruta_imagen'];
            if (file_exists($archivo)) {
                unlink($archivo);
            }
        }

        // eliminar registro
        $crud2 = new Crud();
        return $crud2->delete()
                     ->from('banner_portada')
                     ->where("id_banner='{$id_banner}'")
                     ->execute();
    }

    /* ─────────────────────────────────────────────
     *  ELIMINAR SELECCIONADOS
     * ───────────────────────────────────────────── */
    public function eliminar_selecciones()
    {
        if (!isset($_POST['check_seleccion']) || !is_array($_POST['check_seleccion'])) {
            return;
        }

        foreach ($_POST['check_seleccion'] as $id) {
            $this->eliminar($id);
        }
    }

    /* ─────────────────────────────────────────────
     *  INACTIVAR / ACTIVAR
     * ───────────────────────────────────────────── */
    public function inactivar()
    {
        if (!isset($_POST['check_seleccion']) || !is_array($_POST['check_seleccion'])) {
            return;
        }

        foreach ($_POST['check_seleccion'] as $id) {
            $crud = new Crud();
            $crud->update('banner_portada')
                 ->set("estatus='0'")
                 ->where("id_banner='{$id}'")
                 ->execute();
        }
    }

    public function activar()
    {
        if (!isset($_POST['check_seleccion']) || !is_array($_POST['check_seleccion'])) {
            return;
        }

        foreach ($_POST['check_seleccion'] as $id) {
            $crud = new Crud();
            $crud->update('banner_portada')
                 ->set("estatus='1'")
                 ->where("id_banner='{$id}'")
                 ->execute();
        }
    }
}
?>