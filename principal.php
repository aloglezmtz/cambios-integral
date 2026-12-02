<?php  

   //echo $_SERVER['DOCUMENT_ROOT']."/App/Configuracion/config.php";
   //require_once "./App/Configuracion/config.php";
   require_once "./App/Configuracion/config.php";   
   require_once 'Core/Principal.inc.php';
   require_once 'Core/Globalizador/class_globalizador.inc.php';
     
   //echo "antes";
   Conectar::seguridad();
   //echo "despues";

    /*$id_usuario =Helper::decryptCookieData($_COOKIE['identidad']);// $_SESSION['identidad'];
		echo "user = > ".$id_usuario;
		$cookie_value_from_browser = $_COOKIE['user_areas_privileges'];
		echo "<pre>" . htmlspecialchars($cookie_value_from_browser) . "</pre>";*/

   $fecha_actual=date("Y-m-d");
   $fecha_incial=Helper::sumar_dias($fecha_actual,1);
   

   if( isset($_GET['take']) && isset($_GET['reservation']) && $_SESSION['ses_empleado']!='0'){
      $pri=new Principio;
      $pri->tomar_reserva((int)$_GET['take'],(int)$_SESSION['ses_empleado'],$_GET['reservation']);
   }


   if(isset($_GET['denied']))
   {
      $pri=new Principio;
      $pri->rechazar_reserva((int)$_GET['denied']);
   }

   if(isset($_GET['steal']))
   {
      $pri=new Principio;
      $pri->stolen_reservation((int)$_GET['steal'],$_SESSION['ses_empleado']);//robado
   }


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php require_once "./App/metas.php"; ?>
  	<style>
  		.fullscreen-modal .modal-dialog { margin: 0;  margin-right: auto;  margin-left: auto;  width: 100%!important; border-radius:0px;	}
  		.fullscreen-modal .modal-body{border-radius:0px; height:87vh;	}
  		.btn-gadget >i{	color:#fff;	}
  		.fondo-lateral{ display:block; height: 100%;	border:1px solid #eee; background:#EEEEEE;	border-radius:10px;}
  		.tooltip.right {  padding: 0 5px;	  margin-left: 10px;	}
    	.radio-tile-group { width: 100%!important; height: auto; background: red; 	}
    	.radio-tile-group .input-container {  height: 14rem;  width: 33.3%;  float: left;  padding: 10px;   margin-top:10px;  margin-bottom: 5px; 	}
      .radio-tile{ padding-top: 20px;  background: #eee; height: 14rem; border-radius: 5px; cursor: pointer; color: #242424;   box-shadow:0 2.8px 2.2px rgba(0, 0, 0, 0.02),0 6.7px 5.3px rgba(0, 0, 0, 0.028), 0 12.5px 10px rgba(0, 0, 0, 0.035), 0 22.3px 17.9px rgba(0, 0, 0, 0.042), 0 41.8px 33.4px rgba(0, 0, 0, 0.05),   0 100px 80px rgba(0, 0, 0, 0.07); }
      .radio-tile:hover{ background: #fff; }
      @media only screen and (max-width: 600px) {
        .radio-tile-group .input-container { height: 14rem; width:50%; } }
      .mb-5{ margin-bottom: 50px; }
      .well { background: #EEEEEE; box-shadow: 0 2.8px 2.2px rgba(0, 0, 0, 0.02),0 6.7px 5.3px rgba(0, 0, 0, 0.028), 0 12.5px 10px rgba(0, 0, 0, 0.035),  0 22.3px 17.9px rgba(0, 0, 0, 0.042),  0 41.8px 33.4px rgba(0, 0, 0, 0.05), 0 100px 80px rgba(0, 0, 0, 0.07);    }
      .fondo-lateral{box-shadow: 0 2.8px 2.2px rgba(0, 0, 0, 0.02), 0 6.7px 5.3px rgba(0, 0, 0, 0.028), 0 12.5px 10px rgba(0, 0, 0, 0.035), 0 22.3px 17.9px rgba(0, 0, 0, 0.042),  0 41.8px 33.4px rgba(0, 0, 0, 0.05),  0 100px 80px rgba(0, 0, 0, 0.07);   }
      .boton_hotelero{
        background: #fff;
        height: 80px;
        margin-top:10px;
        border-radius: 5px;
        padding-top: 10px;
        padding-left: 40px;
        box-shadow:0 2.8px 2.2px rgba(0, 0, 0, 0.02),0 6.7px 5.3px rgba(0, 0, 0, 0.028), 0 12.5px 10px rgba(0, 0, 0, 0.035), 0 22.3px 17.9px rgba(0, 0, 0, 0.042), 0 41.8px 33.4px rgba(0, 0, 0, 0.05),   0 100px 80px rgba(0, 0, 0, 0.07);
      }
      .boton_hotelero a{   font-size:20px!important;        font-weight: bold;        color:#222!important;    }
      .boton_hotelero:hover{  border-left: 4px solid #CE222C;   }
      .buscardor_web{ border:2px solid #eee; width: 280px; border-radius: 15px; margin:auto auto; }
      .form-sin-clase{ border: none; background: none;  }
      .mt-2{ margin-top:20px;  }
	  </style>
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
    <div class="container text-center no-margin">

      <!--WELCOME  -->
      <div class='col-md-12'>

          <!--NAVEGADORES -->
          <div class='col-md-12  mb-5'>
            <div class="panel" style='margin:0px; padding:0px;'>
            <div class="panel-body" style='background:none;'>

              <?php 
                //echo " TIPO DE USUARIO: ".strtoupper($_SESSION['ses_tipo_empleado']);
                if($_SESSION['identidad']=="1" || $_SESSION['identidad']=="3" || $_SESSION['identidad']=="479" || $_SESSION['identidad']=="322" )
                {
                  ?>
                    <div class='col-md-12 text-center'>

                      <table class='table'>                        
                        <tbody>
                          <tr>
                            <td class='text-center'>
                              Actualizar Agencias: &nbsp;
                              <a target='_blank' href='http://agentes.imacop.com.mx/cron/imacop_load_agencies' class='btn btn-success btn-xs'>Ejecutar</a>
                            </td>                            
                            <td class='text-center'>
                              Enviar Mail de Reservas en TL: &nbsp;
                              <a target='_blank' href='./Crons/avisar_via_mail_reservas_tl.php' class='btn btn-success btn-xs'>Ejecutar</a>
                            </td>
                            <td class='text-center'>
                              Cancelar Reservas Tours en TL: &nbsp;
                              <a target='_blank' href='./Crons/cancelar_reservas_tl.php' class='btn btn-success btn-xs'>Ejecutar</a>
                            </td>
                          </tr>
                          <tr>
                            <td class="text-center">
                              Sincronizar Agentes con XPC: &nbsp;
                             <a target='_blank' href='https://nuevo.sistemaimacop.com.mx/Crons/sincronizar_agentes_xpc.php' class='btn btn-success btn-xs'>Ejecutar</a>                            
                            </td>
                            <td>
                              Actualizar Agencias Rest 
                              <a class='btn btn-success btn-xs' target='_blank' href='https://agentes.imacop.com.mx/imacop/sincronizarAgencias'>Ejecutar</a>
                            </td>
                            <td>
                              Revisar Logs de Reservas ejmp: IMC-GDL53290 en compras
                              <a class='btn btn-success btn-xs' target='_blank' href='https://backoffice.imacop.com.mx/backoffice/xml_explorer/logs'>Revisar</a>
                            </td>
                          </tr>
                          <tr>
                            <td class='text-center'>
                              Crear formulario de postman apartir de request: &nbsp;
                              <a target='_blank' href='./GenerateBulkEdit' class='btn btn-success btn-xs'>Generar</a>
                            </td> 
                            <td></td>
                            <td></td>
                          </tr>
                        </tbody>
                      </table>   
                      
                     
                      
                    </div>                     
                  <?php
                }
              ?>







              <?php
              if(isset($_SESSION['ses_empleado']))
              {              
               
                //if($_SESSION['ses_empleado']==1){ $id_employer=90; }else
                $id_employer=$_SESSION['ses_empleado'];
                $pri=new Principio;
                $num_reservas_tl=$pri->get_reservas_en_tl((int)$id_employer);
                //$num_tl=count($reservas_tl);
                if($num_reservas_tl>0)
                {
                    ?>
                      <div class='col-md-12' >
                          <div class="marcador_tl" style='background:#dfdfdf!important; border:1px dashed #D93649;'>
                              <span class="texto_sans"> Tienes </span> <span class="texto_sans" style='background:#000; color:#fff; border-radius:12px; padding-left:5px; padding-right:5px;'><?php echo $num_reservas_tl; ?></span><span class="texto_sans"> Reservas en Tiempo Limite</span>
                              <br />
                            <!--Listado TL -->
                            <a href="./Reservas/MisReservaciones?c_buscar_id_reserva=&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=<?php echo date("Y-m-d"); ?>&c_buscar_clave_confirmacion=&c_buscar_localizador=&b_buscar=" class="btn btn-primary">REVISAR</a>
                           
                           
                            <!--Listado TL -->
                          </div>
                        </div>
                        <!-- seccion de Notificacion de  tiempos limites -->
                    <?php
                  }//si hay tl
                }//si es empleado
              ?>


              <!-- Tomar las Reservas sin Atender-->
              <?php                  
                if(isset($_SESSION['ses_empleado']))
                {
                           
                    //?Saber si tienes reservas asignadas
                    /*
                    $pri=new Principio;
                    $reservas_asignadas=$pri->listar_reservas_por_asignar((int)$_SESSION['identidad']);                  
                    $num_reservas_asignadas=count($reservas_asignadas);
                    if($num_reservas_asignadas>0)
                    {              
                        ?>
                          <div class="jumbotron" >    
                              <h4>Tus Reservas Asignadas </h4>
                              <hr>
                              <table class="table">
                                <thead>
                                    <tr>
                                      <th class='text-center' >Id Reservaciòn</th>
                                      <th class='text-center' >Agencia</th>
                                      <th class='text-right' >Accion </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                      for($i=0;$i<$num_reservas_asignadas;$i++)
                                      {
                                        ?>
                                        <tr>
                                          <td class='text-center'><?php echo $reservas_asignadas[$i]['id_reservacion']; ?></td>
                                          <td class='text-center'><?php echo $reservas_asignadas[$i]['agencia']; ?></td>
                                          <td class='text-right'>
                                            <a style='width:90px' href='./Home?take=<?php echo $reservas_asignadas[$i]['id']; ?>&reservation=<?php echo $reservas_asignadas[$i]['id_reservacion']; ?>' class='btn btn-primary btn-sm'>Tomar</a>
                                            <a style='width:90px' href='./Home?denied=<?php echo $reservas_asignadas[$i]['id']; ?>' class='btn btn-danger btn-sm'>Rechazar</a>
                                          </td>
                                        </tr>
                                        <?php
                                      }
                                    ?>
                                </tbody>
                              </table>
      
                          </div>
                        <?php
                    }
                    */


                    //!NACIONAL INTERNACIONAL ONLINE ,SUPER USUARIO
                    if($_SESSION['ses_area']=='4' || $_SESSION['ses_area']=='5' || $_SESSION['ses_area']=='3' || $_SESSION['ses_area']=='1' )
                    {                      
                      
                      /*$pri=new Principio;
                      $reservas_sin_tomar=$pri->listar_reservas_sin_tomar((int)$_SESSION['ses_oficina']);
                      $num_reservas_sin_tomar=count($reservas_sin_tomar);
                      //echo  "n = ".$num_reservas_sin_tomar;
                      if($num_reservas_sin_tomar>0)
                      {                     
                        ?>
                          <div class="jumbotron">  
                              <h4>Reservas Disponibles (Sin Usuario Asignado) </h4>
                              <hr>
                              <table class="table">
                                <thead>
                                    <tr>
                                      <th class='text-center' >Id Reservaciòn</th>                                    
                                      <th class='text-center' >Agencia</th>
                                      <th class='text-center' >T.L</th>
                                      <th class='text-right' >Accion </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                      for($i=0;$i<$num_reservas_sin_tomar;$i++)
                                      {
                                            /*$as=new Principio();
                                            $asignada=$as->buscar_Asignacion($reservas_sin_tomar[$i]['id_reservacion']);
                                            if($asignada==1)
                                            {
                                                continue;
                                            }*/
                                            /*
                                        ?>
                                        <tr>
                                          <td class='text-center'><span class='texto_sans'><?php echo $reservas_sin_tomar[$i]['id_reservacion']; ?></span></td>
                                          <td class='text-center'><span class='texto_sans'><?php echo $reservas_sin_tomar[$i]['agencia']; ?></span></td>                                        
                                          <td class='text-center'>
                                            <?php 

                                              $fecha_comparacion=Helper::restar_dias($reservas_sin_tomar[$i]['fecha_limite'],1);
                                              if($fecha_comparacion<=$fecha_actual)
                                              {
                                                echo "<span class='texto_sans texto_rojo'>".$reservas_sin_tomar[$i]['fecha_limite']."</span>"; 
                                              }
                                              else
                                              {
                                                echo $reservas_sin_tomar[$i]['fecha_limite']; 
                                              }
                                            ?>
                                          </td>
                                          <td class='text-right'>
                                            <a style='width:90px' href='./Home?steal=<?php echo $reservas_sin_tomar[$i]['id_reservacion']; ?>' class='btn btn-primary btn-sm'>Tomar</a>
                                          </td>
                                        </tr>
                                        <?php
                                      }
                                    ?>
                                </tbody>
                              </table>
    
                          </div>
                        <?php
                      }*/

                      ?>
                      <div class="row" style="background:#eee; border-radius:10px; ">
                          <?php
                            $pri=new Principio;
                            $pagos_sin_validar=$pri->pagos_pendientes_agente((int)$_SESSION['identidad'])??array();
                            $num_pagos_sin_validar=count($pagos_sin_validar);
                              if($num_pagos_sin_validar>0)
                              {                        
                                
                                ?>                              
                                  <div class="col-md-6" style="border-right:2px solid #eee; max-height:400px; overflow-y:scroll">
                                      <div class="col-12 text-center">
                                        <h4>Pagos de Agencia pendientes de Validar por Administracion</h4>
                                      </div>
                                      <div class="table-responsive">
                                        <table class="table">
                                          <thead>
                                            <tr>                                             
                                              <th>
                                                Papeleta
                                              </th>
                                              <th>
                                                  Id Pago
                                              </th>
                                              <th>
                                                Fecha deposito
                                              </th>
                                              <th>
                                                Hora Pago
                                              </th>
                                              <th>
                                                Monto
                                              </th>
                                              <th>
                                                Prioridad
                                              </th>
                                              <th>
                                                Estatus
                                              </th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <?php
                                              for($i=0;$i<$num_pagos_sin_validar;$i++)
                                              {
                                                ?>
                                                  <tr>
                                                    <td>
                                                      <a class="texto_sans texto_negritas" href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $pagos_sin_validar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar=" ><?php echo strtoupper($pagos_sin_validar[$i]['oficina'])."".$pagos_sin_validar[$i]['id_reservacion']; ?></a> 
                                                    </td>
                                                    <td>                                                        
                                                        <a class="texto_sans texto_negritas" href="./Reservas/Pagos?IdReserva=<?php echo $pagos_sin_validar[$i]['id_reservacion']; ?>"><?php echo $pagos_sin_validar[$i]['id_pago']; ?></a>
                                                    </td>                                                   
                                                    <td>
                                                      <?php echo $pagos_sin_validar[$i]['fecha_deposito']; ?>
                                                    </td>
                                                    <td>
                                                      <?php echo $pagos_sin_validar[$i]['hora_pago']; ?>
                                                    </td>
                                                    <td>
                                                      <?php echo $pagos_sin_validar[$i]['deposito_total']; ?>
                                                    </td>
                                                    <td>
                                                    <?php 
                                                        if($pagos_sin_validar[$i]['prioridad']==1)
                                                        {
                                                            ?>
                                                            <span class="label label-danger">Alta</span>
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                          ?>
                                                          <span class="label label-warning">Normal</span>
                                                          <?php
                                                        }
                                                      ?>
                                                    </td>
                                                    <td>                                       
                                                        <span class="label label-warning">Pendiente</span>                                        
                                                    </td>
                                                  </tr>
                                                <?php
                                              }
                                            ?>
                                          </tbody>
                                        </table>
                                      </div>                                     
                                   </div> 
                                <?php                              
                              }





                              $pri=new Principio;
                              $solicitudes_sin_validar=$pri->solicitudes_pendientes_agente((int)$_SESSION['identidad'])??array();
                              $num_sol_sin_validar=count($solicitudes_sin_validar);
                              if($num_sol_sin_validar>0)
                              {
                                ?>
                                <div class="col-md-6 max-height:400px; overflow-y:scroll">
                                    <div class="col-12 text-center">
                                      <h4>Solicitudes de pago a Proveedor pendientes de Pagar</h4>
                                    </div>
                                    <div class="table-responsive">
                                      <table class="table">
                                          <thead>
                                            <tr>
                                            <th class="text-center">
                                                Papeleta
                                              </th>
                                              <th class="text-center">
                                                Id Solicitud
                                              </th> 
                                              <th class="text-center">
                                                Fecha solicitud
                                              </th>                                  
                                              <th class="text-center">
                                                Cantidad Solicitada
                                              </th>
                                              <th class="text-center">
                                                Prioridad
                                              </th>
                                              <th class="text-center">
                                                Validación Admin
                                              </th>
                                              <th class="text-center">
                                                Pagado
                                              </th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <?php
                                              for($i=0;$i<$num_sol_sin_validar;$i++)
                                              {
                                                ?>
                                                  <tr>
                                                    <td class="text-center">
                                                      <a class="texto_sans texto_negritas" href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar=" ><?php echo strtoupper($solicitudes_sin_validar[$i]['oficina'])."".$solicitudes_sin_validar[$i]['id_reservacion']; ?></a> 
                                                    </td>
                                                    <td class="text-center">
                                                        
                                                        <a class="texto_sans texto_negritas" href="./Reservas/SolicitudDePagoHotel?IdReserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>"><?php echo $solicitudes_sin_validar[$i]['id_solicitud']; ?></a>
                                                    </td> 
                                                    <td class="text-center">
                                                      <?php echo $solicitudes_sin_validar[$i]['fecha_solicitud']; ?>
                                                    </td>                                       
                                                    <td class="text-center">
                                                      $ <?php echo number_format($solicitudes_sin_validar[$i]['cantidad_solicitada'],2); ?>
                                                    </td>
                                                    <td class="text-center">
                                                      <?php 
                                                          if($solicitudes_sin_validar[$i]['prioridad']==1)
                                                          {
                                                              ?>
                                                              <span class="label label-danger">Alta</span>
                                                              <?php
                                                          }
                                                          else
                                                          {
                                                            ?>
                                                            <span class="label label-warning">Normal</span>
                                                            <?php
                                                          }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                      <?php 
                                                          if($solicitudes_sin_validar[$i]['estatus_admin']==1)
                                                          {
                                                              ?>
                                                              <span class="label label-success">Validada</span>
                                                              <?php
                                                          }
                                                          else if($solicitudes_sin_validar[$i]['estatus_admin']==2)
                                                          {
                                                              ?>
                                                              <span class="label label-danger">Rechazada</span>
                                                              <?php
                                                          }
                                                          else
                                                          {
                                                            ?>
                                                            <span class="label label-warning">Pendiente</span>
                                                            <?php
                                                          }
                                                        ?>
                                                    </td>      
                                                    <td class="text-center">
                                                      <?php 
                                                          if($solicitudes_sin_validar[$i]['pagado']==1)
                                                          {
                                                              ?>
                                                              <span class="label label-success">Pagado</span>
                                                              <?php
                                                          }
                                                          else if($solicitudes_sin_validar[$i]['pagado']==0)
                                                          {
                                                              ?>
                                                              <span class="label label-warning">Pendiente</span>
                                                              <?php
                                                          }                                                          
                                                        ?>
                                                    </td>       
                                                  </tr>
                                                <?php
                                              }
                                            ?>
                                          </tbody>
                                        </table>
                                    </div>
                                      
                                </div> 
                                <?php
                              }      
                              
                              
                              $pri=new Principio;
                              $solicitudes_sin_firmar=$pri->solicitudes_pendientes_firma((int)$_SESSION['identidad'])??array();
                              $num_sol_sin_firmar=count($solicitudes_sin_firmar);
                              if($num_sol_sin_firmar>0)
                              {
                                ?>
                                <div class="col-md-6 max-height:400px; overflow-y:scroll">
                                    <div class="col-12 text-center">
                                      <h4>Solicitudes de pago pendientes de Firma</h4>
                                    </div>
                                    <div class="table-responsive">
                                      <table class="table">
                                          <thead>
                                            <tr>
                                              <th class="text-center">
                                                Papeleta
                                              </th>
                                              <th class="text-center">
                                                Id Solicitud
                                              </th>
                                              <th class="text-center">
                                                Sol. Firma
                                              </th>                                            
                                              <th class="text-center">
                                                Fecha solicitud
                                              </th>                                  
                                              <th class="text-center">
                                                Cantidad Solicitada
                                              </th>
                                              <th class="text-center">
                                                Prioridad
                                              </th>
                                              <th class="text-center">
                                                Estatus Admin
                                              </th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                            <?php
                                              for($i=0;$i<$num_sol_sin_firmar;$i++)
                                              {
                                                ?>
                                                  <tr>
                                                    <td class="text-center">
                                                      <a class="texto_sans texto_negritas" href="./Reservas/BuscarPapeleta?c_buscar_id_reserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar=" ><?php echo strtoupper($solicitudes_sin_validar[$i]['oficina']) ."". $solicitudes_sin_validar[$i]['id_reservacion']; ?></a> 
                                                    </td>
                                                    <td class="text-center">
                                                        
                                                        <a class="texto_sans texto_negritas" href="./Reservas/SolicitudDePagoHotel?IdReserva=<?php echo $solicitudes_sin_validar[$i]['id_reservacion']; ?>"><?php echo $solicitudes_sin_validar[$i]['id_solicitud']; ?></a>
                                                    </td>
                                                    <td>
                                                      <span class="label label-danger">Solicitaste Firma</span>
                                                    </td>                                                   
                                                    <td class="text-center">
                                                      <?php echo $solicitudes_sin_firmar[$i]['fecha_solicitud']; ?>
                                                    </td>                                       
                                                    <td class="text-center">
                                                      $ <?php echo number_format($solicitudes_sin_firmar[$i]['cantidad_solicitada'],2); ?>
                                                    </td>
                                                    <td class="text-center">
                                                      <?php 
                                                          if($solicitudes_sin_firmar[$i]['prioridad']==1)
                                                          {
                                                              ?>
                                                              <span class="label label-danger">Alta</span>
                                                              <?php
                                                          }
                                                          else
                                                          {
                                                            ?>
                                                            <span class="label label-warning">Normal</span>
                                                            <?php
                                                          }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                      <?php 
                                                          if($solicitudes_sin_firmar[$i]['estatus_admin']==1)
                                                          {
                                                              ?>
                                                              <span class="label label-success">Validada</span>
                                                              <?php
                                                          }
                                                          else if($solicitudes_sin_firmar[$i]['estatus_admin']==2)
                                                          {
                                                              ?>
                                                              <span class="label label-danger">Rechazada</span>
                                                              <?php
                                                          }
                                                          else
                                                          {
                                                            ?>
                                                            <span class="label label-warning">Pendiente</span>
                                                            <?php
                                                          }
                                                        ?>
                                                    </td>          
                                                  </tr>
                                                <?php
                                              }
                                            ?>
                                          </tbody>
                                        </table>
                                    </div>
                                      
                                </div> 
                                <?php
                              }      

                             
                      ?>
                      </div>
                    <?php

                    }//validar area reservas y programador

                }                  
              ?>


           

              
              <div class='col-md-12 mt-2 text-center'>               
                  <span>BUSCAR EN INTERNET</span>
                  <div class="input-group buscardor_web">
                    <div class="input-group-addon form-sin-clase"><i class='fa fa-search'></i></div>
                    <input type="text" name="c_buscar_motor" id="c_buscar_motor" class="form-control form-sin-clase" onkeypress="if (event.keyCode == 13) enviar_formulario('')" placeholder="escribe aqui ...">
                  </div>                   
              </div>
                
            </div>
          </div>

      </div>


      <div class='col-md-12'>
        <?php
          if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],111)!==false )
          {
            //ADMINISTRADOR DE SOLICITUDES DE class_solicitudes_grupos
            ?>
            <div class="row">
                <div class="boton_hotelero col-md-5"   >
                  <a  class='pull-left' href='./Reservas_Nacional/SolicitudesDeGrupoHoteles'>
                    <i class='fa fa-american-sign-language-interpreting fa-2x pull-left'></i> Solicitudes de Grupos
                  </a>
                </div>
                <div class='col-md-2'></div>
                <div class="boton_hotelero col-md-5"   >
                  <a  class='pull-left' href='./Reservas_Nacional/SolicitudesDeGrupoAlianzaHoteles'>
                    <i class='fa fa fa-group fa-2x pull-left'></i> Solicitudes de Grupo en Alianza
                  </a>
                </div>


                <div class="boton_hotelero col-md-5"   >
                  <a  class='pull-left' href='./Online/TarifasDeOportunidad'>
                    <i class='fa fa-asterisk fa-2x pull-left'></i> Tarifas de Oportunidad
                  </a>
                </div>
                <div class='col-md-2'></div>
            </div>
            <?php
          }
        ?>
      </div>


			<!-- Container -->
			<div class='col-md-7' style='margin-bottom:40px;'>
        <div class="row">
            <!--gadgets -->
            <div class="radio-tile-group">
              <?php
                if(isset($_SESSION['ses_empleado']))
                {
                  ?>    
                      <?php
                      if($_SESSION['ses_oficina']==1)  //$_SESSION['ses_empleado']!=0
                      {
                        ?>
                      

                          <a target='_blank' href="./manual" >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='	fa fa-file-pdf-o fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Manual de Usuario</label>
                              </div>
                            </div>
                          </a>


                          <a href="./MailCotizacionesDeTours" >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='	fa fa-envelope fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Envio de Info. Tours</label>
                              </div>
                            </div>
                          </a>


                          <a onclick="location.href='CalendarioImacop' " >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-calendar fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Calendario <br /> Imacop</label>
                              </div>
                            </div>
                          </a>

                          <a onclick="location.href='ReporteAsistencias' " >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-calendar fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Reporte de Asistencias</label>
                              </div>
                            </div>
                          </a>


                          <a onclick="location.href='Festejados'">
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-gift fa-3x fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Cumpleaños</label>
                              </div>
                            </div>
                          </a>

                          <!--Aniversario -->
                          <a onclick="location.href='AniversariosCorporativos'">
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-graduation-cap fa-3x fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Aniversario Corporativo</label>
                              </div>
                            </div>
                          </a>



                          <!--Noticias -->
                          <a onclick="location.href='NoticiasImacop'">
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-newspaper-o fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Noticias</label>
                              </div>
                            </div>
                          </a>


                          <!--Sala de Juntas -->
                          <a onclick="location.href='SalaJuntas'">
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-desktop fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Salas</label>
                              </div>
                            </div>
                          </a>


                          <!-- Agenda Telefonica -->
                          <a onclick="location.href='Agenda'">
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-address-book-o fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label">Directorio Telefonico</label>
                              </div>
                            </div>
                          </a>


                          <!-- Diccionario -->
                          <a onclick="location.href='Diccionario'">
                            <div class="input-container">
                              <div class="radio-tile">
                                <div class="icon walk-icon">
                                  <i class='fa fa-book fa-3x texto_negro'></i>
                                </div>
                                <label for="walk" class="radio-tile-label">Diccionario</label>
                              </div>
                            </div>
                          </a>




                          <!-- Organigrama -->
                          <a onclick="location.href='Organigrama'">
                          <div class="input-container">
                            <div class="radio-tile">
                            <div class="icon walk-icon">
                            <i class='fa fa-pie-chart fa-3x texto_negro'></i>
                            </div>
                            <label for="walk" class="radio-tile-label">Organigrama</label>
                            </div>
                          </div>
                          </a>


                          <!-- Comida Rapido -->
                          <!--<a  onclick="location.href='ComidaRapida'" >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-cutlery fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label"> Comida Rapida</label>
                              </div>
                            </div>
                          </a>-->

                          <!-- Servicios Imacop -->
                          <a target='_blank' onclick="location.href='PaquetesBodas'" >
                            <div class="input-container">
                              <div class="radio-tile">
                              <div class="icon walk-icon">
                              <i class='fa fa-heartbeat fa-3x texto_negro'></i>
                              </div>
                              <label for="walk" class="radio-tile-label"> Bodas</label>
                              </div>
                            </div>
                          </a>

                          <?php
                            if($_SESSION['rol']==1)
                            {
                              ?>
                                <!-- Servicios Imacop -->
                                <a target='_blank' onclick="location.href='Servicios'" >
                                  <div class="input-container">
                                    <div class="radio-tile">
                                    <div class="icon walk-icon">
                                    <i class='fa fa-plug fa-3x texto_azul'></i>
                                    </div>
                                    <label for="walk" class="radio-tile-label "> <span class='texto_azul'>Api's Imacop</span></label>
                                    </div>
                                  </div>
                                </a>
                              <?php
                              }
                          ?>


                          <?php
                          #validacion de privilegio trasmision
                          if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],33)!==false)
                          {
                            ?>
                              <!-- Servicios Imacop -->
                              <a onclick="location.href='https://streamingmacop.herokuapp.com/emitir.html', '_blank'" >
                                <div class="input-container">
                                  <div class="radio-tile">
                                  <div class="icon walk-icon">
                                  <i class='fa fa-video-camera fa-3x texto_azul'></i>
                                  </div>
                                  <label for="walk" class="radio-tile-label "> <span class='texto_azul'>Trasmisión en Vivo</span></label>
                                  </div>
                                </div>
                              </a>
                            <?php
                          }
                          ?>
                          


                          <!-- Reportes Imacop -->
                          <a onclick="location.href='Reportes'" >
                          <div class="input-container">
                            <div class="radio-tile">
                            <div class="icon walk-icon">
                            <i class='fa fa-folder-open fa-3x texto_azul'></i>
                            </div>
                            <label for="walk" class="radio-tile-label "> <span class='texto_azul'>Reportes</span></label>
                            </div>
                          </div>
                          </a>
                        


                          <!-- Imacop Games-->
                          <a target='_blank' onclick="location.href='Games'" >
                          <div class="input-container">
                            <div class="radio-tile">
                            <div class="icon walk-icon">
                            <img style='width:60px;' src='./img/imacop_games.png' />
                            </div>
                            <label for="walk" class="radio-tile-label "> <span class='texto_azul'>Imacop Juegos</span></label>
                            </div>
                          </div>
                          </a>


                      

                        <?php
                      }//oficina gdl              
                }
              ?>

              <a target='_blank' href="./QR" >
                <div class="input-container">
                  <div class="radio-tile">
                    <div class="icon walk-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-qr-code" viewBox="0 0 16 16">
                        <path d="M2 2h2v2H2V2Z"/>
                        <path d="M6 0v6H0V0h6ZM5 1H1v4h4V1ZM4 12H2v2h2v-2Z"/>
                        <path d="M6 10v6H0v-6h6Zm-5 1v4h4v-4H1Zm11-9h2v2h-2V2Z"/>
                        <path d="M10 0v6h6V0h-6Zm5 1v4h-4V1h4ZM8 1V0h1v2H8v2H7V1h1Zm0 5V4h1v2H8ZM6 8V7h1V6h1v2h1V7h5v1h-4v1H7V8H6Zm0 0v1H2V8H1v1H0V7h3v1h3Zm10 1h-1V7h1v2Zm-1 0h-1v2h2v-1h-1V9Zm-4 0h2v1h-1v1h-1V9Zm2 3v-1h-1v1h-1v1H9v1h3v-2h1Zm0 0h3v1h-2v1h-1v-2Zm-4-1v1h1v-2H7v1h2Z"/>
                        <path d="M7 12h1v3h4v1H7v-4Zm9 2v2h-3v-1h2v-1h1Z"/>
                      </svg>
                    </div>
                    <label for="walk" class="radio-tile-label">Generador de Qr</label>
                  </div>
                </div>
              </a>


              <a target='_blank' href="./Tarifarios_Especiales" >
                <div class="input-container">
                  <div class="radio-tile">
                    <div class="icon walk-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-list-columns-reverse" viewBox="0 0 16 16">
                          <path fill-rule="evenodd" d="M0 .5A.5.5 0 0 1 .5 0h2a.5.5 0 0 1 0 1h-2A.5.5 0 0 1 0 .5m4 0a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1h-10A.5.5 0 0 1 4 .5m-4 2A.5.5 0 0 1 .5 2h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m-4 2A.5.5 0 0 1 .5 4h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m-4 2A.5.5 0 0 1 .5 6h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 0 1h-8a.5.5 0 0 1-.5-.5m-4 2A.5.5 0 0 1 .5 8h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 0 1h-8a.5.5 0 0 1-.5-.5m-4 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1h-10a.5.5 0 0 1-.5-.5m-4 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5m-4 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m4 0a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
                        </svg>
                    </div>
                    <label for="walk" class="radio-tile-label">Tarifarios Especiales</label>
                  </div>
                </div>
              </a>

            </div>
        </div>   
			</div>
			<!--Fin del Container -->


			<div class='col-md-5'>
          

          <!--GLOBALIZADOR-->
          <?php
            
                //if((Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],133)!==false))
                //{
                  ?>
                    <div class='col-md-12'>
                      <div class="well"  >
                        <a class='text_charter' href='./Charter'>
                          Reservar un Charter
                        </a>
                      </div>
                    </div>
                  <?php
                //}
			       if(isset($_SESSION['ses_empleado']))
             {
                if((Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],134)!==false))
                {
                  ?>
                    <div class='col-md-12'>
                    <div class="well"  >
                      <a class='text_charter' href='./GlobalizadorTour/BuscarTourCircuitos'>
                        Reservar un Tour
                      </a>
                    </div>
                  </div>
                  <?php
                }
                if((Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],132)!==false))
                {
                  ?>
                    <div class='col-md-12'>
                    <div class='fondo-lateral text-center' >
                      <h2 class='titulo' >Globalizador</h2>
                      <?php
                        if(isset($_GET['id_reservacion']))
                        {
                          ?>
                          <div class="alert alert-warning alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                             Tu reserva se genero correctamente ,con el id <strong><a href='./Reservas/NuevaPapeleta?IdReserva=<?php echo $_GET['id_reservacion']; ?>'><?php echo $_GET['id_reservacion']; ?></a></strong>
                          </div>
                          <?php
                        }
                      ?>
                        <!--HOTEL -->
                        <form  method='post' action='Globalizador/Resultados' autocomplete='off'>

                           <!-- Lista de Agencias -->
                           <datalist id="list_agencias">
                            <?php
                              $glob=new Globalizador;
                              $lista_agencias=$glob->listar_agencias();
                              for($i=0;$i<sizeof($lista_agencias);$i++)
                              {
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
                                <input type="text" list='list_agencias'  name='c_agencia' id='c_agencia' class="form-control" placeholder="Ingrese la Agencia">
                              </div>
                            </div>
                          </div>



                           <!-- Lista de Destinos -->
                           <datalist id="list_destinos">
                            <?php
                              $glob=new Globalizador;
                              $lista_destinos=$glob->listar_destinos();
                              for($i=0;$i<sizeof($lista_destinos);$i++)
                              {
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
                                <input type="text" list='list_destinos'  name='c_destino' id='c_destino' class="form-control" placeholder="Ingrese el Destino">
                              </div>
                            </div>
                          </div>



                          <!-- Fecha de Entrada -->
                          <div class="col-md-12">
                            <div class="form-group">
                              <div class="input-group">
                                <div class="input-group-addon"><b>Entrada: </b></div>
                                  <input class='form-control' min='<?php echo $fecha_incial;?>' name='c_fecha_entrada' id='c_fecha_entrada'  type='date'/>
                              </div>
                            </div>
                          </div>


                          <!-- Noches -->
                          <div class="col-md-12">
                            <div class="form-group">
                              <div class="input-group">
                                <div class="input-group-addon">Noches:</div>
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
                                  <div class="input-group-addon">Habitaciones:</div>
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
                          <div class='row' id='div_habitaciones' style='margin:0px; padding:0px;' ></div>

                          <div class='row' >
                            <button type="submit"  onclick='return validar_formulario()' name='b_buscar' class="btn btn-default"><span class='glyphicon glyphicon-search'></span> &nbsp;&nbsp;Buscar&nbsp;&nbsp; </button>
                            <br />
                            <br />
                          </div>

                      </form>
                    </div><!-- FONDO LATERAL -->
                  </div><!-- COL-12 -->
                  <?php
                }

            }
          ?>
			 </div><!--COL-MD-5 -->


			<div class='col-md-12'>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
					<br/>
			</div>







			<!--******************************************************************************************** -->
			<?php		require_once('gadgets.php');	?>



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
