<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],42)===false){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$pagina=(int)($_GET['pagina']??0);
	$buscar=$_GET['bus']??'Nada';
	$parametro=trim((string)($_GET['param']??"Todos"));
	$qs='bus='.urlencode($buscar).'&param='.urlencode($parametro);


	function generarContrasena(int $longitud = 6): string {
		$caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+=-`~[]\{}|;\':",./<>?';
		$longitudCaracteres = strlen($caracteres);
		$contraseña = '';
		for ($i = 0; $i < $longitud; $i++) {
			$indiceAleatorio = rand(0, $longitudCaracteres - 1);
			$contraseña .= $caracteres[$indiceAleatorio];
		}
		return $contraseña;
	}
	

	// ---- Cumpleaños----
	if(!function_exists('agcum_normalizar_fecha')){

		function agcum_normalizar_fecha($f){
			$f=trim((string)$f);
			if($f===''){ return null; }
			$d=DateTime::createFromFormat('Y-m-d',$f);
			if(!$d || $d->format('Y-m-d')!==$f || $f>date('Y-m-d')){ return false; }
			return $f;
		}
	}
	if(!function_exists('agcum_guardar_por_correo')){
		function agcum_guardar_por_correo($correo,$fecha_raw){
			try{
				$fecha=agcum_normalizar_fecha($fecha_raw);
				if($fecha===false || $fecha===null || trim((string)$correo)===''){ return; }
				$st=mysqli_prepare(Conectar::con(),"UPDATE agentes SET fecha_nacimiento=? WHERE correo=?");
				if($st){ mysqli_stmt_bind_param($st,'ss',$fecha,$correo); mysqli_stmt_execute($st); mysqli_stmt_close($st); }
			}catch(\Throwable $e){ /* alta*/ }
		}
	}


	if(isset($_GET['id']))
	{
			//echo "se va modificar la contraseña <br>";
				$id_modificar=$_GET['id'];
				$age=new Agente;
				$registro=$age->obtener_registro($id_modificar);

				$id_agencia=Conectar::limpiar_entero($id_modificar);
				$crud=new Crud();
				$resultado=$crud->select("agencias.id_oficina")->from("agentes")->leftjoin("agencias","agencias.id_agencia","agentes.id_agencia")
				->where(" agentes.id_agente='{$id_agencia}' ")->execute();
				if($resultado){ $lista=$crud->listar($resultado); }
				$id_oficina=$lista[0]['id_oficina']??0;

				

				//echo "<pre>",print_r($registro),"</pre>";

				$pass=generarContrasena();
				//echo $pass;
				//?Modificar el Password
				$age=new Agente;
				$age->modificar_password($id_modificar,$pass);

				//!Enviar correos de Confirmación
				require_once("../../Core/PHPMailer/PHPMailer.php");
				require_once("../../Core/PHPMailer/OAuth.php");
				require_once("../../Core/PHPMailer/Exception.php");
				require_once("../../Core/PHPMailer/POP3.php");
				require_once("../../Core/PHPMailer/SMTP.php");
				//!ENVIAR CREDENCIALES AL AGENTE
				$mail = new PHPMailer\PHPMailer\PHPMailer();
				$mail->SMTPOptions = array(
				'ssl' => array(
							'verify_peer' => false,
							'verify_peer_name' => false,
							'allow_self_signed' => true
						)
				);

				$mail->IsSMTP();
				$mail->SMTPDebug = 0;
				$mail->SMTPAuth = true;
				$mail->CharSet = 'UTF-8';
				$mail->Encoding = 'base64';
				$mail->Host = "mail.imacoptour.com"; 
				$mail->Username = "pagosgdl3@imacoptour.com"; 
				$mail->Password = "z2Grem#71*7"; 
				$mail->Port = 9025; 
				$mail->From = "pagosgdl3@imacoptour.com";
				$mail->FromName = "Entrega de Credenciales";
						
																		
									
				$user  = $registro[0]['correo'];
				$password  = $pass;
				$nombre  = $registro[0]['nombre'];

				//echo $user ." ".$password." ".$nombre;exit;

				//!correo del agente	 
				$mail->AddAddress($user);
				
				if($id_oficina==1){ //!si la agencia es de GDL
					$mail->AddAddress("lorenzoggdl@imacoptour.com");//!mandar una original y copia
					$mail->AddAddress("diegoyogo7@gmail.com");//!mandar una original y copia
					$mail->AddAddress("albertomfe@gmail.com");//!mandar una original y copia
				}

				if($id_oficina==7)
				{
					$mail->AddAddress("germanislp@imacoptour.com");//!mandar una original y copia
					//$mail->AddAddress("enrique.espinoza.er@gmail.com");//!mandar una original y copia
				}

				
				//$mail->AddCC("lorenzoggdl@imacoptour.com");

				$template="
					<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
					<html dir='ltr' xmlns='http://www.w3.org/1999/xhtml' xmlns:o='urn:schemas-microsoft-com:office:office' lang='es' style='padding:0;Margin:0'>
						<head>
						<meta charset='UTF-8'>
						<meta content='width=device-width, initial-scale=1' name='viewport'>
						<meta name='x-apple-disable-message-reformatting'>
						<meta http-equiv='X-UA-Compatible' content='IE=edge'>
						<meta content='telephone=no' name='format-detection'>
						<title>confirmacion</title><!--[if (mso 16)]>
							<style type='text/css'>
								a {text-decoration: none;}
							</style>
							<![endif]--><!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--><!--[if gte mso 9]>
							<noscript>
									<xml>
									<o:OfficeDocumentSettings>
									<o:AllowPNG></o:AllowPNG>
									<o:PixelsPerInch>96</o:PixelsPerInch>
									</o:OfficeDocumentSettings>
									</xml>
							</noscript>
							<![endif]--><!--[if mso]>
							<xml>
								<w:WordDocument xmlns:w='urn:schemas-microsoft-com:office:word'>
								<w:DontUseAdvancedTypographyReadingMail></w:DontUseAdvancedTypographyReadingMail>
								</w:WordDocument>
							</xml>
							<![endif]-->


							<style type='text/css'>
								#outlook a {
									padding:0;
								}
								.ExternalClass {
									width:100%;
								}
								.ExternalClass,
								.ExternalClass p,
								.ExternalClass span,
								.ExternalClass font,
								.ExternalClass td,
								.ExternalClass div {
									line-height:100%;
								}
								.w {
									mso-style-priority:100!important;
									text-decoration:none!important;
								}
								a[x-apple-data-detectors] {
									color:inherit!important;
									text-decoration:none!important;
									font-size:inherit!important;
									font-family:inherit!important;
									font-weight:inherit!important;
									line-height:inherit!important;
								}
								.a {
									display:none;
									float:left;
									overflow:hidden;
									width:0;
									max-height:0;
									line-height:0;
									mso-hide:all;
								}
								@media only screen and (max-width:600px) {p, ul li, ol li, a { line-height:150%!important } h1, h2, h3, h1 a, h2 a, h3 a { line-height:120%!important } h1 { font-size:30px!important; text-align:left } h2 { font-size:26px!important; text-align:left } h3 { font-size:20px!important; text-align:left } h1 a { text-align:left }  h2 a { text-align:left }  h3 a { text-align:left }   .be p, .be ul li, .be ol li, .be a { font-size:14px!important }    *[class='gmail-fix'] { display:none!important }        .r table, .s, .t, .u, .v { width:100%!important } .o table, .p table, .q table, .o, .q, .p { width:100%!important; max-width:600px!important }  .adapt-img { width:100%!important; height:auto!important }      .h { padding-bottom:20px!important }           }
								@media screen and (max-width:384px) {.mail-message-content { width:414px!important } }
							</style>

						</head>

						<body style='font-family:arial, helvetica neue, helvetica, sans-serif;width:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0'>
							<div dir='ltr' class='es-wrapper-color' lang='es' style='background-color:#EFEFEF'><!--[if gte mso 9]>
									<v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'>
										<v:fill type='tile' color='#efefef'></v:fill>
									</v:background>
								<![endif]-->

								<table class='es-wrapper' width='100%' cellspacing='0' cellpadding='0' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#EFEFEF'>
									<tr style='border-collapse:collapse'>
									<td valign='top' style='padding:0;Margin:0'>
									<table cellpadding='0' cellspacing='0' class='o' align='center' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%'>
										<tr style='border-collapse:collapse'>
										<td class='r' align='center' style='padding:0;Margin:0'>
										<table class='bd' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;width:600px' cellspacing='0' cellpadding='0' align='center' role='none'>
											<tr style='border-collapse:collapse'>
											<td align='left' style='padding:0;Margin:0;padding-left:30px;padding-right:30px'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0;font-size:0px'><img class='adapt-img' src='https://rctxim.stripocdn.email/content/guids/CABINET_28c580bbe029219da0a0accd652825bf/images/logo_5P0.png' alt='' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic' width='200' height='117'></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
										</table></td>
										</tr>
									</table>
									<table cellpadding='0' cellspacing='0' class='p' align='center' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top'>
										<tr style='border-collapse:collapse'>
										<td align='center' style='padding:0;Margin:0'>
										<table class='be' cellspacing='0' cellpadding='0' align='center' bgcolor='#ecebeb' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#ecebeb;width:600px' role='none'>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:27px;color:#333333;font-size:18px;text-align:center'><strong>CREDENCIALES DE ACCESO</strong></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:24px;color:#333333;font-size:16px'></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#989393;font-size:14px'>Imacop Tour Corporation te informa del cambio de contraseña&nbsp;</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:25.5px;color:#ba4946;font-size:17px;text-align:center'><b>Tu&nbsp;Credencial</b></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:25.5px;color:#ba4946;font-size:17px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>


											<tr style='border-collapse:collapse'>												
												<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
													
													<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
														<tr style='border-collapse:collapse'>
														<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
														<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
															<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Bienvenido</p></td>
															</tr>
														</table></td>
														</tr>
													</table>
													<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
														<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0;width:260px'>
																<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
																	<tr style='border-collapse:collapse'>
																		<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$nombre."</strong></p></td>
																	</tr>
																</table>
															</td>
														</tr>
													</table>
												</td>
											</tr>


											<tr style='border-collapse:collapse'>												
												<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
													
													<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
														<tr style='border-collapse:collapse'>
														<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
														<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
															<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Usuario</p></td>
															</tr>
														</table></td>
														</tr>
													</table>
													<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
														<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0;width:260px'>
																<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
																	<tr style='border-collapse:collapse'>
																		<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$user."</strong></p></td>
																	</tr>
																</table>
															</td>
														</tr>
													</table>
												</td>
											</tr>



											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Contraseña</p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$password."</strong></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#2180df;font-size:14px'><strong>PLATAFORMAS PERMITIDAS PARA CREDENCIAL</strong></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#fff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Facturacion en Linea</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://facturacion.imacoponline.com/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Certificación Riu Expert</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://riuexpert.com/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Certificación Bodas</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://weddingfest.com.mx/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Cotizador de Grupos</strong>: https://nuevo.sistemaimacop.com.mx/MundoImacop/Evento/Login</p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:16.5px;color:#333333;font-size:11px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
										</table></td>
										</tr>
									</table></td>
									</tr>
								</table>
							</div>
						</body>
					</html>
				";

				$mail->isHTML(true);
				$mail->Subject = "Entrega de Credenciales"; 					
				$mail->Body = $template; 
				$exito = $mail->Send(); 
				if($exito){ 
					echo "<script>alert(' se envio el Correo.. ');</script>";
				}
				echo "<script>window.location='../Ventas/Agentes?pagina={$pagina}&correcto=6&{$qs}#mytable';</script>";
	}



	if(isset($_POST['b_guardar'])){
		$age=new Agente;
		$respuesta=$age->guardar($pagina,$buscar,$parametro);

		//echo count($respuesta);
		//print_r($respuesta);exit;

		if(count($respuesta)>0)
		{
				//guarda la fecha de nacimiento de agente nuevo
				agcum_guardar_por_correo($respuesta['usuario']??($_POST['c_correo']??''),$_POST['c_fecha_nacimiento']??'');

				$agencia=$_POST['c_agencia'];
				$sql="SELECT id_agencia,id_oficina from agencias where nombre='".$agencia."'";
				$resultado=mysqli_query(Conectar::con(),$sql);
				$row=mysqli_fetch_array($resultado);
				$agencia=$row['id_agencia'];				
				$id_oficina=$row['id_oficina']??0;

				
				

				//!Enviar correos de Confirmación
				require_once("../../Core/PHPMailer/PHPMailer.php");
				require_once("../../Core/PHPMailer/OAuth.php");
				require_once("../../Core/PHPMailer/Exception.php");
				require_once("../../Core/PHPMailer/POP3.php");
				require_once("../../Core/PHPMailer/SMTP.php");
				//!ENVIAR CREDENCIALES AL AGENTE
				$mail = new PHPMailer\PHPMailer\PHPMailer();
				$mail->SMTPOptions = array(
				'ssl' => array(
							'verify_peer' => false,
							'verify_peer_name' => false,
							'allow_self_signed' => true
						)
				);

				$mail->IsSMTP();
				$mail->SMTPDebug = 0;
				$mail->SMTPAuth = true;
				$mail->CharSet = 'UTF-8';
				$mail->Encoding = 'base64';
				$mail->Host = host_mail; //"mail.testimacop.com"; // A RELLENAR. Aquí pondremos el SMTP a utilizar. Por ej. mail.midominio.com
				$mail->Username = user_name_mail; //"imacop@testimacop.com"; // A RELLENAR. Email de la cuenta de correo. ej.info@midominio.com La cuenta de correo debe ser creada previamente.
				$mail->Password = password_user_mail; //"oNxCHqTk?M[Q"; // A RELLENAR. Aqui pondremos la contraseña de la cuenta de correo
				$mail->Port = port_mail; // Puerto de conexión al servidor de envio.
				$mail->From = account_mail; //"imacop@testimacop.com"; // A RELLENAR Desde donde enviamos (Para mostrar). Puede ser el mismo que el email creado previamente.
				$mail->FromName = "Avisos Imacop,Entrega de Credenciales"; //"Imacop Tour Corporation"; //A RELLENAR Nombre a mostrar del remitente.
						

				

				$user  = $respuesta['usuario'];
				$password  = $respuesta['password'];
				$nombre  = $respuesta['nombre'];


				//!correo del agente	 
				$mail->AddAddress($user);	

				//echo $id_ofricina;
				if($id_oficina==1){ //!si la agencia es de GDL					
					$mail->AddAddress("lorenzoggdl@imacoptour.com");//!mandar una original y copia
					$mail->AddAddress("diegoyogo7@gmail.com");//!mandar una original y copia
					$mail->AddAddress("albertomfe@gmail.com");//!mandar una original y copia
				}				


				$template="
					<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
					<html dir='ltr' xmlns='http://www.w3.org/1999/xhtml' xmlns:o='urn:schemas-microsoft-com:office:office' lang='es' style='padding:0;Margin:0'>
						<head>
						<meta charset='UTF-8'>
						<meta content='width=device-width, initial-scale=1' name='viewport'>
						<meta name='x-apple-disable-message-reformatting'>
						<meta http-equiv='X-UA-Compatible' content='IE=edge'>
						<meta content='telephone=no' name='format-detection'>
						<title>confirmacion</title><!--[if (mso 16)]>
							<style type='text/css'>
								a {text-decoration: none;}
							</style>
							<![endif]--><!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--><!--[if gte mso 9]>
							<noscript>
									<xml>
									<o:OfficeDocumentSettings>
									<o:AllowPNG></o:AllowPNG>
									<o:PixelsPerInch>96</o:PixelsPerInch>
									</o:OfficeDocumentSettings>
									</xml>
							</noscript>
							<![endif]--><!--[if mso]>
							<xml>
								<w:WordDocument xmlns:w='urn:schemas-microsoft-com:office:word'>
								<w:DontUseAdvancedTypographyReadingMail></w:DontUseAdvancedTypographyReadingMail>
								</w:WordDocument>
							</xml>
							<![endif]-->


							<style type='text/css'>
								#outlook a {
									padding:0;
								}
								.ExternalClass {
									width:100%;
								}
								.ExternalClass,
								.ExternalClass p,
								.ExternalClass span,
								.ExternalClass font,
								.ExternalClass td,
								.ExternalClass div {
									line-height:100%;
								}
								.w {
									mso-style-priority:100!important;
									text-decoration:none!important;
								}
								a[x-apple-data-detectors] {
									color:inherit!important;
									text-decoration:none!important;
									font-size:inherit!important;
									font-family:inherit!important;
									font-weight:inherit!important;
									line-height:inherit!important;
								}
								.a {
									display:none;
									float:left;
									overflow:hidden;
									width:0;
									max-height:0;
									line-height:0;
									mso-hide:all;
								}
								@media only screen and (max-width:600px) {p, ul li, ol li, a { line-height:150%!important } h1, h2, h3, h1 a, h2 a, h3 a { line-height:120%!important } h1 { font-size:30px!important; text-align:left } h2 { font-size:26px!important; text-align:left } h3 { font-size:20px!important; text-align:left } h1 a { text-align:left }  h2 a { text-align:left }  h3 a { text-align:left }   .be p, .be ul li, .be ol li, .be a { font-size:14px!important }    *[class='gmail-fix'] { display:none!important }        .r table, .s, .t, .u, .v { width:100%!important } .o table, .p table, .q table, .o, .q, .p { width:100%!important; max-width:600px!important }  .adapt-img { width:100%!important; height:auto!important }      .h { padding-bottom:20px!important }           }
								@media screen and (max-width:384px) {.mail-message-content { width:414px!important } }
							</style>

						</head>

						<body style='font-family:arial, helvetica neue, helvetica, sans-serif;width:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0'>
							<div dir='ltr' class='es-wrapper-color' lang='es' style='background-color:#EFEFEF'><!--[if gte mso 9]>
									<v:background xmlns:v='urn:schemas-microsoft-com:vml' fill='t'>
										<v:fill type='tile' color='#efefef'></v:fill>
									</v:background>
								<![endif]-->

								<table class='es-wrapper' width='100%' cellspacing='0' cellpadding='0' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#EFEFEF'>
									<tr style='border-collapse:collapse'>
									<td valign='top' style='padding:0;Margin:0'>
									<table cellpadding='0' cellspacing='0' class='o' align='center' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%'>
										<tr style='border-collapse:collapse'>
										<td class='r' align='center' style='padding:0;Margin:0'>
										<table class='bd' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:transparent;width:600px' cellspacing='0' cellpadding='0' align='center' role='none'>
											<tr style='border-collapse:collapse'>
											<td align='left' style='padding:0;Margin:0;padding-left:30px;padding-right:30px'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0;font-size:0px'><img class='adapt-img' src='https://rctxim.stripocdn.email/content/guids/CABINET_28c580bbe029219da0a0accd652825bf/images/logo_5P0.png' alt='' style='display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic' width='200' height='117'></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
										</table></td>
										</tr>
									</table>
									<table cellpadding='0' cellspacing='0' class='p' align='center' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%;background-color:transparent;background-repeat:repeat;background-position:center top'>
										<tr style='border-collapse:collapse'>
										<td align='center' style='padding:0;Margin:0'>
										<table class='be' cellspacing='0' cellpadding='0' align='center' bgcolor='#ecebeb' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#ecebeb;width:600px' role='none'>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:27px;color:#333333;font-size:18px;text-align:center'><strong>CREDENCIALES DE ACCESO</strong></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:24px;color:#333333;font-size:16px'></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#989393;font-size:14px'>Imacop Tour Corporation te da la Bienvenida&nbsp;</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:25.5px;color:#ba4946;font-size:17px;text-align:center'><b>Tu&nbsp;Credencial</b></p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:25.5px;color:#ba4946;font-size:17px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>


											<tr style='border-collapse:collapse'>												
												<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
													
													<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
														<tr style='border-collapse:collapse'>
														<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
														<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
															<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Bienvenido</p></td>
															</tr>
														</table></td>
														</tr>
													</table>
													<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
														<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0;width:260px'>
																<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
																	<tr style='border-collapse:collapse'>
																		<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$nombre."</strong></p></td>
																	</tr>
																</table>
															</td>
														</tr>
													</table>
												</td>
											</tr>


											<tr style='border-collapse:collapse'>												
												<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
													
													<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
														<tr style='border-collapse:collapse'>
														<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
														<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
															<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Usuario</p></td>
															</tr>
														</table></td>
														</tr>
													</table>
													<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
														<tr style='border-collapse:collapse'>
															<td align='left' style='padding:0;Margin:0;width:260px'>
																<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
																	<tr style='border-collapse:collapse'>
																		<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$user."</strong></p></td>
																	</tr>
																</table>
															</td>
														</tr>
													</table>
												</td>
											</tr>



											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px;text-align:right'>Contraseña</p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>".$password."</strong></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#FFF' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='center' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#2180df;font-size:14px'><strong>PLATAFORMAS PERMITIDAS PARA CREDENCIAL</strong></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'><!--[if mso]><table style='width:540px' cellpadding='0' cellspacing='0'><tr><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='u' align='left' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:left'>
												<tr style='border-collapse:collapse'>
												<td class='h' align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td><td style='width:20px'></td><td style='width:260px' valign='top'><![endif]-->
											<table cellpadding='0' cellspacing='0' class='v' align='right' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;float:right'>
												<tr style='border-collapse:collapse'>
												<td align='left' style='padding:0;Margin:0;width:260px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table><!--[if mso]></td></tr></table><![endif]--></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#fff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Facturacion en Linea</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://facturacion.imacoponline.com/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Certificación Riu Expert</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://riuexpert.com/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Certificación Bodas</strong>: <br></p><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'>https://weddingfest.com.mx/</p></td>
													</tr>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px'><strong>Cotizador de Grupos</strong>: https://nuevo.sistemaimacop.com.mx/MundoImacop/Evento/Login</p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
											<tr style='border-collapse:collapse'>
											<td align='left' bgcolor='#ffffff' style='padding:0;Margin:0;padding-left:30px;padding-right:30px;background-color:#ffffff'>
											<table cellpadding='0' cellspacing='0' width='100%' role='none' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
												<tr style='border-collapse:collapse'>
												<td align='center' valign='top' style='padding:0;Margin:0;width:540px'>
												<table cellpadding='0' cellspacing='0' width='100%' role='presentation' style='mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px'>
													<tr style='border-collapse:collapse'>
													<td align='left' style='padding:0;Margin:0'><p style='Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:16.5px;color:#333333;font-size:11px'><br></p></td>
													</tr>
												</table></td>
												</tr>
											</table></td>
											</tr>
										</table></td>
										</tr>
									</table></td>
									</tr>
								</table>
							</div>
						</body>
					</html>
				";

				$mail->isHTML(true);
				$mail->Subject = "Entrega de Credenciales"; 					
				$mail->Body = $template; 
				$exito = $mail->Send(); 
				if($exito)
				{
					echo "<script>alert('Correo Enviado');</script>";
					echo "<script>window.location='../Ventas/Agentes?correcto=1&pagina={$pagina}&{$qs}';</script>";
				}	
				else
				{
					echo "<script>alert('no se pudo enviar el correo Enviado');</script>";
				}
		}		
	}


	$eliminar=$_GET['eliminar']??null;
	if($eliminar){
		$age=new Agente;
		$age-> eliminar($eliminar);
	}



	if(isset($_POST['b_buscar'])){
		$bus=$_POST['c_buscar_opcion']??'Todos';
		if($bus=="Todos"){
			$param=$_POST['c_buscar_nombre']??'';
		}
		else if($bus=="Nombre"){
			$param=$_POST['c_buscar_nombre']??'';
		}
		else if($bus=="Agencia"){
			$param=$_POST['c_buscar_agencia']??'';
		}
		else if($bus=="Estatus"){
			$param=$_POST['c_buscar_estatus']??'';
		}
		else if($bus=="Correo"){
			$param=$_POST['c_buscar_correo']??'';
		}
		$param=trim(preg_replace('/\s+/',' ',(string)$param));
		$url='../Ventas/Agentes?pagina=0&bus='.urlencode($bus).'&param='.urlencode($param);
		echo "
		<script>
			window.location=".json_encode($url).";
		</script>
		";
	}


	if(isset($_POST['b_seleccion_inactivar'])){
		$age=new Agente;
		$age->inactivar();
	}


	if(isset($_POST['b_seleccion_activar'])){
		$age=new Agente;
		$age->activar();
	}


	if(isset($_POST['b_seleccion_eliminar'])){
		$age=new Agente;
		$age->eliminar_selecciones();
	}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">
	<script>
			function filtro_busqueda()
			{
				var opcion=$('#c_buscar_opcion').val();

				if(opcion=="Estatus")
				{
					$( "#div_estatus_buscar" ).show( "slow", function() {});
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Nombre")
				{
					$( "#div_nombre_buscar" ).show( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Agencia")
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).show( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Correo")
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).show( "slow", function() {});
				}
				else
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
			}

			function validar_eliminar(id)
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					window.location='../Ventas/Agentes?eliminar='+id+'&pagina=<?php echo $pagina; ?>&<?php echo $qs; ?>';
				}
				else
				{
					alert('operacion cancelada');
					return false;
				}
			}

			function validar_eliminar_seleccion()
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					alert('eliminando');
				}
				else
				{
					alert('operacion cancelada');
					return false;
				}
			}


			function validar_formulario()
			{
				var error="";
				var cont_error=0;

				var nombre = $("#c_nombre").val();
				var correo = $("#c_correo").val();
				var password = $("#c_password").val();

		  		var agencia = $("#c_agencia").val();
				var agencias=$("#list_agencias").find("option[value='"+agencia+"']");
				if(agencias !=null && agencias.length>0){
				  cont_error= cont_error;
				}
				else
				{
					error+="El Valor No Existe Dentro de la Lista de <b>Agencias</b><br>";cont_error++;
					cont_error++;
				}

				//Nombre
				 if(nombre==""){
					error+="Capture el <b>Nombre</b> Por favor! <br>";cont_error++;
					if ($("#div_nombre").hasClass('has-success')){$("#div_nombre").removeClass("has-success");}
					$("#div_nombre").addClass("has-error");
				 }
				else{
					if ($("#div_nombre").hasClass('has-error')){$("#div_nombre").removeClass("has-error");}
					$("#div_nombre").addClass("has-success");
				}

				 if(correo==""){
					error+="Capture el <b>Correo</b> Por favor! <br>";cont_error++;
					if ($("#div_correo").hasClass('has-success')){$("#div_correo").removeClass("has-success");}
					$("#div_correo").addClass("has-error");
				 }
				 else{
					if ($("#div_correo").hasClass('has-error')){$("#div_correo").removeClass("has-error");}
					$("#div_correo").addClass("has-success");
				 }
				 //password
				 if(password==""){
					error+="Capture el <b>Password</b> Por favor! <br>";cont_error++;
					if ($("#div_password").hasClass('has-success')){$("#div_password").removeClass("has-success");}
					$("#div_password").addClass("has-error");
				 }
				 else{
					if ($("#div_password").hasClass('has-error')){$("#div_password").removeClass("has-error");}
					$("#div_password").addClass("has-success");
				 }


				if(cont_error>0){
					$("#Msg_Error").html(error);
					$('#errorForm').modal('show');
					return false;
				}
			}

	</script>

</head>

<body>

		<?php
		require("../../App/Elementos/nav-modulos.php"); #navegador
		?>

		<!-- Boton Ir a calendario-->
		<style>
			.btn-cal-ag{display:inline-flex;align-items:center;gap:8px;padding:9px 22px;border:0;border-radius:30px;color:#fff;font-weight:bold;letter-spacing:.3px;text-decoration:none;background:linear-gradient(135deg,#d9363e,#a91d24);box-shadow:0 3px 10px rgba(169,29,36,.35);transition:transform .2s ease,box-shadow .2s ease}
			.btn-cal-ag:hover,.btn-cal-ag:focus{color:#fff;text-decoration:none;transform:translateY(-2px);box-shadow:0 6px 16px rgba(169,29,36,.45)}
			.btn-cal-ag:active{transform:translateY(0);box-shadow:0 2px 6px rgba(169,29,36,.4)}
			.btn-cal-ag .glyphicon{top:0;animation:cal-ag-pulse 2.2s ease-in-out infinite}
			.btn-cal-ag:hover .glyphicon{animation:cal-ag-wiggle .5s ease}
			@keyframes cal-ag-pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.18)}}
			@keyframes cal-ag-wiggle{0%,100%{transform:rotate(0)}25%{transform:rotate(-14deg)}75%{transform:rotate(14deg)}}
			@media (prefers-reduced-motion:reduce){.btn-cal-ag .glyphicon{animation:none !important}}
		</style>
		<div class="row">
			<div class="col-md-12 text-right" style="margin:10px 0;">
				<a href="../Ventas/CalendarioAgentes" class="btn-cal-ag"><span class="glyphicon glyphicon-calendar"></span>Ir a calendario</a>
			</div>
		</div>

		<!-- Page Content -->
    <div class="row">



			<!-- Container -->
			<div class='col-md-12'>

				<div class='col-md-3'>

						<form method='post' autocomplete="off">

						<br/>
						<br/>
						<br/>


						<!--Panel -->
						<div class="panel panel-default wow bounceInLeft">
						  <div class="panel-heading"><span class='glyphicon glyphicon-search'></span>&nbsp;&nbsp;Busquedas</div>
						  <div class="panel-body"><!-- Body -->

								<div class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Buscar por:</small> </b></div>
											<select onchange='filtro_busqueda()' style='font-size:12px;' name='c_buscar_opcion' id='c_buscar_opcion' class="form-control">
												<option value="Todos">Todos</option>
												<option value="Nombre">Nombre de Agente</option>
												<option value="Agencia">Agencia</option>
												<option value="Correo">Correo</option>
												<option value="Estatus">Estatus</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<!-- Buscar por Nombre  -->
								<div id='div_nombre_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Nombre:</small> </b></div>
												<input type="text" class="form-control" name='c_buscar_nombre' id='c_buscar_nombre' placeholder="Nombre a Buscar">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<!-- Buscar por Correo  -->
								<div id='div_correo_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Correo:</small> </b></div>
												<input type="text" class="form-control" name='c_buscar_correo' id='c_buscar_correo' placeholder="Correo a Buscar">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<?php 
									if($_SESSION['identidad']==479)
									{
										$inst = new Agente;
										$oficinas_permitidas = $inst -> obtener_oficinas_permitidas_con_siglas();
										$num_oficinas = count($oficinas_permitidas);
										?>
											<div id='' class="col-md-12">
												<div class="form-group">
													<div class="input-group">
													<div class="input-group-addon"><b><small>Oficina:</small> </b></div>
													<select name="c_buscar_oficina" id="c_buscar_oficina" class="form-control">
														<?php
															for($i=0;$i<$num_oficinas;$i++)
															{
																?>
																	<option value="<?php echo $oficinas_permitidas[$i]['id_oficina']; ?>"><?php echo $oficinas_permitidas[$i]['siglas']; ?></option>
																<?php
															}
														?>
													</select>
													</div>
												</div>
											</div>
										<?php
									}

								?>


								<!-- Buscar por Agencias  -->
								<div id='div_agencia_buscar' class="col-md-12">
									<?php
										$age=new Agente();
										$lista_agencias=$age->listar_agencias();
									?>
									<datalist id="list_agencias_buscar">
										<?php
											for($i=0;$i<sizeof($lista_agencias);$i++)
											{
												?>
													<option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
												<?php
											}
										?>
									</datalist>
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Agencia:</small> </b></div>
											<input list="list_agencias_buscar" name='c_buscar_agencia' id='c_buscar_agencia' class="form-control" placeholder="Seleccione la Agencia" value="">
										</div>
									</div>
								</div>


								<!-- Buscar por Estatus  -->
								<div id='div_estatus_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Estatus:</small> </b></div>
											<select style='font-size:12px;' name='c_buscar_estatus' id='c_buscar_estatus' class="form-control">
												<option  value="1">Activos</option>
												<option  value="0">Inactivos</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


						  </div><!-- Fin Body -->
						  <div class="panel-footer text-right">
							<button  type="submit" name='b_buscar' class="btn btn-info">Buscar</button>
						  </div><!--Footer  -->
						</div>
						<!--fin del panel- -->
					</form>
				</div>

				<div class='col-md-9'>

					<h3 class='animated pulse infinite'>
						<span class='glyphicon glyphicon-align-left'></span>
							Agentes
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar un Agente
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >
							
								<div class="col-md-6">
									<?php
										$age=new Agente();
										$lista_agencias=$age->listar_agencias();
									?>
									<datalist id="list_agencias">
										<?php
											for($i=0;$i<sizeof($lista_agencias);$i++)
											{
												?>
													<option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
												<?php
											}
										?>
									</datalist>
									<div id='div_agencia' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Agencia: </b></div>
										 	<input list="list_agencias" name='c_agencia' id='c_agencia' class="form-control" placeholder="Seleccione la Agencia" value="">
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_nombre' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Nombre: </b></div>
										  <input type="text" name='c_nombre' id='c_nombre' class="form-control" placeholder="Nombre de agente">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>



								<div class="col-md-6">
									<div id='div_correo' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Correo: </b></div>
											<input type="text" name='c_correo' id='c_correo' class="form-control" placeholder="Correo Electronico">
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_fecha_nacimiento' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Fecha Nacimiento: </b></div>
											<input type="date" name='c_fecha_nacimiento' id='c_fecha_nacimiento' max="<?php echo date('Y-m-d'); ?>" class="form-control">
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_password' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Contraseña Auto Generada: </b></div>
											<input type="password" name='c_password' id='c_password' readonly='readonly' class="form-control"  placeholder="">
										</div>
									</div>
								</div>



								<div class="col-md-6">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Estatus: </b></div>
											<select name='c_estatus' class="form-control">
												<option value="1">Activo</option>
												<option value="0">Inactivo</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>






						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/Agentes'" type="button" class="btn btn-danger">Cancelar</button>
						</div>
						<div class="col-12">
							<div class="alert alert-info" role="alert">
								Aqui se crean las credenciales que serviran para acceder a Facturacion Electronica, Cotizador de Grupos y Micrositios
							</div>
						</div>

					</div><!-- Panel -->
				</form>




				<?php
					if($buscar!="Nada")
					{
				?>

				<nav aria-label="Page navigation">
				  <ul class="pagination">
						<?php
							$age=new Agente();
							$total_registros=0;

							if($buscar=="Todos"){
								$total_registros=$age->contar_todos();
							}
							else if($buscar=="Nombre"){
								$total_registros=$age->contar_todos_por_nombre($parametro);
							}
							else if($buscar=="Correo"){
								$total_registros=$age->contar_todos_por_correo($parametro);
							}
							else if($buscar=="Agencia"){
								$total_registros=$age->contar_todos_por_agencia($parametro);
							}
							else if($buscar=="Estatus"){
								$total_registros=$age->contar_todos_por_estatus($parametro);
							}

							$paginas=ceil($total_registros/$num_reg_x_pag);
							if($paginas==0){$paginas=1;}
							?>
							<li>
								<?php
								$anterior=$pagina-1;
								if($anterior<0){
									$anterior=$pagina;
								}
								?>
							  <a href="Agentes?pagina=<?php echo $anterior; ?>&<?php echo $qs; ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="Agentes?pagina=<?php echo $pagina; ?>&<?php echo $qs; ?>#mytable"><?php echo ($pagina+1)." De ".$paginas." Pag."; ?></a></li>


							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								?>
							  <a href="Agentes?pagina=<?php echo $siguiente; ?>&<?php echo $qs; ?>#mytable" aria-label="Next">
								<span aria-hidden="true">&raquo;</span>
							  </a>
							</li>
				  </ul>
				</nav>
				<?php
				}
				?>



				<?php
				if($buscar!="Nada")
				{
						$age=new Agente();
						if($buscar=="Todos"){
							$lista_resultados=$age->listar_todos($pagina*$num_reg_x_pag,$num_reg_x_pag);
						}
						else if($buscar=="Nombre"){
							$lista_resultados=$age->listar_por_nombre($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Correo"){
							$lista_resultados=$age->listar_por_correo($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Agencia"){
							$lista_resultados=$age->listar_por_agencia($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Estatus"){
							$lista_resultados=$age->listar_por_estatus($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}

						$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
						#leer fecha_nacimiento 
						$mapa_fecha_nacimiento=array();
						if($total_registros>0){
							try{
								$ids_fecha_nacimiento=array();
								for($k=0;$k<$total_registros;$k++){ $ids_fecha_nacimiento[]=(int)$lista_resultados[$k]['id_agente']; }
								$res_fecha_nacimiento=mysqli_query(Conectar::con(),"SELECT id_agente,fecha_nacimiento FROM agentes WHERE id_agente IN (".implode(',',$ids_fecha_nacimiento).")");
								if($res_fecha_nacimiento){ while($rc=mysqli_fetch_assoc($res_fecha_nacimiento)){ $mapa_fecha_nacimiento[$rc['id_agente']]=$rc['fecha_nacimiento']; } }
							}catch(\Throwable $e){ $fecha_nacimiento=array(); }
						}
						if($total_registros>0)
						{
							?>
								<div class="table-responsive ">
								<h4>Lista de Agentes</h4>
									<form method='post'>
										<table id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>
														<input type="checkbox" id="checkall" />
														<label for="checkall"> </label>
													</th>
													<th>Agencia</th>
													<th>Nombre de Agente</th>
													<th><center>Fecha Nacimiento</center></th>												
													<th><center>Estatus</center></th>
													<th class='text-center'><span class='glyphicon glyphicon-cog'></span></th>
												</tr>
											</thead>
											<tbody>
												 <?php
												 for($i=0;$i<$total_registros;$i++)
												 {
													 ?>
													  <tr>
														<td>
															<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_agente']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
															<label for="chek_<?php echo $i; ?>"> </label>
														</td>
														<td><?php echo $lista_resultados[$i]['nombre_agencia']; ?></td>
														<td><?php echo $lista_resultados[$i]['nombre']; ?></td>
														<td align="center"><?php
															$fc_fecha_nacimiento=$mapa_fecha_nacimiento[$lista_resultados[$i]['id_agente']]??null;
															if($fc_fecha_nacimiento && $fc_fecha_nacimiento!='0000-00-00'){ echo date('d/m/Y',strtotime($fc_fecha_nacimiento)); }
															else{ echo "<span class='text-muted'>&mdash;</span>"; }
														?></td>														
														<td>
														<?php
															if($lista_resultados[$i]['estatus']=='1')
															{
																?><center><span class="label label-success">Activo</span></center><?php
															}
															else
															{
																?><center><span class="label label-danger">Inactivo</span></center><?php
															}
														?>
														</td>

														<td align="center">
															<a title='cambiar_contraseña' onClick="window.location='../Ventas/Agentes?id=<?php echo $lista_resultados[$i]['id_agente']; ?>&pagina=<?php echo $pagina; ?>&<?php echo $qs; ?>'" class="btn btn-primary btn-sm"> 
																<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
																	<path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2M5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/>
																</svg>
															</a>
														  	<a onClick="window.location='../Ventas/EditAgentes?id=<?php echo $lista_resultados[$i]['id_agente']; ?>&pagina=<?php echo $pagina; ?>&<?php echo $qs; ?>'" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-pencil'></span></a>
														  	<a onClick="return validar_eliminar(<?php echo  $lista_resultados[$i]['id_agente']; ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a>
														</td>
													  </tr>
													 <?php
												 }

												 ?>
												 <!--Footer -->
												  <tr style='background:#e0e0e0'>
													 <td><span class='glyphicon glyphicon-check'></span></td>
													<td colspan='8'>
														<!--Inactivar -->
														<button type='submit' name='b_seleccion_inactivar' title='Inactivar Seleccionados' class="btn btn-inactivar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
														<!--Activar -->
														<button type='submit' name='b_seleccion_activar' title='Activar Seleccionados' class="btn btn-activar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
														<!--Eliminar -->
														<button type='submit' name='b_seleccion_eliminar' onclick='return validar_eliminar_seleccion()' title='Eliminar Seleccionados' class="btn btn-danger btn-xs"><span class='glyphicon glyphicon-trash'></span></button>&nbsp;&nbsp;
													</td>
												  </tr>
											</tbody>
										</table>
									</form>
								</div><!--divicion responsiva -->


							<?php
						}
					}
					?>






				</div><!-- col-md-9 -->



				<!--******************************************************************************************** -->
				<?php	require_once('../../gadgets_modulos.php');	?>

			</div>
			<!--Fin del Container -->



  </div>
	<!-- /.container -->



	<?php require_once "../../App/scripts.php"; ?>
	<script>
		function listar_agencias_x_oficina() {
			var id_oficina = document.getElementById("c_p_oficina").value;
			$.ajax({
				url: "../Core/Ajax/ajax_listar_agencias_x_oficina.php",
				type: "POST",
				data: {
					id_oficina: id_oficina
				},
				success: function(data) {
					//console.log(data);
					data = JSON.parse(data);
					num_agencias = data.length || 0;
					option = "";
					for (i = 0; num_agencias > i; i++) {
						option += `<option value="` + data[i]['nombre'] + `">`;
					}
					document.getElementById("list_agencias").innerHTML = option;
				}
			});
		}


		$(document).ready(function()
		{
			$("#mytable #checkall").click(function () {
					if ($("#mytable #checkall").is(':checked')) {
						$("#mytable input[type=checkbox]").each(function () {
							$(this).prop("checked", true);
						});

					} else {
						$("#mytable input[type=checkbox]").each(function () {
							$(this).prop("checked", false);
						});
					}
			});
		});

		$(function(){filtro_busqueda();})


		function generarContrasenaSegura(longitud = 6) {
			const caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
			let contrasena = '';
			for (let i = 0; i < longitud; i++) {
				const indice = Math.floor(Math.random() * caracteres.length);
				contrasena += caracteres[indice];
			}
			document.getElementById("c_password").value=contrasena;
			//return contrasena;
		} 
		generarContrasenaSegura();
		
	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>
</body>

</html>