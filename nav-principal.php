<noscript>
	<META HTTP-EQUIV="Refresh" CONTENT="0;URL=../NoScript">
</noscript>
<?php	
	    require_once($_SERVER['DOCUMENT_ROOT'].'/Core/Otros/Class_Navegador.inc.php');

		//echo $identidadUser." ".$empleadoCookie;

		//!GeTypeExchange
		$nv=new Navegador;
		$exchange=$nv->obtenerTipoDeCambio();

		/*
		if($identidadUser==1){
			print_r($exchange);
		}
		*/
		//echo $_COOKIE['user_areas_privileges'];

		$cookie_rol=Helper::decryptCookieData($_COOKIE['rol'])??0;
		$identidadUser=Helper::decryptCookieData($_COOKIE['identidad'])??0;
		$empleadoCookie=Helper::decryptCookieData($_COOKIE['ses_empleado']);
		$puestoCookie=Helper::decryptCookieData($_COOKIE['ses_puesto']);

		$areasCookie=json_decode($_COOKIE['user_areas_privileges'], true);
		$privilegiosCookie=$_SESSION['mis_privilegios'];
		
		/*if($identidadUser==1)
		{
			echo "<pre>
			",print_r($privilegiosCookie),"
			</pre>";
		}*/
		function convertirSegundos($life) {							
			$expiration_timestamp = $life;
			$current_timestamp = time();

			if ($expiration_timestamp > $current_timestamp) {
				$remaining_seconds = $expiration_timestamp - $current_timestamp;

				$days = floor($remaining_seconds / (86400));
				$remaining_seconds %= 86400;

				$hours = floor($remaining_seconds / (3600));
				$remaining_seconds %= 3600;

				$minutes = floor($remaining_seconds / 60);
				$seconds = $remaining_seconds % 60;

				echo "Tu 'Session' vence en  <strong> {$days} días, {$hours} horas, {$minutes} minutos y {$seconds} segundos. </strong>";
			} 		
		}


		//!TIEMPO DE VIDA DE SESSION
		$life=Helper::decryptCookieData($_COOKIE['Life']);
		

		$num_areas=0;
		if(isset($cookie_rol))
		{			
			/*echo "<pre>
			",print_r($areasCookie),"
			</pre>";*/
			/*echo "<pre>
			",print_r($privilegiosCookie),"
			</pre>";*/
						
			//echo "bus= ".Helper::buscar_valor_en_array($privilegiosCookie,200);
			//var_dump(Helper::buscar_valor_en_array($privilegiosCookie,200));
			?>

			<style>
				.sesion_div
				{
					background-color: rgba(0,0,0,0.7);
					color:#fff;
					height: 50px;
					border-top-left-radius: 5px;
					border-top-right-radius: 5px;
					width: 400px;
					text-align: center;					
					position: fixed;
					z-index: 9999;
					bottom: 0px;
					left: 50%;
					transform: translateX(-50%);
					
				}
			</style>
			<div class="sesion_div">
				<?php echo convertirSegundos($life); ?>
			</div>

			<!-- Navigation -->
			<nav class="navbar navbar-imacop navbar-fixed-top" role="navigation">
				<div class="container">
					<!-- Brand and toggle get grouped for better mobile display -->
					<div class="navbar-header">
						<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#menu_colapsado">
							<span class="sr-only">Toggle navigation</span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
						<a data-toggle="tooltip" data-placement="bottom" title='Volver al Inicio' class="navbar-brand" href='Home' style='padding:0px;' href="#">
						<img src="img/logo_nav.png"  alt="">
						</a>
					</div>
					<!-- Collect the nav links, forms, and other content for toggling -->
					<div class="collapse navbar-collapse" id="menu_colapsado">
						<ul class="nav navbar-nav"  style='padding:0px;'>
							<li>
								<a class='li_nav' id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span class="caret"></span> Módulos de Trabajo</a>
											<ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
												<?php												
													$nav=new Navegador();
													$areas=$nav->set_Areas();
													$num_areas=count($areas);
													if($num_areas>0)
													{														
														for($i=0;$i<$num_areas;$i++)
														{
															if(isset($areasCookie))
															{
																//echo $areasCookie[$i]['id_area']." == ".$areas[$i]['id_area'];
																if($areasCookie[$i]['id_area']==$areas[$i]['id_area'] && $areasCookie[$i]['permitidos']>0)
																{
																	?>
																		<li>
																			<a data-toggle="modal" data-target="#mdl_area_<?php echo $areas[$i]['id_area']; ?>" style='font-weight:bold;' href="#"><span class='glyphicon glyphicon-triangle-right'></span> <?php echo str_replace("_"," ",$areas[$i]['nombre']); ?> </a>
																		</li>
																	<?php
																}
															}
														}
													}
												?>
											</ul>
							</li>
						</ul>
						<ul class="nav navbar-nav navbar-right"  style='padding:0px;'>

							<?php
								if(isset($empleadoCookie))
								{
									if($empleadoCookie!=0)
									{
										?>
											<li>
												<a class='li_nav' id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span class="caret"></span>&nbsp;Accesos Rapidos Reservas</a>
												<ul class="dropdown-menu" aria-labelledby="dropdownMenu2">
													<li class='disabled'>
														<a  class='li_nav texto_sans ' style="font-weight:bold; font-size:11px;">
															Reservas
															<br>
															----------------------------------------
														</a>
													</li>
													<?php																	
															if(Helper::buscar_valor_en_array($privilegiosCookie,51)!==false)
															{
																?>
																	<li>
																		<a style='font-weight:bold;' href="Reservas/NuevaPapeleta" class='li_nav' >&nbsp;Generar una Reserva &nbsp;&nbsp;&nbsp;&nbsp;</a>
																	</li>
																<?php
															}
															//mis privilegios
															if(Helper::buscar_valor_en_array($privilegiosCookie,50)!==false)
															{
																?>
																<li>
																	<a style='font-weight:bold;' href="Reservas/BuscarPapeleta?c_buscar_id_reserva=&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_agente=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_rh_tipo_contrato=Todo&c_buscar_estatus=Todos&b_buscar=" class='li_nav' >&nbsp;Buscar Reserva &nbsp;&nbsp;&nbsp;&nbsp;</a>
																</li>
																<?php
															}
															//mis Reservaciones
															if(Helper::buscar_valor_en_array($privilegiosCookie,52)!==false)
															{
																?>
																<li>
																	<a style='font-weight:bold;' href="Reservas/MisReservaciones?c_buscar_id_reserva=&c_buscar_nombre_pax=&c_buscar_agencia=&c_buscar_hotel=&c_buscar_fecha_reserva=&c_buscar_fec_entrada=&c_buscar_fecha_limite_hotel=&c_buscar_fecha_limite_agencia=&c_buscar_clave_confirmacion=&c_buscar_localizador=&c_buscar_estatus=Todos&b_buscar=" class='li_nav' >&nbsp;Mis Reservaciones &nbsp;&nbsp;&nbsp;&nbsp;</a>
																</li>
																<?php
															}
															//mis Reservaciones = 52
															
														?>

													<?php
														if(Helper::buscar_valor_en_array($privilegiosCookie,63)!==false)
														{
															?>
															<li>
																<a style='font-weight:bold;' href="Reservas/MisCharters" class='li_nav' >&nbsp;Mis Charters &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
													?>

												
													
												
													<li>
														<a style='font-weight:bold;' href="/Overs" class='li_nav' >&nbsp;Tabla de Overs &nbsp;&nbsp;&nbsp;&nbsp;</a>
													</li>
													
													

													<li class='disabled'>
														<a class='li_nav texto_sans' style="font-weight:bold; font-size:11px;">
															Solicitudes
															<br>
															----------------------------------------
														</a>																	
													</li>

													<?php
														if(Helper::buscar_valor_en_array($privilegiosCookie,21)!==false)
														{
															?>
															<li>
																<a style='font-weight:bold;' href="./ReporteDeSolicitudesSinPagos" class='li_nav' >&nbsp;Solicitudes sin Pago Ligado &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
													
														if(Helper::buscar_valor_en_array($privilegiosCookie,52)!==false)
														{
															?>
															<li>
																<a class='li_nav' style='font-weight:800!important;' href="Reservas/SolicitudesPendientesProveedor"  >&nbsp;Solicitudes de Pago Pendientes &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
															
													?>

													<li class='disabled'>
														<a class='li_nav texto_sans' style="font-weight:bold; font-size:11px;">
															Tarifas
															<br>
															----------------------------------------
														</a>
													</li>
													<?php
														if(Helper::buscar_valor_en_array($privilegiosCookie,41)!==false)
														{
															?>
															<li>
																<a style='font-weight:bold;' href="Reservas_Nacional/Tarifario" class='li_nav' >&nbsp;Tarifario Hoteles &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
												
														if(Helper::buscar_valor_en_array($privilegiosCookie,63)!==false)
														{
															?>
															<li>
																<a style='font-weight:bold;' href="Reservas_Nacional/TarifarioTours" class='li_nav' >&nbsp;Tarifario Tours &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
													
														if(Helper::buscar_valor_en_array($privilegiosCookie,74)!==false)
														{
															?>
															<li>
																<a style='font-weight:bold;' href="Reservas_Nacional/SuperTarifas" class='li_nav' >&nbsp;HotDeals &nbsp;&nbsp;&nbsp;&nbsp;</a>
															</li>
															<?php
														}
													?>
													<li>
														<a style='font-weight:bold;' href="../ConsultaDeDocumentos" class='li_nav' >&nbsp;Tarifas Riu&nbsp;&nbsp;&nbsp;&nbsp;</a>
													</li>
													<li>
														<a style='font-weight:bold;' href="/PromocionesEspeciales" class='li_nav' >&nbsp;Promociones Especiales &nbsp;&nbsp;&nbsp;&nbsp;</a>
													</li>
													<li>
														<a style='font-weight:bold;' href="Reservas/BuscadorDeOfertas" class='li_nav' >&nbsp;Buscador de Tarifas Economicas &nbsp;&nbsp;&nbsp;&nbsp;</a>
													</li>																
													<li>
														<a target='_blank' style='font-weight:bold;' href="/TarifaDeOportunidad" class='li_nav' >&nbsp;Tarifas de Oportunidad &nbsp;&nbsp;&nbsp;&nbsp;</a>
													</li>


												</ul>
											</li>
										<?php
									}
								}
							?>


							<li>
								<a class='li_nav' id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span class="caret"></span>&nbsp;<?php echo ucwords($_SESSION['usuario']); ?> </a>
								<ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
									<?php
										if(isset($empleadoCookie))
										{

											if($empleadoCookie!=0)
											{
												?>
												<li><a style='font-weight:bold;' href="SolicitarPrestamo"><i class="fa fa-money text-green" aria-hidden="true"></i>&nbsp; Solicitar un Prestamo </a></li>
												<li><a style='font-weight:bold;' href="SolicitarPermiso"><i class="fa fa-calendar texto_naranja " aria-hidden="true"></i>&nbsp; Solicitar un Permiso </a></li>
												<?php
											}

											if(isset($puestoCookie))
											{
												if($puestoCookie=="Gerente"){
													?>
													<li><a style='font-weight:bold;'  href="SolicitarGasto"><i class="fa fa-handshake-o texto_azul" aria-hidden="true"></i>&nbsp; Solicitud de Gasto </a></li>
													<?php
												}
											}
										}
									?>
									<li role="separator" class="divider"></li>
									<li><a style='font-weight:bold;' href="Configuracion/Usuario"><span class='glyphicon glyphicon-cog texto_azul'></span> &nbsp;Configuracion </a></li>
									<li><a style='font-weight:bold;' href="Configuracion/Sessions"><span class='glyphicon glyphicon-dashboard'></span> &nbsp;Control de Sesiones </a></li>

									<li><a style='font-weight:bold;' onclick="location.href='cerrar_session.php'" href="#"><span style='color:#ff4444;' class='glyphicon glyphicon-off'></span> Cerrar Session</a></li>
								</ul>
							</li>
							<?php

								$num_alert_prestamos=0;
								$num_alert_permisos=0;
								$num_alert_sol_gasto=0;
								$num_notificaciones=0;

								if(isset($empleadoCookie))
								{
									if($empleadoCookie!=0  ) /*son son empleados y de roles especificos*/
									{													
										
										if(isset($empleadoCookie)){
											$pri=new Principio();
											$num_alert_prestamos=$pri->verificar_alertas_prestamos((int)$empleadoCookie)??00;
											$num_notificaciones+=$num_alert_prestamos;
										}

										if(isset($empleadoCookie)){
											$pri=new Principio();
											$num_alert_permisos=$pri->verificar_alertas_permisos((int)$empleadoCookie)??00;
											$num_notificaciones+=$num_alert_permisos;
										}


										if(isset($empleadoCookie)  &&  $puestoCookie=="Gerente" ){
											$pri=new Principio();
											$num_alert_sol_gasto=$pri->verificar_solicitudes_gasto((int)$empleadoCookie);
											$num_notificaciones+=$num_alert_sol_gasto;
										}
											
									}
								}
								$total_notificaciones =$num_notificaciones;
							?>
							<li>
								<a class='li_nav' id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span class="caret"></span>&nbsp;<span style='background:#fff; color:#000;' class="badge"><?php echo $num_notificaciones; ?></span>&nbsp;<i class='fa fa-bell'></i> </a>
								<ul class="dropdown-menu" aria-labelledby="dropdownMenu3">
									<?php													
										if($num_notificaciones<=0)
										{
											?><li><a>No Hay Notificaciones</a></li><?php
										}
										else
										{
											if($num_alert_prestamos>0){
												?><li><a  onclick="javascript:location.href='SolicitarPrestamo'"> # Solicitudes de Prestamo <span class="badge"> <?php echo $num_alert_prestamos; ?></span> </a></li><?php
											}
											if($num_alert_permisos>0)
											{
												if($_SESSION['ses_area']==10)
												{
													?>
													<li><a  onclick="javascript:location.href='./Recursos_Humanos/PermisosEspeciales'"> # Solicitudes de Permisos <span class="badge"> <?php echo $num_alert_permisos; ?></span> </a></li>
													<?php
												}
												else
												{
													?>
													<li><a  onclick="javascript:location.href='SolicitarPermiso'"> # Solicitudes de Permisos <span class="badge"> <?php echo $num_alert_permisos; ?></span> </a></li>
													<?php
												}															
											}
											if($num_alert_sol_gasto>0){
												?><li><a  onclick="javascript:location.href='SolicitarGasto'"> # Solicitudes de Gastos <span class="badge"> <?php echo $num_alert_sol_gasto; ?></span> </a></li><?php
											}
										}													
									?>
								</ul>
							</li>
							<!--
							<li>
								<a class='li_nav' onclick="javascript:location.href='Notificaciones'"  id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true"><span style='background:#fff; color:#000;' class="badge"><?php echo $total_notificaciones; ?></span>&nbsp;<i class='	fa fa-comments'></i> </a>
							</li>-->
						</ul>
						<form class="navbar-form navbar-left">
							<div class="form-group">
								<input onfocus="limpiar_bus_modulo()" oninput="buscar_menu(this.value);" type="text" list='list_menu_modulos_permitidos' id='c_bus_seleccionada' name='c_bus_seleccionada' class="form-control input-sm" placeholder="Buscar"/>
								<datalist id='list_menu_modulos_permitidos'>
										<?php
											for($i=0;$i<sizeof($areas);$i++)
											{
												$nav=new Navegador();
												$modulos=$nav->get_privilegios($areas[$i]['id_area'],$cookie_rol);#asignar resultado a nuevo array
												#Listar Modulos
												if(sizeof($modulos)>0)
												{

													for($j=0;$j<sizeof($modulos);$j++)
													{
														?>
															<option value='<?php echo $areas[$i]['nombre']; ?>/<?php echo $modulos[$j]['ruta'];  ?>'></option>
														<?php
													}
												}
											}
										?>
								</datalist>
								<script>
									function buscar_menu(value)
									{
										//console.log(value);
										var modulo=value;
										//validar lista grupos
										var modulos=$("#list_menu_modulos_permitidos").find("option[value='"+modulo+"']");
										//si se encuentra dentro de la lista
										if(modulos !=null && modulos.length>0){
											//console.log('si existe');
												document.location.href=''+value;
										}
										/*else{
											console.log('no existe');
										}*/
									}
									function limpiar_bus_modulo(){document.getElementById('c_bus_seleccionada').value="";}
								</script>
							</div>
						</form>
					</div>
					<!-- /.navbar-collapse -->
				</div>
				<!-- /.container -->
			</nav>
			<?php
				if($identidadUser==1)
				{
					?>
					<!--
					<div class='luzOscuro text-center'>
							<div class="btn-group">
								<button type="button" onclick='prender()' class="btn btn-white"><i class='fa fa-sun-o'></i> Light</button>
								<button type="button" onclick='apagar()' class="btn btn-white"><i class='fa fa-moon-o'></i>Dark</button>
							</div>
					</div>
					-->

					<div class='exchangeType text-center'>						
						<div class="btn-group">
							<?php echo isset($exchange[0]['fecha']) ? $exchange[0]['fecha'] : ""; ?> | 
							<span class='texto_sans texto_negritas'>USD</span> | 
							<?php echo isset($exchange[0]['valor']) ? $exchange[0]['valor'] : ""; ?>
						</div>
					</div>
					<?php
				}
			?>
			<!--
			
			-->

		<?php
			#Generar los Modals
			if($num_areas>0)
			{
					#Listar Areas
					for($i=0;$i<sizeof($areas);$i++)
					{
						?>
						<!-- Modal Largo -->
						<div class="modal fade" id="mdl_area_<?php echo $areas[$i]['id_area']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
						  <div class="modal-dialog modal-lg" role="document">
							<div class="modal-content">
							  <div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h4 class="modal-title" id="myModalLabel"><?php echo str_replace("_"," ",$areas[$i]['nombre']); ?></h4>
							  </div>
							  <div class="modal-body">

								<div class="row">
								<?php
								#Instancia Nueva para reiniciar Arrays y no acumular
								$nav=new Navegador();
								#Instancia del Navegador
								$modulos=$nav->get_privilegios($areas[$i]['id_area'],$cookie_rol);#asignar resultado a nuevo array
								$numero_modulos=count($modulos);
								#Listar Modulos
								if($numero_modulos>0)
								{

									for($j=0;$j<$numero_modulos;$j++)
									{
										?>

										  <div class="col-xs-12 col-md-4">
												<a class='menu_modal' href='<?php echo $areas[$i]['nombre']; ?>/<?php echo $modulos[$j]['ruta'];  ?>' class="thumbnail">
													<i style='color:#fff;' class="fa fa-caret-right " aria-hidden="true"></i><span style='font-size:12px;'>  <?php echo $modulos[$j]['nombre']; ?></span>
												</a>
										  </div>

										<?php
									}
								}
								else
								{
									echo "<center>No Puedes ver Ninguno de Estos Elementos<br> <b>!Necesitas Privilegios</b></center>";
								}
								?>
								</div>	<!--fin row -->
							  </div>
							  <div class="modal-footer">
								<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
							  </div>
							</div>
						  </div>
						</div>

						<?php
					}//ciclo
			}//validacion # areas


		}//validar si existe la sesion de rol
?>
