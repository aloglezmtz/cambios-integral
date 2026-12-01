<?php

//echo $_SERVER['DOCUMENT_ROOT']."/App/Configuracion/config.php";
//require_once "./App/Configuracion/config.php";
require_once "./App/Configuracion/config.php";
require_once 'Core/Principal.inc.php';
require_once 'Core/Globalizador/class_globalizador.inc.php';



ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


//echo "antes";
Conectar::seguridad();

$fecha_actual = date("Y-m-d");
$fecha_incial = Helper::sumar_dias($fecha_actual, 1);

// Verificar si es usuario Extranet o no empleado
$es_extranet = false;
foreach ($_SESSION as $key => $val) {
  if (is_string($val) && stripos($val, 'extranet') !== false) {
    $es_extranet = true;
    break;
  }
}

if (isset($_GET['take']) && isset($_GET['reservation']) && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0') {
  $pri = new Principio;
  $pri->tomar_reserva((int)$_GET['take'], (int)$_SESSION['ses_empleado'], $_GET['reservation']);
}


if (isset($_GET['denied'])) {
  $pri = new Principio;
  $pri->rechazar_reserva((int)$_GET['denied']);
}

if (isset($_GET['steal']) && !empty($_SESSION['ses_empleado'])) {
  $pri = new Principio;
  $pri->stolen_reservation((int)$_GET['steal'], $_SESSION['ses_empleado']); //robado
}


?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php require_once "./App/metas.php"; ?>
  <!-- Styles for Modern Admin Action Cards and Principal components (principal_acciones.css / minified) -->
  <link rel="stylesheet" href="<?php echo dominio; ?>/css/principal_acciones.min.css?v=<?php echo time(); ?>">
</head>

