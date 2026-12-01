<?php

declare(strict_types=1);

class ImacopTour
{
    private $pagina;
    private $bus;
    private $param;

    public function __construct()
    {
        $this->pagina = $_GET['pagina'] ?? 0;
        $this->bus     = $_GET['bus'] ?? 'Todos';
        $this->param   = $_GET['param'] ?? 'Todos';
    }

    /**
     * Guardar publicidad
     */
   public function guardar()
{
    $titulo       = trim($_POST['c_titulo'] ?? '');
    $tipo         = trim($_POST['c_tipo'] ?? '');
    $fecha_inicio = $_POST['c_fecha_inicio'] ?? '';
    $fecha_fin    = $_POST['c_fecha_fin'] ?? '';

    // Validar imagen
    if (!isset($_FILES['c_imagen']) || $_FILES['c_imagen']['error'] != 0) {
        echo "<script>
                alert('Debe seleccionar una imagen');
                history.back();
              </script>";
        exit;
    }

    // Carpeta donde se guardarán las imágenes
    $directorio = "/srv/www/default/docroot/Vistas/Imacop_Tour/images/";

    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }

    // Generar nombre único
    $extension = pathinfo(
        $_FILES['c_imagen']['name'],
        PATHINFO_EXTENSION
    );

    $nombre_imagen =
        date('YmdHis') . "_" . uniqid() . "." . $extension;

    $ruta_fisica = $directorio . $nombre_imagen;

    // Subir imagen
    if (!move_uploaded_file(
        $_FILES['c_imagen']['tmp_name'],
        $ruta_fisica
    )) {
        echo "<script>
                alert('Error al subir la imagen');
                history.back();
              </script>";
        exit;
    }

    // Ruta que se guarda en la BD
    $ruta_bd = "Vistas/Imacop_Tour/images/" . $nombre_imagen;

    $crud = new Crud();

    $resultado = $crud->insert("publicidad_imacoptour")

    ->set("
        titulo='{$titulo}',
        ruta='{$ruta_bd}',
        tipo='{$tipo}',
        fecha_inicio='{$fecha_inicio}',
        fecha_fin='{$fecha_fin}'
    ")

    ->test();

    if ($resultado) {

        echo "<script>
                alert('Registro guardado correctamente');
                window.location='https://tu-dominio.example/Vistas/Imacop_Tour/publicidad_imacoptour.php';
              </script>";

    } else {

        echo "<script>
                alert('Error al guardar en la base de datos');
                history.back();
              </script>";
    }
}

    /**
     * Eliminar publicidad
     */
    public function eliminar(int $id_publicidad)
    {
        $crud = new Crud();

        // Obtener imagen
        $resultado = $crud->select("*")
            ->from("publicidad_imacoptour")
            ->where("id_publicidad='{$id_publicidad}'")
            ->execute();

        $lista = $crud->listar($resultado);

        if (isset($lista[0]['ruta'])) {

            $archivo = "../../" . $lista[0]['ruta'];

            if (file_exists($archivo)) {
                unlink($archivo);
            }
        }

        $resultado = $crud->delete("publicidad_imacoptour")
            ->where("id_publicidad='{$id_publicidad}'")
            ->execute();

        if ($resultado) {

            echo "
            <script>
                alert('Registro eliminado');
                window.location='PublicidadImacopTour';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('No fue posible eliminar');
                history.back();
            </script>
            ";

        }
    }

    /**
     * Listar registros
     */
    public function listar(): array
    {
        $crud = new Crud();

        $resultado = $crud->select("*")
            ->from("publicidad_imacoptour")
            ->order("id_publicidad DESC")
            ->execute();

        return $crud->listar($resultado);
    }

    public function listar_todos(): array
{
    $crud = new Crud();

    $resultado = $crud->select("*")
        ->from("publicidad_imacoptour")
        ->order("id_publicidad DESC")
        ->execute();

    return $crud->listar($resultado);
}

    public function __destruct()
    {
    }
}