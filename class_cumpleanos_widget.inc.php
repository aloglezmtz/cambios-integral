<?php

/**
 * Datos de cumpleaños de empleados para el widget del inicio.
 * No modifica ni depende de la clase Principio (solo usa Conectar y Helper).
 *
 * Uso:
 *   $cum = new CumpleanosWidget();
 *   $proximos = $cum->proximos(30);          // hoy + próximos N días
 *   $del_mes  = $cum->cumpleaneros_del_mes(); // todos los del mes actual
 */
class CumpleanosWidget
{
	private $id_oficina;
	private $empleados;
	private $cargado;

	private static $meses_cortos = array('Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic');
	private static $meses = array('Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre');

	public function __construct()
	{
		$oficina = (isset($_SESSION['ses_oficina']) && $_SESSION['ses_oficina'] != "") ? $_SESSION['ses_oficina'] : 1;
		$this->id_oficina = (int)$oficina;
		$this->empleados = array();
		$this->cargado = false;
	}

	/**
	 * Solo empleados internos (no Extranet), igual que los gadgets del inicio.
	 * @return bool
	 */
	public static function visible_para_usuario()
	{
		if (empty($_SESSION['ses_empleado']) || $_SESSION['ses_empleado'] == '0') {
			return false;
		}
		foreach ($_SESSION as $val) {
			if (is_string($val) && stripos($val, 'extranet') !== false) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Empleados activos de la oficina con fecha de nacimiento (una sola consulta).
	 * @return Array
	 */
	private function cargar()
	{
		if ($this->cargado) {
			return $this->empleados;
		}
		$this->cargado = true;
		$sql = "SELECT
					e.id_empleado,
					e.sexo,
					e.nombre,
					e.correo,
					e.fecha_nacimiento,
					(SELECT i.ruta FROM imagenes_empleados i WHERE i.id_empleado = e.id_empleado LIMIT 1) AS foto
				FROM empleados e
				WHERE e.id_oficina = '{$this->id_oficina}'
				AND e.estatus = '1'
				AND e.fecha_nacimiento IS NOT NULL
				AND e.fecha_nacimiento > '1900-01-01'";

		if ($resultado = mysqli_query(Conectar::con(), $sql)) {
			while ($row = mysqli_fetch_assoc($resultado)) {
				$this->empleados[] = $row;
			}
			mysqli_free_result($resultado);
		}
		return $this->empleados;
	}

	/**
	 * Cumpleaños de hoy y de los próximos $dias días, ordenados por cercanía.
	 * Agrega a cada fila: dias (0 = hoy), mes (1-12) y dia del cumpleaños.
	 * @return Array
	 */
	public function proximos($dias = 30)
	{
		$hoy = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
		$lista = array();

		foreach ($this->cargar() as $emp) {
			$nac = strtotime($emp['fecha_nacimiento']);
			if ($nac === false) {
				continue;
			}
			$mes = (int)date('n', $nac);
			$dia = (int)date('j', $nac);

			// Próxima fecha de cumpleaños (29 feb cae en 28 si el año no es bisiesto)
			for ($suma = 0; $suma <= 1; $suma++) {
				$anio = (int)date('Y') + $suma;
				$dia_ef = ($mes == 2 && $dia == 29 && !checkdate(2, 29, $anio)) ? 28 : $dia;
				$fecha = mktime(0, 0, 0, $mes, $dia_ef, $anio);
				if ($fecha >= $hoy) {
					break;
				}
			}

			$faltan = (int)round(($fecha - $hoy) / 86400);
			if ($faltan > $dias) {
				continue;
			}

			$emp['dias'] = $faltan;
			$emp['mes'] = $mes;
			$emp['dia'] = $dia_ef;
			$lista[] = $emp;
		}

		usort($lista, function ($a, $b) {
			return ($a['dias'] - $b['dias']) ?: strcmp($a['nombre'], $b['nombre']);
		});
		return $lista;
	}

	/**
	 * Todos los que cumplen años en el mes actual (para el contador de resumen).
	 * @return Array
	 */
	public function cumpleaneros_del_mes()
	{
		$mes_actual = (int)date('n');
		$lista = array();
		foreach ($this->cargar() as $emp) {
			$nac = strtotime($emp['fecha_nacimiento']);
			if ($nac !== false && (int)date('n', $nac) == $mes_actual) {
				$lista[] = $emp;
			}
		}
		return $lista;
	}

	/**
	 * La foto solo cuenta si el archivo existe (misma validación que Festejados).
	 * Llamar solo para las tarjetas que se van a mostrar.
	 * @return String ruta o ""
	 */
	public function foto_valida($ruta)
	{
		if ($ruta == "" || $ruta === null) {
			return "";
		}
		$resultado = Helper::verificar_existencia_imagen($ruta);
		return ($resultado[1] == true) ? $ruta : "";
	}

	// ---------- Utilidades de presentación ----------

	public static function e($texto)
	{
		return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
	}

	public static function nombre_bonito($nombre)
	{
		return mb_convert_case(mb_strtolower(trim((string)$nombre), 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
	}

	public static function iniciales($nombre)
	{
		$partes = preg_split('/\s+/', trim((string)$nombre));
		$ini = mb_substr($partes[0], 0, 1, 'UTF-8');
		if (isset($partes[1])) {
			$ini .= mb_substr($partes[1], 0, 1, 'UTF-8');
		}
		return mb_strtoupper($ini, 'UTF-8');
	}

	public static function mes_corto($n)
	{
		return self::$meses_cortos[$n - 1];
	}

	public static function mes_nombre($n)
	{
		return self::$meses[$n - 1];
	}
}