<body>
  <?php

  /*
      $id_usuario =Helper::decryptCookieData($_COOKIE['identidad']);// $_SESSION['identidad'];
      echo "user = > ".$id_usuario;
      $cookie_value_from_browser = $_COOKIE['user_areas_privileges'];
      echo "<pre>" . htmlspecialchars($cookie_value_from_browser) . "</pre>";
      */



  include("./App/Elementos/nav-principal.php");
  include('./App/Mensajes/mensajes.php');
  ?>

  <!-- Page Content -->
  <div class="container-fluid text-center main-dashboard-container">

    <!--WELCOME  -->
    <div class='col-md-12'>

      <!--NAVEGADORES -->
      <div class='col-md-12  mb-5'>
        <div class="panel" style='margin:0px; padding:0px;'>
          <div class="panel-body" style='background:none;'>

            <div class='col-md-12 text-center'>
                   <div class="admin-search-box">
                     <i class='fa fa-search'></i>
                     <input type="text" name="c_buscar_motor" id="c_buscar_motor" onkeypress="if (event.keyCode == 13) enviar_formulario('')" placeholder="Buscar en Internet (escribe aquí y presiona Enter)...">
                   </div>
            </div>


            <?php
            //echo " TIPO DE USUARIO: ".strtoupper($_SESSION['ses_tipo_empleado']);
            $id_identidad = (string)($_SESSION['identidad'] ?? '');
            if ($id_identidad == "1" || $id_identidad == "3" || $id_identidad == "479" || $id_identidad == "322" || $id_identidad == "518" || $id_identidad == "517") 
            {
              ?>
                <div class="col-md-12">
                  <div class="admin-actions-container">
                    <div class="admin-actions-header">
                      <div class="admin-header-title">
                        <i class="fa fa-cogs"></i> <span>Acciones Rápidas y Sincronización</span>
                      </div>
                      <div class="admin-header-badge">
                        <i class="fa fa-shield"></i> Herramientas de Administración
                      </div>
                    </div>

                    <div class="admin-cards-grid">
                      <?php if (($_SESSION['rol'] ?? '') == 1): ?>
                      <!-- Card 1: Actualizar Agencias -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-blue">
                            <i class="fa fa-building-o"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Actualizar Agencias</h5>
                            <p class="admin-card-subtitle">Carga masiva y actualización del catálogo de agencias</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/cron/imacop_load_agencies" class="btn-admin-action btn-admin-exec">
                            <i class="fa fa-play"></i> Ejecutar
                          </a>
                        </div>
                      </div>
                      <?php endif; ?>

                      <!-- Card 2: Enviar Mail de Reservas en TL -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-amber">
                            <i class="fa fa-envelope-o"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Mail Reservas en TL</h5>
                            <p class="admin-card-subtitle">Notificación por correo de reservaciones en tiempo límite</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="./Crons/avisar_via_mail_reservas_tl.php" class="btn-admin-action btn-admin-exec">
                            <i class="fa fa-paper-plane"></i> Ejecutar
                          </a>
                        </div>
                      </div>

                      <!-- Card 3: Sincronizar Agentes con XPC -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-purple">
                            <i class="fa fa-exchange"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Sincronizar Agentes XPC</h5>
                            <p class="admin-card-subtitle">Sincronización de agentes de ventas con la plataforma XPC</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/Crons/sincronizar_agentes_xpc.php" class="btn-admin-action btn-admin-exec">
                            <i class="fa fa-refresh"></i> Ejecutar
                          </a>
                        </div>
                      </div>

                      <!-- Card 4: Actualizar Agencias Rest -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-cyan">
                            <i class="fa fa-cloud-download"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Actualizar Agencias Rest</h5>
                            <p class="admin-card-subtitle">Actualización vía servicios de agencias rest API</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/imacop/sincronizarAgencias" class="btn-admin-action btn-admin-exec">
                            <i class="fa fa-cloud-download"></i> Ejecutar
                          </a>
                        </div>
                      </div>

                      <!-- Card 5: Homologar Agencias -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-emerald">
                            <i class="fa fa-check-square-o"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Homologar Agencias</h5>
                            <p class="admin-card-subtitle">Revisión y homologación de agencias del sistema nuevo</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/imacop/agencias" class="btn-admin-action btn-admin-review">
                            <i class="fa fa-eye"></i> Revisar
                          </a>
                        </div>
                      </div>

                      <!-- Card 6: Actualizar Información de Hoteles -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-rose">
                            <i class="fa fa-bed"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Actualizar Hoteles Rest</h5>
                            <p class="admin-card-subtitle">Actualización de datos e información rest de hoteles</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/cron/updateHotelsRestInfo" class="btn-admin-action btn-admin-exec">
                            <i class="fa fa-refresh"></i> Ejecutar
                          </a>
                        </div>
                      </div>

                      <!-- Card 7: Revisar Logs de Reservas -->
                      <div class="admin-card">
                        <div class="admin-card-top">
                          <div class="admin-card-icon icon-indigo">
                            <i class="fa fa-file-text-o"></i>
                          </div>
                          <div class="admin-card-body">
                            <h5 class="admin-card-title">Logs de Reservas</h5>
                            <p class="admin-card-subtitle">Revisión de logs en compras (Ej: IMC-GDL53290)</p>
                          </div>
                        </div>
                        <div class="admin-card-footer">
                          <a target="_blank" href="https://tu-dominio.example/imacop/papeletas" class="btn-admin-action btn-admin-review">
                            <i class="fa fa-search"></i> Revisar
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
              <?php
            }
            if (!$es_extranet && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0' && $_SESSION['ses_empleado'] !== false) 
            {
                  $id_employer = $_SESSION['ses_empleado'];
                  $pri = new Principio;
                  $num_reservas_tl = $pri->get_reservas_en_tl((int)$id_employer);
                  if ($num_reservas_tl > 0) {
                ?>
                    <div class='col-md-12'>
                      <div class="admin-tl-alert">
                        <div class="admin-tl-info">
                          <div class="admin-tl-icon">
                            <i class="fa fa-clock-o"></i>
                          </div>
                          <div class="admin-tl-text">
                            Tienes <span class="admin-tl-badge"><?php echo $num_reservas_tl; ?></span> Reservaciones en Tiempo Límite
                          </div>
                        </div>
                        <a href="./Reservas/MisReservaciones?c_buscar_id_reserva=&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=<?php echo date("Y-m-d"); ?>&c_buscar_clave_confirmacion=&c_buscar_localizador=&b_buscar=" class="btn-admin-tl">
                          <i class="fa fa-eye"></i> Revisar Reservas
                        </a>
                      </div>
                    </div>
                    <!-- seccion de Notificacion de  tiempos limites -->
                <?php
              } //si hay tl
            } //si es empleado y no es extranet
            ?>


            <!-- Tomar las Reservas sin Atender-->
            <?php
                      
            if (!$es_extranet && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0' && $_SESSION['ses_empleado'] !== false) 
            {                    
              $ses_area = $_SESSION['ses_area'] ?? '';
              //!NACIONAL INTERNACIONAL ONLINE ,SUPER USUARIO
              if ($ses_area == '4' || $ses_area == '5' || $ses_area == '3' || $ses_area == '1') 
              {   
                  ?>
                      <div class="row">
                        <?php                       
                        //?listar las colicitudes rechazadas de 2 Dias
                        $pri = new Principio;
                        $solicitudes_rechazadas_del_dia = $pri->solicitudes_rechazadas_del_dia_agente((int)$_SESSION['identidad']) ?? array();
                        $num_pagos_rechazados_del_dia = count($solicitudes_rechazadas_del_dia);                      
                        if ($num_pagos_rechazados_del_dia > 0) 
                        {

                        ?>
                          <div class="col-md-12 admin-section-card">
                            <div class="admin-section-header header-danger">
                              <h4 class="admin-section-title"><i class="fa fa-exclamation-circle"></i> Solicitudes Rechazadas (Últimos 2 Días)</h4>
                            </div>
                            <div class="admin-table-container">
                              <table class="table admin-modern-table">
                                <thead>
                                  <tr>
                                    <th class="text-center">Papeleta</th>
                                    <th class="text-center">Id Solicitud</th>
                                    <th class="text-center">Fecha Solicitud</th>
                                    <th class="text-center">Cantidad Solicitada</th>
                                    <th class="text-center">Prioridad</th>
                                    <th class="text-center">Validación Admin</th>
                                    <th class="text-center">Motivo Rechazo Admin</th>
                                    <th class="text-center">Pagado</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  for ($i = 0; $i < $num_pagos_rechazados_del_dia; $i++) {
                                  ?>
                                    <tr>
                                      <td class="text-center">
                                        <a href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $solicitudes_rechazadas_del_dia[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar="><?php echo strtoupper($solicitudes_rechazadas_del_dia[$i]['oficina']) . "" . $solicitudes_rechazadas_del_dia[$i]['id_reservacion']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <a href="./Reservas/SolicitudDePagoHotel?IdReserva=<?php echo $solicitudes_rechazadas_del_dia[$i]['id_reservacion']; ?>"><?php echo $solicitudes_rechazadas_del_dia[$i]['id_solicitud']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <?php echo $solicitudes_rechazadas_del_dia[$i]['fecha_solicitud']; ?>
                                      </td>
                                      <td class="text-center">
                                        $ <?php echo number_format($solicitudes_rechazadas_del_dia[$i]['cantidad_solicitada'], 2); ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_rechazadas_del_dia[$i]['prioridad'] == 1): ?>
                                          <span class="badge-status-danger">Alta</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Normal</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_rechazadas_del_dia[$i]['estatus_admin'] == 1): ?>
                                          <span class="badge-status-success">Validada</span>
                                        <?php elseif ($solicitudes_rechazadas_del_dia[$i]['estatus_admin'] == 2): ?>
                                          <span class="badge-status-danger">Rechazada</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php echo $solicitudes_rechazadas_del_dia[$i]['motivo_rechazo_admin']; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_rechazadas_del_dia[$i]['pagado'] == 1): ?>
                                          <span class="badge-status-success">Pagado</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        <?php
                        }

                        //?PAGOS RECHAZADOS DE AYER Y HOY
                        $pri = new Principio;
                        $pagos_rechazados = $pri->pagos_rechazados_agente((int)$_SESSION['identidad']) ?? array();
                        $num_pagos_rechazados = count($pagos_rechazados);
                        if ($num_pagos_rechazados > 0) {

                        ?>
                          <div class="col-md-12 admin-section-card">
                            <div class="admin-section-header header-danger">
                              <h4 class="admin-section-title"><i class="fa fa-times-circle"></i> Pagos de Agencia Rechazados (Ayer y Hoy)</h4>
                            </div>
                            <div class="admin-table-container">
                              <table class="table admin-modern-table">
                                <thead>
                                  <tr>
                                    <th class="text-center">Papeleta</th>
                                    <th class="text-center">Id Pago</th>
                                    <th class="text-center">Fecha Depósito</th>
                                    <th class="text-center">Fecha Validación</th>
                                    <th class="text-center">Monto</th>
                                    <th class="text-center">Prioridad</th>
                                    <th class="text-center">Estatus</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php for ($i = 0; $i < $num_pagos_rechazados; $i++) { ?>
                                    <tr>
                                      <td class="text-center">
                                        <a href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $pagos_rechazados[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar="><?php echo strtoupper($pagos_rechazados[$i]['oficina']) . "" . $pagos_rechazados[$i]['id_reservacion']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <a href="./Reservas/Pagos?IdReserva=<?php echo $pagos_rechazados[$i]['id_reservacion']; ?>"><?php echo $pagos_rechazados[$i]['id_pago']; ?></a>
                                      </td>
                                      <td class="text-center"><?php echo $pagos_rechazados[$i]['fecha_deposito']; ?></td>
                                      <td class="text-center"><?php echo $pagos_rechazados[$i]['fecha_validacion']; ?></td>
                                      <td class="text-center">$ <?php echo number_format($pagos_rechazados[$i]['deposito_total'], 2); ?></td>
                                      <td class="text-center">
                                        <?php if ($pagos_rechazados[$i]['prioridad'] == 1): ?>
                                          <span class="badge-status-danger">Alta</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Normal</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($pagos_rechazados[$i]['validado'] == 2): ?>
                                          <span class="badge-status-danger">Rechazado</span>
                                        <?php elseif ($pagos_rechazados[$i]['validado'] == 1): ?>
                                          <span class="badge-status-success">Validado</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        <?php
                        }

                        $pri = new Principio;
                        $pagos_sin_validar = $pri->pagos_pendientes_agente((int)$_SESSION['identidad']) ?? array();
                        $num_pagos_sin_validar = count($pagos_sin_validar);
                        if ($num_pagos_sin_validar > 0) {

                        ?>
                          <div class="col-md-6 admin-section-card">
                            <div class="admin-section-header header-warning">
                              <h4 class="admin-section-title"><i class="fa fa-hourglass-half"></i> Pagos Pendientes de Validar</h4>
                            </div>
                            <div class="admin-table-container">
                              <table class="table admin-modern-table">
                                <thead>
                                  <tr>
                                    <th class="text-center">Papeleta</th>
                                    <th class="text-center">Id Pago</th>
                                    <th class="text-center">Depósito</th>
                                    <th class="text-center">Hora</th>
                                    <th class="text-center">Monto</th>
                                    <th class="text-center">Prioridad</th>
                                    <th class="text-center">Estatus</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php for ($i = 0; $i < $num_pagos_sin_validar; $i++) { ?>
                                    <tr>
                                      <td class="text-center">
                                        <a href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $pagos_sin_validar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar="><?php echo strtoupper($pagos_sin_validar[$i]['oficina']) . "" . $pagos_sin_validar[$i]['id_reservacion']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <a href="./Reservas/Pagos?IdReserva=<?php echo $pagos_sin_validar[$i]['id_reservacion']; ?>"><?php echo $pagos_sin_validar[$i]['id_pago']; ?></a>
                                      </td>
                                      <td class="text-center"><?php echo $pagos_sin_validar[$i]['fecha_deposito']; ?></td>
                                      <td class="text-center"><?php echo $pagos_sin_validar[$i]['hora_pago']; ?></td>
                                      <td class="text-center">$ <?php echo number_format($pagos_sin_validar[$i]['deposito_total'], 2); ?></td>
                                      <td class="text-center">
                                        <?php if ($pagos_sin_validar[$i]['prioridad'] == 1): ?>
                                          <span class="badge-status-danger">Alta</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Normal</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center"><span class="badge-status-warning">Pendiente</span></td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        <?php
                        }

                        $pri = new Principio;
                        $solicitudes_sin_validar = $pri->solicitudes_pendientes_agente((int)$_SESSION['identidad']) ?? array();
                        $num_sol_sin_validar = count($solicitudes_sin_validar);
                        if ($num_sol_sin_validar > 0) {
                        ?>
                          <div class="col-md-6 admin-section-card">
                            <div class="admin-section-header header-warning">
                              <h4 class="admin-section-title"><i class="fa fa-credit-card"></i> Solicitudes de Pago a Proveedor</h4>
                            </div>
                            <div class="admin-table-container">
                              <table class="table admin-modern-table">
                                <thead>
                                  <tr>
                                    <th class="text-center">Papeleta</th>
                                    <th class="text-center">Id Solicitud</th>
                                    <th class="text-center">Fecha</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Prioridad</th>
                                    <th class="text-center">Admin</th>
                                    <th class="text-center">Pagado</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php for ($i = 0; $i < $num_sol_sin_validar; $i++) { ?>
                                    <tr>
                                      <td class="text-center">
                                        <a href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar="><?php echo strtoupper($solicitudes_sin_validar[$i]['oficina']) . "" . $solicitudes_sin_validar[$i]['id_reservacion']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <a href="./Reservas/SolicitudDePagoHotel?IdReserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>"><?php echo $solicitudes_sin_validar[$i]['id_solicitud']; ?></a>
                                      </td>
                                      <td class="text-center"><?php echo $solicitudes_sin_validar[$i]['fecha_solicitud']; ?></td>
                                      <td class="text-center">$ <?php echo number_format($solicitudes_sin_validar[$i]['cantidad_solicitada'], 2); ?></td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_sin_validar[$i]['prioridad'] == 1): ?>
                                          <span class="badge-status-danger">Alta</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Normal</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_sin_validar[$i]['estatus_admin'] == 1): ?>
                                          <span class="badge-status-success">Validada</span>
                                        <?php elseif ($solicitudes_sin_validar[$i]['estatus_admin'] == 2): ?>
                                          <span class="badge-status-danger">Rechazada</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_sin_validar[$i]['pagado'] == 1): ?>
                                          <span class="badge-status-success">Pagado</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        <?php
                        }


                          
                        $pri = new Principio;
                        $solicitudes_sin_firmar = $pri->solicitudes_pendientes_firma((int)$_SESSION['identidad']) ?? array();
                        $num_sol_sin_firmar = count($solicitudes_sin_firmar);
                        if ($num_sol_sin_firmar > 0) {
                        ?>
                          <div class="col-md-6 admin-section-card">
                            <div class="admin-section-header header-primary">
                              <h4 class="admin-section-title"><i class="fa fa-pencil-square-o"></i> Solicitudes Pendientes de Firma</h4>
                            </div>
                            <div class="admin-table-container">
                              <table class="table admin-modern-table">
                                <thead>
                                  <tr>
                                    <th class="text-center">Papeleta</th>
                                    <th class="text-center">Id Solicitud</th>
                                    <th class="text-center">Firma</th>
                                    <th class="text-center">Fecha</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-center">Prioridad</th>
                                    <th class="text-center">Estatus</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php for ($i = 0; $i < $num_sol_sin_firmar; $i++) { ?>
                                    <tr>
                                      <td class="text-center">
                                        <a href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $solicitudes_sin_firmar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar="><?php echo strtoupper($solicitudes_sin_firmar[$i]['oficina']) . "" . $solicitudes_sin_firmar[$i]['id_reservacion']; ?></a>
                                      </td>
                                      <td class="text-center">
                                        <a href="./Reservas/SolicitudDePagoHotel?IdReserva=<?php echo $solicitudes_sin_firmar[$i]['id_reservacion']; ?>"><?php echo $solicitudes_sin_firmar[$i]['id_solicitud']; ?></a>
                                      </td>
                                      <td class="text-center"><span class="badge-status-danger">Firma Solicitada</span></td>
                                      <td class="text-center"><?php echo $solicitudes_sin_firmar[$i]['fecha_solicitud']; ?></td>
                                      <td class="text-center">$ <?php echo number_format($solicitudes_sin_firmar[$i]['cantidad_solicitada'], 2); ?></td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_sin_firmar[$i]['prioridad'] == 1): ?>
                                          <span class="badge-status-danger">Alta</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Normal</span>
                                        <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                        <?php if ($solicitudes_sin_firmar[$i]['estatus_admin'] == 1): ?>
                                          <span class="badge-status-success">Validada</span>
                                        <?php elseif ($solicitudes_sin_firmar[$i]['estatus_admin'] == 2): ?>
                                          <span class="badge-status-danger">Rechazada</span>
                                        <?php else: ?>
                                          <span class="badge-status-warning">Pendiente</span>
                                        <?php endif; ?>
                                      </td>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        <?php
                        }
                        ?>
                      </div>
                  <?php
              } //validar area reservas y programador
            }
            ?>

            
                
        
         

           </div>
        </div>
      </div>
      
      <?php include('./App/Elementos/widget-cumpleanos.php'); ?>
      <div class='col-md-12'>
        <?php        
        if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'] ?? [], 111) !== false) 
        {
        ?>
              <div class="row">
                <div class="boton_hotelero col-md-5" onclick="location.href='./Reservas_Nacional/SolicitudesDeGrupoHoteles'">
                  <a href='./Reservas_Nacional/SolicitudesDeGrupoHoteles'>
                    <i class='fa fa-american-sign-language-interpreting'></i> 
                    <span>Solicitudes de Grupos</span>
                  </a>
                </div>
              </div>
        <?php
        }
        ?>
      </div>

        <!-- Container -->
        <div class='col-md-7' style='margin-bottom:40px;'>
          <div class="row">
            <!--gadgets grid -->
            <div class="admin-gadgets-grid">
              <?php            
               if (!$es_extranet && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0' && $_SESSION['ses_empleado'] !== false) 
               {
                  ?>                
                  <a target='_blank' href="./manual" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-rose">
                      <i class='fa fa-file-pdf-o'></i>
                    </div>
                    <span class="admin-gadget-label">Manual de Usuario</span>
                  </a>

                  <a href="./MailCotizacionesDeTours" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-amber">
                      <i class='fa fa-envelope'></i>
                    </div>
                    <span class="admin-gadget-label">Envío Info. Tours</span>
                  </a>

                  <a onclick="location.href='CalendarioImacop'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-blue">
                      <i class='fa fa-calendar'></i>
                    </div>
                    <span class="admin-gadget-label">Calendario Imacop</span>
                  </a>

                  <a onclick="location.href='ReporteAsistencias'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-indigo">
                      <i class='fa fa-calendar-check-o'></i>
                    </div>
                    <span class="admin-gadget-label">Asistencias</span>
                  </a>

                  <a onclick="location.href='Festejados'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-purple">
                      <i class='fa fa-gift'></i>
                    </div>
                    <span class="admin-gadget-label">Cumpleaños</span>
                  </a>

                  <a onclick="location.href='AniversariosCorporativos'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-emerald">
                      <i class='fa fa-graduation-cap'></i>
                    </div>
                    <span class="admin-gadget-label">Aniversario Corporativo</span>
                  </a>

                  <a onclick="location.href='NoticiasImacop'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-cyan">
                      <i class='fa fa-newspaper-o'></i>
                    </div>
                    <span class="admin-gadget-label">Noticias</span>
                  </a>

                  <a onclick="location.href='SalaJuntas'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-blue">
                      <i class='fa fa-desktop'></i>
                    </div>
                    <span class="admin-gadget-label">Salas de Juntas</span>
                  </a>

                  <a onclick="location.href='Agenda'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-emerald">
                      <i class='fa fa-address-book-o'></i>
                    </div>
                    <span class="admin-gadget-label">Directorio Telefónico</span>
                  </a>

                  <a onclick="location.href='Diccionario'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-amber">
                      <i class='fa fa-book'></i>
                    </div>
                    <span class="admin-gadget-label">Diccionario</span>
                  </a>

                  <a onclick="location.href='Organigrama'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-purple">
                      <i class='fa fa-pie-chart'></i>
                    </div>
                    <span class="admin-gadget-label">Organigrama</span>
                  </a>

                  <a target='_blank' onclick="location.href='PaquetesBodas'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-rose">
                      <i class='fa fa-heartbeat'></i>
                    </div>
                    <span class="admin-gadget-label">Bodas</span>
                  </a>

                  <?php if ($_SESSION['rol'] == 1): ?>
                  <a target='_blank' onclick="location.href='Servicios'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-cyan">
                      <i class='fa fa-plug'></i>
                    </div>
                    <span class="admin-gadget-label">API's Imacop</span>
                  </a>
                  <?php endif; ?>

                  <?php if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'] ?? [], 33) !== false): ?>
                  <a onclick="window.open('https://streamingmacop.herokuapp.com/emitir.html', '_blank')" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-indigo">
                      <i class='fa fa-video-camera'></i>
                    </div>
                    <span class="admin-gadget-label">Transmisión en Vivo</span>
                  </a>
                  <?php endif; ?>

                  <a onclick="location.href='Reportes'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-blue">
                      <i class='fa fa-folder-open'></i>
                    </div>
                    <span class="admin-gadget-label">Reportes</span>
                  </a>

                  <a target='_blank' onclick="location.href='Games'" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-amber">
                      <img style='width:36px; height:auto;' src='./img/imacop_games.png' alt="Juegos" />
                    </div>
                    <span class="admin-gadget-label">Imacop Juegos</span>
                  </a>                             

                  <a target='_blank' href="./QR" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-emerald">
                      <i class="fa fa-qrcode"></i>
                    </div>
                    <span class="admin-gadget-label">Generador de QR</span>
                  </a>

                  <a target='_blank' href="./Tarifarios_Especiales" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-purple">
                      <i class="fa fa-list-alt"></i>
                    </div>
                    <span class="admin-gadget-label">Tarifarios Especiales</span>
                  </a>

                  <a target='_blank' href="./sendAdvertising" class="admin-gadget-tile">
                    <div class="admin-gadget-icon icon-cyan">
                      <i class="fa fa-picture-o"></i>
                    </div>
                    <span class="admin-gadget-label">Envío Publicidad</span>
                  </a>
                  <?php
               }
              ?>
            </div>
          </div>
        </div>
        <!--Fin del Container -->

      <div class='col-md-5'>
        <!--GLOBALIZADOR-->
        <?php
          if (!$es_extranet && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0' && $_SESSION['ses_empleado'] !== false) 
          {
                ?>
                <div class='col-md-12'>
                  <div class="admin-booking-banner">
                    <a href='./Charter'>
                      <i class="fa fa-plane"></i> Reservar un Charter
                    </a>
                  </div>
                </div>
                <?php
          }
          if (!$es_extranet && !empty($_SESSION['ses_empleado']) && $_SESSION['ses_empleado'] != '0' && $_SESSION['ses_empleado'] !== false) 
          {
            if ((Helper::buscar_valor_en_array($_SESSION['mis_privilegios'] ?? [], 134) !== false)) {
            ?>
                <div class='col-md-12'>
                  <div class="admin-booking-banner">
                    <a href='./GlobalizadorTour/BuscarTourCircuitos'>
                      <i class="fa fa-globe"></i> Reservar un Tour
                    </a>
                  </div>
                </div>
              <?php
              }
              if ((Helper::buscar_valor_en_array($_SESSION['mis_privilegios'] ?? [], 132) !== false)) {
              ?>
                <div class='col-md-12'>
                  <div class='admin-globalizer-card'>
                    <h4 class='admin-globalizer-header'><i class="fa fa-search"></i> Globalizador</h4>
                    <?php
                    if (isset($_GET['id_reservacion'])) {
                    ?>
                      <div class="alert alert-warning alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        Tu reserva se generó correctamente, con el id <strong><a href='./Reservas/NuevaPapeleta?IdReserva=<?php echo $_GET['id_reservacion']; ?>'><?php echo $_GET['id_reservacion']; ?></a></strong>
                      </div>
                    <?php
                    }
                    ?>
                    <!--HOTEL -->
                    <form method='post' action='Globalizador/Resultados' autocomplete='off'>

                      <!-- Lista de Agencias -->
                      <datalist id="list_agencias">
                        <?php
                        $glob = new Globalizador;
                        $lista_agencias = $glob->listar_agencias();
                        for ($i = 0; $i < sizeof($lista_agencias); $i++) {
                        ?>
                          <option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
                          <?php
                        }
                          ?>
                      </datalist>
                      <div class="col-md-12">
                        <div id='div_agencia' class="form-group">
                          <div class="input-group">
                            <div class="input-group-addon"><b>Agencia: </b></div>
                            <input type="text" list='list_agencias' name='c_agencia' id='c_agencia' class="form-control" placeholder="Ingrese la Agencia">
                          </div>
                        </div>
                      </div>

                      <!-- Lista de Destinos -->
                      <datalist id="list_destinos">
                        <?php
                        $glob = new Globalizador;
                        $lista_destinos = $glob->listar_destinos();
                        for ($i = 0; $i < sizeof($lista_destinos); $i++) {
                        ?>
                          <option value="<?php echo $lista_destinos[$i]['nombre']; ?>">
                          <?php
                        }
                          ?>
                      </datalist>
                      <div class="col-md-12">
                        <div id='div_hotel' class="form-group">
                          <div class="input-group">
                            <div class="input-group-addon"><b>Destino: </b></div>
                            <input type="text" list='list_destinos' name='c_destino' id='c_destino' class="form-control" placeholder="Ingrese el Destino">
                          </div>
                        </div>
                      </div>

                      <!-- Fecha de Entrada -->
                      <div class="col-md-12">
                        <div class="form-group">
                          <div class="input-group">
                            <div class="input-group-addon"><b>Entrada: </b></div>
                            <input class='form-control' min='<?php echo $fecha_incial; ?>' name='c_fecha_entrada' id='c_fecha_entrada' type='date' />
                          </div>
                        </div>
                      </div>

                      <!-- Noches -->
                      <div class="col-md-12">
                        <div class="form-group">
                          <div class="input-group">
                            <div class="input-group-addon"><b>Noches:</b></div>
                            <input onkeyup='calcular_noches()' oninput='calcular_noches()' type='number' class='form-control' min="1" max='12' name='c_noches' id='c_noches' />
                          </div>
                        </div>
                      </div>

                      <!-- Fecha de Salida -->
                      <div class="col-md-12">
                        <div class="form-group">
                          <div class="input-group">
                            <div class="input-group-addon"><b>Salida: </b></div>
                            <input class='form-control' min="<?php echo $fecha_incial; ?>" name='c_fecha_salida' id='c_fecha_salida' type='date'>
                          </div>
                        </div>
                      </div>

                      <div class='row' style='margin:0px; padding:0px;'>
                        <div class="col-md-12">
                          <div class="form-group">
                            <div class="input-group">
                              <div class="input-group-addon"><b>Habitaciones:</b></div>
                              <select onchange='cargar_habitaciones()' name='c_habitaciones' id='c_habitaciones' class="form-control">
                                <option value=''>--Cuantas Habitaciones--</option>
                                <option value='1'>1</option>
                                <option value='2'>2</option>
                                <option value='3'>3</option>
                                <option value='4'>4</option>
                                <option value='5'>5</option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!--Div Habitaciones -->
                      <div class='row' id='div_habitaciones' style='margin:0px; padding:0px;'></div>

                      <div class='row text-center mt-2'>
                        <button type="submit" onclick='return validar_formulario()' name='b_buscar' class="btn-rpo-search">
                          <i class='glyphicon glyphicon-search'></i> Buscar Hoteles
                        </button>
                      </div>

                    </form>
                  </div><!-- ADMIN GLOBALIZER CARD -->
             <?php
              }
          }
        ?>
      </div><!--COL-MD-5 -->


      <div class='col-md-12'>
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
      </div>







      <!--******************************************************************************************** -->
      <?php require_once('gadgets.php');  ?>



    </div>
    <!-- /.container -->



    <!--Regresar al Inicio -->
    <?php
    require_once "./App/scripts.php";
    require_once('gadget_scripts.php');
    ?>
    <script src="<?php echo dominio; ?>/js/busqueda.js"></script>

</body>

</html>