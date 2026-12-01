<?php	
	// Mostrar errores para depuración
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);	
	
    require_once "./App/Configuracion/config.php";
	include("./Core/PHPMailer/PHPMailer.php");
	include("./Core/PHPMailer/OAuth.php");
	include("./Core/PHPMailer/Exception.php");
	include("./Core/PHPMailer/POP3.php");
	include("./Core/PHPMailer/SMTP.php");	
	include "./Core/vendor/ultramsg/whatsapp-php-sdk/ultramsg.class.php";
	$token = "djd5gd72muw16i5r";
	$instance_id = "instance85353";	
	$client = new UltraMsg\WhatsAppApi($token,$instance_id);

	$codigo_equivocado=0;
	$mostrar_campo_codigo_verificacion=0;
	$con=new Conectar;	
	$validar="";

	//$publicIP = $_SERVER['REMOTE_ADDR'];
	//echo $publicIP;exit;

	$id_usuarioN=@Helper::decryptCookieData($_COOKIE['identidad'])??"";
	$userN=@Helper::decryptCookieData($_COOKIE['usuario'])??"";
	$tokenUserN=@Helper::decryptCookieData($_COOKIE['token'])??"";
	$rolN=@Helper::decryptCookieData($_COOKIE['rol'])??"";

	//echo "Id= ".$id_usuario;
	//echo "user= ".$userN;
	//echo "TokenUser= ".$tokenUser;

	function guardar_intentos($intentos,$correo_intento)
	{			
			$fecha=date("Y-m-d");
			$intentos++;
			//$bloqueado_hasta="0000-00-00 00:00:00";
			$bloqueado_hasta = "NULL";
			//$bloqueado_hasta="0000-00-00 00:00:00";
			$ip = Helper::getIp();
			$so = Helper::getSo();				
			$browser = Helper::getBrowser();


			if($intentos>=5){  $bloqueado_hasta = "'" . date("Y-m-d H:i:s", strtotime("+15 minutes")) . "'"; }
				

			if($intentos<=1)//?insertar
			{				
				//!inyectar el Intento
				$crud=new Crud();
				$crud->insert("intentos_ingresos")
				->columns("intentos,bloqueado_hasta,correo,fecha,ip,so,browser")
				->values("'{$intentos}'","{$bloqueado_hasta}","'{$correo_intento}'","'{$fecha}'","'{$ip}'","'{$so}'","'{$browser}'")
				->execute();
			}
			else
			{	
				//?modificar
				$crud=new Crud();
				$crud->update("intentos_ingresos")
				->set("intentos='{$intentos}'","bloqueado_hasta={$bloqueado_hasta}","ip='{$ip}'","so='{$so}'","browser='{$browser}'")
				->where("correo='$correo_intento'"," fecha='{$fecha}' ")->execute();
			}			
	}


	function resetear_intentos_ingresos($correo_intento,$fecha_actual)
	{
			//?verificar el Numero de Intentos			
			$crud=new Crud();
			$resultado=$crud->select("intentos,bloqueado_hasta")->from("intentos_ingresos")->where("correo='$correo_intento'"," fecha='{$fecha_actual}' ")->execute();
			$row=mysqli_fetch_array($resultado);
			$intentos=$row['intentos']??0;

			if($intentos>0)
			{
				//?modificar
				$crud=new Crud();
				$crud->update("intentos_ingresos")
				->set("intentos='0',bloqueado_hasta=NULL")
				->where("correo='$correo_intento'"," fecha='{$fecha_actual}' ")->execute();
			}				
	}







	$usuario_bloqueado="";
	if(isset($_POST['b_ingresar']))
	{
		if($_POST['c_usuario']!="" && $_POST['c_password']!="")
		{
			$fecha_actual=date("Y-m-d");
			$correo_intento=Helper::limpiar_comandos($_POST['c_usuario']);
			//?verificar el Numero de Intentos			
			$crud=new Crud();
			$resultado=$crud->select("intentos,bloqueado_hasta")->from("intentos_ingresos")->where("correo='$correo_intento'"," fecha='{$fecha_actual}' ")->execute();
			$row=mysqli_fetch_array($resultado);
			$intentos=$row['intentos']??0;
			$bloqueado_hasta=$row['bloqueado_hasta']??0;


			if($bloqueado_hasta!="0000-00-00 00:00:00" && $bloqueado_hasta!=NULL )
			{
				//?verificar qeu no exista un bloqueo
				$fecha_y_hora_Actual=date("Y-m-d H:i:s");

				if ( $bloqueado_hasta != null && strtotime($bloqueado_hasta) > time()) 
				{
					//die("Usuario bloqueado. Intenta más tarde.");
					$usuario_bloqueado="1";
					$validar="";
				}
				//echo "fha=".$fecha_y_hora_Actual." <= {$bloqueado_hasta} ";exit;
			}
			
			if($usuario_bloqueado=="")
			{
				//?paso la validacion de Intentos no es un usuario bloqueado
				$con_val=0;		
				$validar=$con->Ingresar($_POST['c_usuario'],$_POST['c_password']);			
				//echo "validar=".$validar;exit;
				if(isset($validar))
				{					
					//!MEDOTODOS DE AUTENTIFICACION
					//?VALIDACION SIN DOBLE FACTOR";
					if (strstr($validar, "3ds_"))
					{	
						$con=new Conectar;	
						$permiso=$con->validar_sin_doble_factor($_POST['c_usuario'],$_POST['c_password']);		
						if($permiso==1)
						{
							//!ENVIAR LA NOTIFICACION DE QUE INICIO SESSION
							#-OBTENER EL WHATSAPP
							/*$con=new Conectar();
							$objeto=$con->get_whatssapp($_POST['c_usuario']);			
							if($objeto[0]['whatsapp']!="")
							{	
								$phone=$objeto[0]['whatsapp'];				
								$to = "+52{$phone}"; 
								$body = "Hola {$objeto[0]['nombre']} Iniciaste sesion en el Sistema Integral de Imacop desde \nIP  {$ip} \nSistema Operativo {$so} \nNavegador {$browser} \nSi no Fuiste tu ,Notificalo al departamento de Sistemas."; 					
								$api = $client->sendChatMessage($to, $body);				
							}*/

							//?resetear los intentos  a 0
							resetear_intentos_ingresos($_POST['c_usuario'],date("Y-m-d"));

							header("Location:Home");
							//echo "<script>location.href='./Home'</script>";		
						}
						else
						{		
							$_SESSION['intento']['user']=$_POST['c_usuario'];
							$_SESSION['intento']['password']="";
							header("Location:Bienvenido?invalid=1");
							//echo "<script>location.href='./Bienvenido?invalid=1'</script>";	
						}
						exit;
					}
					
					//?VALIDACION POR MAIL  DOBLE FACTOR
					if (strstr($validar, "mail_")){		
						$con_val++;			
						$validar= str_ireplace('mail_', '', $validar);					
						if($validar!="" && strlen($validar)==4)
						{						
							//echo "sesiones ing=".$_SESSION['seguro']." <br />".$_SESSION['identidad']."<br />".$_SESSION['token']; exit;	
							$_SESSION['intento']['user']=$_POST['c_usuario'];
							$_SESSION['intento']['password']=$_POST['c_password'];
							
							//!enviar el codigo de factor de doble seguridad
							$mail = new PHPMailer\PHPMailer\PHPMailer();
							//Luego tenemos que iniciar la validación por SMTP:
							$mail->SMTPOptions = array(
							'ssl' => array(
										'verify_peer' => false,
										'verify_peer_name' => false,
										'allow_self_signed' => true
									)
								);
							
							$correo_donde_se_envia=Helper::limpiar_correo($_POST['c_usuario']);
							$mail->IsSMTP();
							$mail->SMTPDebug = 0;
							$mail->SMTPAuth = true;
							$mail->Host = host_mail;
							$mail->Username = user_name_mail;
							$mail->Password = password_user_mail;
							$mail->Port = port_mail;
							$mail->From = account_mail;
							$mail->FromName = "Validacion de doble Factor Imacop Tour Corporation";
		
							$mail->AddAddress($correo_donde_se_envia);
							$mail->IsHTML(true);
							$mail->Subject = "Codigo de validacion de Sistema de Imacop";
							$body ='
							<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
									<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="es">
									<head>
									<meta charset="UTF-8">
									<meta content="width=device-width, initial-scale=1" name="viewport">
									<meta name="x-apple-disable-message-reformatting">
									<meta http-equiv="X-UA-Compatible" content="IE=edge">
									<meta content="telephone=no" name="format-detection">
									<title>recovery</title><!--[if (mso 16)]>
										<style type="text/css">
										a {text-decoration: none;}
										</style>
										<![endif]--><!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--><!--[if gte mso 9]>
									<xml>
										<o:OfficeDocumentSettings>
										<o:AllowPNG></o:AllowPNG>
										<o:PixelsPerInch>96</o:PixelsPerInch>
										</o:OfficeDocumentSettings>
									</xml>
									<![endif]-->
									<style type="text/css">
										#outlook a {
											padding:0;
										}
										.es-button {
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
										.es-desk-hidden {
											display:none;
											float:left;
											overflow:hidden;
											width:0;
											max-height:0;
											line-height:0;
											mso-hide:all;
										}
										@media only screen and (max-width:600px) {p, ul li, ol li, a { line-height:150%!important } h1, h2, h3, h1 a, h2 a, h3 a { line-height:120%!important } h1 { font-size:30px!important; text-align:center } h2 { font-size:26px!important; text-align:center } h3 { font-size:20px!important; text-align:center } .es-header-body h1 a, .es-content-body h1 a, .es-footer-body h1 a { font-size:30px!important } .es-header-body h2 a, .es-content-body h2 a, .es-footer-body h2 a { font-size:26px!important } .es-header-body h3 a, .es-content-body h3 a, .es-footer-body h3 a { font-size:20px!important } .es-menu td a { font-size:16px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:16px!important } .es-content-body p, .es-content-body ul li, .es-content-body ol li, .es-content-body a { font-size:16px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:16px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class="gmail-fix"] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important } .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button, button.es-button { font-size:20px!important; display:block!important; padding:10px 0px 10px 0px!important } .es-adaptive table, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important } .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } tr.es-desk-hidden, td.es-desk-hidden, table.es-desk-hidden { width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } tr.es-desk-hidden { display:table-row!important } table.es-desk-hidden { display:table!important } td.es-desk-menu-hidden { display:table-cell!important } .es-menu td { width:1%!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; max-height:inherit!important } }
										@media screen and (max-width:384px) {.mail-message-content { width:414px!important } }
									</style>
									</head>
									<body style="width:100%;font-family:arial, helvetica neue, helvetica, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0">
									<div dir="ltr" class="es-wrapper-color" lang="es" style="background-color:#F6F6F6"><!--[if gte mso 9]>
												<v:background xmlns:v="urn:schemas-microsoft-com:vml" fill="t">
													<v:fill type="tile" color="#f6f6f6"></v:fill>
												</v:background>
											<![endif]-->
									<table class="es-wrapper" width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#F6F6F6">
										<tr>
										<td valign="top" style="padding:0;Margin:0">
										<table cellpadding="0" cellspacing="0" class="es-content" align="center" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%">
											<tr>
											<td align="center" style="padding:0;Margin:0">
											<table bgcolor="#ffffff" class="es-content-body" align="center" cellpadding="0" cellspacing="0" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;border-top:1px solid #110f0f;border-right:1px solid #110f0f;border-left:1px solid #110f0f;width:600px;border-bottom:1px solid #110f0f" role="none">
												<tr>
												<td align="left" bgcolor="#ffffff" style="padding:0;Margin:0;padding-top:20px;padding-left:20px;padding-right:20px;background-color:#ffffff">
												<table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
													<tr>
													<td align="center" valign="top" style="padding:0;Margin:0;width:560px">
													<table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
														<tr>
														<td align="center" style="padding:0;Margin:0;font-size:0px"><img class="adapt-img" src="https://rctxim.stripocdn.email/content/guids/CABINET_6d1e1cc919c85af457b40c613424f7c6/images/logo_cupon.png" alt style="display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic" width="150" height="151"></td>
														</tr>
													</table></td>
													</tr>
												</table></td>
												</tr>
												<tr>
												<td align="left" style="padding:0;Margin:0;padding-top:20px;padding-left:20px;padding-right:20px">
												<table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
													<tr>
													<td align="center" valign="top" style="padding:0;Margin:0;width:558px">
													<table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
														<tr>
														<td align="center" style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:35px;color:#333333;font-size:23px"><br>ESTE ES TU CODIGO DE SEGURIDAD</p></td>
														</tr>
													</table></td>
													</tr>
												</table></td>
												</tr>
												<tr>
												<td align="left" style="padding:0;Margin:0;padding-top:20px;padding-left:20px;padding-right:20px">
												<table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
													<tr>
													<td align="center" valign="top" style="padding:0;Margin:0;width:558px">
													<table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
														<tr>
														<td align="left" style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:20px;color:#333333;font-size:13px;text-align:justify"></p></td>
														</tr>
													</table></td>
													</tr>
												</table></td>
												</tr>
												<tr>
												<td align="left" style="padding:0;Margin:0;padding-top:20px;padding-left:20px;padding-right:20px">
												<table cellpadding="0" cellspacing="0" width="100%" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
													<tr>
													<td align="center" valign="top" style="padding:0;Margin:0;width:558px">
													<table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
														<tr>
														<td align="center" style="padding:0;Margin:0">
														<p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px">
															<strong	strong>Su codigo de verificacion es:</strong> ['.$validar.']</p>
														<p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, helvetica neue, helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Por favor, ingrese este codigo en el campo designado en la pagina de inicio de sesion.</strong></p></td>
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
							';
							
							$mail->Body = $body; // Mensaje a enviar.                     
							if($mail->Send())
							{
									$mostrar_campo_codigo_verificacion=1;
									/*echo "Se ha enviado un código de verificación de 4 dígitos a su correo electronico , para completar su inicio de sesión en el sistema. Este código es necesario para garantizar la seguridad de su cuenta y proteger su información personal.	";*/
							}
						}				
					}

					//?DOBLE VALIDACION VIA WHATSAPP
					if (strstr($validar, "whats_"))
					{				
							$con_val++;		
							$_SESSION['intento']['user']=$_POST['c_usuario'];
							$_SESSION['intento']['password']=$_POST['c_password'];								
							$validar= str_ireplace('whats_', '', $validar);	
							$sql = "SELECT empleados.whatsapp 
							FROM usuarios 
							INNER JOIN empleados ON empleados.id_empleado = usuarios.id_empleado
							WHERE usuarios.correo ='{$_POST['c_usuario']}' ";
							$resultado = mysqli_query(Conectar::con(), $sql);
							if($resultado)
							{
								$row = mysqli_fetch_assoc($resultado);
								if($row['whatsapp']!="")
								{								
									$phone=$row['whatsapp'];
									$code = $validar; // Asegúrate de que el código no esté vacío
									$to = "+52{$phone}"; 
									$body = "Su Codigo de Verificacion es \n $code. Sera valido por 10 min."; 
										
									$api = $client->sendChatMessage($to, $body);
									$mostrar_campo_codigo_verificacion=1;			
								}
							}		
							//!composer require ultramsg/whatsapp-php-sdk    
					}
					
					
					//?si no entra a ninguna reventar el proceso
					if($con_val<=0)
					{	
						//?guardar el Intento 
						guardar_intentos($intentos,$correo_intento);
						$_SESSION['intento']['user']=$_POST['c_usuario'];
						$_SESSION['intento']['password']="";
					}					
				}
				else
				{					
					//?guardar el Intento 
					guardar_intentos($intentos,$correo_intento);
					
					$_SESSION['intento']['user']=$_POST['c_usuario'];
					$_SESSION['intento']['password']="";
				}
			}
			
		}
	}

	

	if(isset($_POST['b_validar_codigo']))
	{	
		//echo $_SESSION['intento']['user']." ".$_SESSION['intento']['password']." ".$_POST['c_codigo_confirmacion'];exit;

		$ip = Helper::getIp();
		$so = Helper::getSo();				
		$browser = Helper::getBrowser();


		$con=new Conectar;	
		$permiso=$con->validar_codigo_doble_factor($_SESSION['intento']['user'],$_SESSION['intento']['password'],$_POST['c_codigo_confirmacion']);
		if($permiso==1)
		{
			//!ENVIAR LA NOTIFICACION DE QUE INICIO SESSION
			#-OBTENER EL WHATSAPP
			$con=new Conectar();
			$objeto=$con->get_whatssapp($_SESSION['intento']['user']);			
			if($objeto[0]['whatsapp']!="")
			{	
				$phone=$objeto[0]['whatsapp'];				
				$to = "+52{$phone}"; 
				$body = "Hola {$objeto[0]['nombre']} Iniciaste sesion en el Sistema Integral de Imacoptour \n  desde  la ip  {$ip} \n Sistema Operativo {$so} \n Navegador {$browser} \n si no Fuiste tu ,Notificalo al departamento de Sistemas."; 					
				$api = $client->sendChatMessage($to, $body);				
			}

			//?resetear los intentos  a 0
			resetear_intentos_ingresos($_SESSION['intento']['user'],date("Y-m-d"));
			
			
			echo "<script>location.href='./Home'</script>";		
		}
		else{			
			$_SESSION['intento']['user']=$_POST['c_usuario'];
			$_SESSION['intento']['password']="";
			echo "<script>location.href='./Bienvenido?invalid=1'</script>";	
		}
	}




	/*if(isset($_POST['b_enviar'])){
		echo "<script>alert('Enviar Correo');</script>";
	}*/

?>
<!DOCTYPE html>
<html lang="es" >

<head>
  <meta charset="utf-8">
  <meta name="lang" content="es-MX"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Sistema Imacop">
  <meta name="author" content="Manuel Alberto Flores Esparza">
  <link rel="icon" href="img/favicon.ico" type="image/x-icon"/>
  <link rel="manifest" href="<?php echo dominio; ?>/manifest.json">
  <link rel="manifest" href="<?php echo dominio; ?>/contribute.json">
  <title>Imacop</title>
  <meta name="robots" content="noindex, nofollow">

  <link href="<?php echo dominio; ?>/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo dominio; ?>/css/style.css" rel="stylesheet">
  <link href="<?php echo dominio; ?>/css/login.css" rel="stylesheet">
  <link href="<?php echo dominio; ?>/css/animate.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo dominio; ?>/css/alertify.min.css" >
  <script src="<?php echo dominio; ?>/js/alertify.js"></script>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
  <![endif]-->
	<!--Estilo de letra -->
	<link href="https://fonts.googleapis.com/css?family=Yantramanav:100" rel="stylesheet">
	<script>
		function error_ingreso(){
			alertify.error('Error de Validacion \n Verifique su Usuario y Contraseña');
		}
		function error_codigo_validacion(){
			alertify.error('Error de Validacion \n El codigo es Incorrecto,Vuelva a Intentarlo');
		}

		function usuario_bloqueado(){
			alertify.error('❌ Usuario bloqueado. Intenta más tarde. \n');
		}

		function validar_campos()
		{
			var user=$('#c_usuario').val();
			var pass=$('#c_password').val();
			var count=0;
			var message="";
			if(user==""){
				message+="Capture el <b>Usuario</b> porfavor <br/>";
				count++;
			}
			if(pass==""){
				message+="Capture el <b>Password</b> porfavor <br/>";
				count++;
			}

			if(count>0){
				alertify.warning(message);
				return false;
			}
		}

	</script>
	<style>
		body{
			background: #fff;
		}
		/*.soport_chat
		{
			position: absolute;
			right: 0px;
		}*/

			.b-agent-demo{
				position:fixed;
				bottom:0!important;
				right:0!important;
			}

			iframe{
				position:fixed;
				bottom:0!important;
				right:0!important;
			}

			.btn-reparacion{
				background:gray;
				color:#fff;
				padding:5px;
				border-radius:20px;
			}
			.btn-reparacion i{
				font-size:16px;
			}
			.btn-reparacion:hover i{
				font-size:16px;
				text-decoration: none;
				color:#fff;
				font-weight: bold;
			}

	</style>
</head>

<body>
	<noscript>
		<meta HTTP-EQUIV="Refresh" CONTENT="0;URL=NoScript">
	</noscript>

	<!--
	<iframe width="350" height="430" allow="microphone;" src="https://console.dialogflow.com/api-client/demo/embedded/2cb085c8-013c-4974-a263-154de2638be0"></iframe>
	-->

	<form method='post' >

		<!-- Page Content -->
		<div class="container">
			<div id="particles"></div>
		</div>
		<!-- Container-->


		
	    <div class="container-login" >


			<div class="row">
				<div class="col-lg-4 col-md-3 col-sm-2"></div>

				<div class="col-lg-3  col-md-6 col-sm-8" style='margin-top:-80px;'>
					<div class="logo">                 
					<img src="img/logo.png" style="width:300px; height: 200px;" alt="Logo">
					<img src="img/mas-frase.png"  alt="Logo">
					</div>
					<div class="row loginbox">
						<div class="col-lg-12 text-center">
							<span class="singtext" > Ingresar al Sistema </span>
											<br/>
											<?php
												if(isset($_GET['error']))
												{
													if($_GET['error']==1)
													{
														?>
															<div class="alert alert-danger alert-dismissible" role="alert">
															<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
															<strong>#1 Error!</strong> <small>La Contraseña es Incorrecta.</small>
															</div>
														<?php
													}
													if($_GET['error']==2)
													{
														?>
															<div class="alert alert-danger alert-dismissible" role="alert">
															<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
															<strong>#1 Error!</strong> <small>El Usuario No Existe.</small>
															</div>
														<?php
													}

												}
											?>
						</div>
						<?php
						if( $id_usuarioN!="" && $userN!="" && $tokenUserN!="" && $rolN!=""  )
						{
							Conectar::Seguridad();//?valdiar que el token se valido por si es vulnerado
							?>
							<center>
							<br/>
							<br/>
							<br/>
								<a style='font-size:40px;' title='Entrar' class="btn btn-default" href="Home" role="button"><span class="fa fa-expand"></span></a>
							<br/>
							<br/>
							</center>
							<?php
						}
						else 
						{
							#Formulario de Identificacion
							if($validar=="" && strlen((string)$validar)<=0)
							{
									//!FOMRULARIO DE INICIO SE SESION BASICO
								?>
									<div class="col-lg-12 col-md-12 col-sm-12">
										<input class="form-control" type="text" name='c_usuario' id='c_usuario' value="<?php if(isset($_SESSION['intento']['user'])){ echo $_SESSION['intento']['user']; } ?>" placeholder="Por favor Ingrese su Mail / Usuario" >
									</div>
									<div class="col-lg-12  col-md-12 col-sm-12">
										<input class="form-control" type="password" name='c_password' id='c_password' value="<?php if(isset($_SESSION['intento']['password'])){ echo $_SESSION['intento']['password']; } ?>" placeholder="Por Favor Ingrese su password" >
									</div>
									
									<div class="col-lg-12  col-md-12 col-sm-12">
										<button onclick='return validar_campos()' type='submit' name='b_ingresar' class="btn submitButton"> Ingresar </button>
									</div>
								<?php
							}
							else
							{
								//?se le envio el codigo de validacion de doble factor
								if($mostrar_campo_codigo_verificacion==1)
								{
									?>
									<div class="col-12">
										<div class="alert alert-info" role="alert">
											Se ha enviado un código de verificación de 4 dígitos , para completar su inicio de sesión en el sistema. 
											<br>Este código es necesario para garantizar la seguridad de su cuenta y proteger su información personal.
										</div>
									</div>
									<div class="col-lg-12  col-md-12 col-sm-12">
										<input class="form-control" type="number" name='c_codigo_confirmacion' id='c_codigo_confirmacion'  placeholder="Porfavor ingrese el codigo doble factor" >
									</div>
									<div class="col-lg-12  col-md-12 col-sm-12">
										<button type='submit' name='b_validar_codigo' class="btn submitButton"> Validar el Codigo</button>
									</div>
									<?php
								}//?validar que se muestre el campo de codigo
							}
						}
						?>
					</div><!--Login Box -->

					<!--
					<div class="row forGotPassword">
						<a class='texto_14 cursor_manita' href="./Recovery" >Olvide Mi Contraseña? </a>
					</div>-->


					<div class='col-md-12 text-center'>
					<a class='btn-reparacion' title='Reparar' onclick="location.href='cerrar_session.php'"><i class='fa fa-wrench'></i></a>
					</div>
					<br/>
					<br/>									
				</div>      

				<div class="col-lg-4 col-md-3 col-sm-2"></div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-3 col-sm-2"></div>
				<div class='col-lg-3 col-md-6 col-sm-8 text-center' >
					<a class='a-terminos texto_12' onclick="terminos()">Terminos de Uso</a> | 
					<a class='a-terminos texto_12' onclick='aviso()'>Aviso de Privacidad</a> | 
					<a class='a-terminos texto_12' data-toggle="modal" data-target="#correo" >Contactanos</a> 
					<br>
					<p class='texto_14' >©<?php echo date("Y"); ?>   Corporation Travel, S.A. De C.V.<br> Todos Los Derechos Reservados </p>
				</div>
			</div>

        </div>
	</form>

	<div class="footer" style='position:fixed; bottom:-40px; width:100%; height:90px'>
		<ol class="breadcrumb">
			<li><a target='_blank' rel="follow" href="http://imacoptour.com/" class="home">ImacopTour</a></li>
			<li><a rel="follow" target='_blank' href="http://guiainteractivadehoteles.com/" class="search">Guia Interactiva</a></li>
			<li><a rel="follow" href="https://agencias.imacoponline.com/" class="pencil">Globalizador Imacop</a></li>
			<li><a href="./Staff" class="users">Staff Imacop</a></li>
			<li><a target='_blank' href="./MundoImacop/Evento/Login" class="evento">Servicios Imacop</a></li>
		</ol>
	</div>

  <!--
  <div class='soport_chat'>
      <iframe class="embed-responsive-item"
      allow="microphone;"
      width="350"
      height="600"
      src="https://console.dialogflow.com/api-client/demo/embedded/2cb085c8-013c-4974-a263-154de2638be0"
      </iframe>
  </div>-->





	<!--Modal de Correo-->
	<div style='z-index:99999' class="modal fade" id="correo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<!--Content-->
			<div class="modal-content">
				<!--Header-->
				<div class="modal-header danger-color-dark white-text">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					<h4 class="modal-title w-100" id="myModalLabel">Contactanos</h4>
				</div>
				<!--Body-->
				<div id='Msg_Error' style='font-weight:normal;' class="modal-body">

						<form method='post' class="form-horizontal">
						  <div class="form-group">
							<label for="inputEmail3" class="col-sm-2 control-label">Email</label>
							<div class="col-sm-10">
							  <input type="email" name='c_m_correo' id='c_m_correo' class="form-control" id="inputEmail3" placeholder="Tu Correo Electronico">
							</div>
						  </div>
						  <div class="form-group">
							<label for="inputPassword3" class="col-sm-2 control-label">Mensaje</label>
							<div class="col-sm-10">
							  <textarea class='form-control' name='c_m_mensaje' id='c_m_mensaje' placeholder='tu Mensaje' rows='5'></textarea>
							</div>
						  </div>

						  <div class="form-group">
							<div class="col-sm-offset-2 col-sm-10">
							  <button type="submit" name='b_enviar' class="btn btn-default">Enviar</button>
							</div>
						  </div>
						</form>

				</div>
				<!--Footer-->
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
			<!--/.Content-->
		</div>
	</div>
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
	<script src="<?php echo dominio; ?>/js/jquery.js"></script>
	<script src="<?php echo dominio; ?>/js/bootstrap.min.js"></script>
	<script src="<?php echo dominio; ?>/js/awesome.js"></script>
	<?php		
		include("atomos.php");
	?>
	<script>



		//Terminos y Condiciones
		function terminos()
		{
			alertify.minimalDialog || alertify.dialog('minimalDialog',function(){
					return {
						main:function(content){
							this.setContent(content);
						}
					};
				});

				alertify.minimalDialog(`
        <div class='panel-leftheading'>
          <h3 class='panel-lefttitle'>
          <strong>Términos y Condiciones de Uso</strong>
          </h3>
        </div> <p> <strong>Derechos de Propiedad. </strong> Entre usted y Imacop Tour Corporation., Imacop Tour Corporation S.a de S.v. es dueño único y exclusivo, de todos los derechos, título e intereses en y del Sitio Web, de todo el contenido (incluyendo, por ejemplo, audio, fotografías, ilustraciones, gráficos, otros medios visuales, videos, copias, textos, software, títulos, archivos de Onda de choque, etc.), códigos, datos y materiales del mismo, el aspecto y el ambiente, el diseño y la organización del Sitio Web y la compilación de los contenidos, códigos, datos y los materiales en el Sitio Web, incluyendo pero no limitado a, cualesquiera derechos de autor, derechos de marca, derechos de patente, derechos de base de datos, derechos morales y otras propiedades intelectuales y derechos patrimoniales del mismo. Su uso del Sitio Web no le otorga propiedad de ninguno de los contenidos, códigos, datos o materiales a los que pueda acceder en o a través del Sitio Web. </p><p> <strong>Licencia Limitada. </strong> Usted puede acceder y ver el contenido del Sitio Web desde su computadora o desde cualquier otro aparato y, a menos de que se indique de otra manera en estos Términos y Condiciones o en el Sitio Web, sacar copias o impresiones individuales del contenido del Sitio Web para su uso personal, interno únicamente. El uso del Sitio Web y de los servicios que se ofrecen en o a través del Sitio Web, son sólo para su uso de personal de la Empresa. </p><p> <strong>Uso Prohibido.</strong> Cualquier distribución, publicación o explotación comercial o promocional del Sitio Web, o de cualquiera de los contenidos, códigos, datos o materiales en el Sitio Web, está estrictamente prohibida, a menos de que usted haya recibido el previo permiso expreso por escrito del personal autorizado de Imacop Tpur Corporation. o de algún otro poseedor de derechos aplicable. A no ser como está expresamente permitido en el presente contrato, usted no puede descargar, informar, exponer, publicar, copiar, reproducir, distribuir, transmitir, modificar, ejecutar, difundir, transferir, crear trabajos derivados de, vender o de cualquier otra manera explotar cualquiera de los contenidos, códigos, datos o materiales en o disponibles a través del Sitio Web. Usted se obliga además a no alterar, editar, borrar, quitar, o de otra manera cambiar el significado o la apariencia de, o cambiar el propósito de, cualquiera de los contenidos, códigos, datos o materiales en o disponibles a través del Sitio Web, incluyendo, sin limitación, la alteración o retiro de cualquier marca comercial, marca registrada, logo, marca de servicios o cualquier otro contenido de propiedad o notificación de derechos de propiedad. Usted reconoce que no adquiere ningún derecho de propiedad al descargar algún material con derechos de autor de o a través del Sitio Web. Si usted hace otro uso del Sitio Web, o de los contenidos, códigos, datos o materiales que ahí se encuentren o que estén disponibles a través del Sitio Web, a no ser como se ha estipulado anteriormente, usted puede violar las leyes de derechos de autor y otras leyes de los Estados Unidos y de otros países, así como las leyes estatales aplicables, y puede ser sujeto a responsabilidad legal por dicho uso no autorizado. </p>"
        `).isMaximized();
		}

		//Terminos y Condiciones
		function aviso()
		{
			alertify.minimalDialog || alertify.dialog('minimalDialog',function(){
					return {
						main:function(content){
							this.setContent(content);
						}
					};
				});

				alertify.minimalDialog(`<div class='panel-leftheading'> <h3 class='panel-lefttitle'><strong>Aviso de Privacidad</strong></h3> </div> <div class='panel-rightbody'> <p> En cumplimiento con la Ley Federal de Protección de Datos Personales en Posesión de los Particulares y con el fin de Asegurar la protección y privacidad de los sus datos personales, así como regular el acceso, rectificación, cancelación y oposición del manejo de los mismos (Fundamento jurídico: Art. 16 Constitucional Art. 1 y 2 LFPDPPP) se suscribe el presente Aviso de privacidad, por parte de CORPORATION TRAVEL, S.A. DE C.V. con domicilio en Chimalpopoca No 231, Ciudad del Sol, C. P. 45050, Zapopan Jalisco, México. </p><p> En CORPORATION TRAVEL, S.A. DE C.V. somos responsables de la protección y tratamiento de sus datos personales, en caso de contar con ellos. Nuestro compromiso es proteger cualquier información personal que usted nos proporcione y realizar todo esfuerzo razonable para utilizarla de conformidad con lo dispuesto por la Ley. Si usted tiene preguntas o dudas acerca de su privacidad al momento de que le brindemos nuestros servicios, o trabajar para nosotros, por favor contáctenos a través de nuestra línea Telefónica en la Ciudad de Zapopan, Jalisco. al Teléfono: (33) 1078 8080, Para atender asuntos relacionados con el manejo de datos personales trabajarán con usted para resolver cualquier duda que tenga acerca de este Aviso de Privacidad. Sus datos personales serán utilizados para las siguientes finalidades: Proveer los servicios requeridos por Usted; Dar cumplimiento a obligaciones contraídas con nuestros clientes; Evaluar la calidad de nuestros servicios; Elaborar las facturas que amparan los productos o servicios contratados; Procesar, completar y darle seguimiento a órdenes; Envío de correo electrónico con información y publicidad propia y de terceros; Notificarle nuestras promociones y otra información relacionada con nuestros servicios. También utilizamos esta información personal para darle a usted información relacionada con su cuenta, los productos o servicios que usted haya adquirido de nosotros, para entender mejor sus necesidades e intereses, para mejorar nuestro servicio y para personalizar comunicaciones y su experiencia en la red. Para las finalidades señaladas en el presente aviso de privacidad, podemos recabar sus datos personales de la forma siguiente: cuando Usted nos los proporciona directamente al trabajar con nosotros como parte de nuestro personal o bien al tener algún tipo de trato con usted o personal de su Empresa, de un vendedor o de un ejecutivo de cuenta, y cuando obtenemos información a través de otras fuentes que están permitidas por la Ley. Datos que recabamos, en forma directa o a través de otras fuentes permitidas por la Ley: - Nombre completo, dirección completa, teléfono fijo (Casa u oficina), teléfono celular, correo electrónico, sexo, fecha de nacimiento, estado civil, Registro Federal de Contribuyentes, Clave Única de Registro de Población. Datos personales sensibles.- En la información que requerimos para trabajar con nosotros, para la facturación y entrega de nuestros productos, ya sea por medios propios, de subsidiarias y/o por mensajería, no figuran sus datos personales sensibles. ¿Cómo puede limitar el uso o divulgación de sus datos personales?- Si usted es nuestro cliente, puede dejar de recibir mensajes promocionales, ya sea por teléfono fijo o celular, correo directo y/o electrónico a la dirección de correo electrónico: correo@example.com, o directamente en nuestras oficinas ubicadas la calle Chimalpopoca No 231, Ciudad del Sol, C. P. 45050, Zapopan Jalisco, México. </p><p> Nos comprometemos a no transferir su información personal a terceros sin su consentimiento, salvo solicitud expresa de alguna autoridad competente o las excepciones previstas en el artículo 37 de la Ley Federal de Protección de Datos Personales en Posesión de los Particulares, así como realizar esta transferencia en los términos que fija esa Ley En caso de que COPORATION TRAVEL, S.A. DE C.V.. llegare a transferir tus datos personales a alguno de sus proveedores con el fin de llevar al cabo las finalidades del tratamiento establecidas en el presente aviso de privacidad, lo hará previa celebración de convenios de confidencialidad y, siempre y cuando: (1) el proveedor o persona a quien se le transmitan acepte someter el tratamiento de los datos personales al presente aviso de privacidad y, (2) no se trate de alguno de los supuestos establecidos en el artículo 37 de la Ley. Si usted no manifiesta su oposición para que sus datos personales sean transferidos a terceros, se entenderá que ha otorgado a COPORATION TRAVEL, S.A. DE C.V. consentimiento para ello. El tratamiento de sus datos personales será el que resulte necesario, adecuado y relevante en relación con las finalidades previstas en esta Política de Privacidad, COPORATION TRAVEL, S.A. DE C.V. cumple los principios de protección de datos personales establecidos por la Ley Federal de Protección de Datos Personales en Posesión de los Particulares y adopta las medidas necesarias para su aplicación, así como también tomamos las medidas necesarias y suficientes para procurar que esta Política de Privacidad sea respetada. Cualquier titular o, en su caso, su representante legal podrá(n) ejercer los derechos de acceso, rectificación, cancelación u oposición, y COPORATION TRAVEL, S.A. DE C.V. proveerá los medios que le(s) permita(n) un oportuno ejercicio de sus derechos. El ejercicio de los derechos de acceso, rectificación, cancelación, oposición, limitación de uso o la revocación del consentimiento, podrá solicitarse por escrito en el área de Inteligencia y Base de Datos de COPORATION TRAVEL, S.A. DE C.V., al correo electrónico: correo@example.com. La revocación del consentimiento puede efectuarse en cualquier momento, sin que se atribuyan efectos retroactivos. Para iniciar el proceso de revocación, deberá indicar de forma precisa el consentimiento que desea revocar por escrito. </p><p> CORPORATION TRAVEL, S.A. DE C.V. se reserva el derecho de efectuar en cualquier momento modificaciones o actualizaciones al presente Aviso de Privacidad, para la atención de novedades legislativas, políticas internas o nuevos requerimiento para la prestación u ofrecimiento de nuestros servicios o productos. Si Usted considera que su derechos de protección de datos personales ha sido lesionado por alguna conducta de nuestros empleados o de nuestras actuaciones o respuestas, presume que en el tratamiento de sus datos personales existe alguna violación a las disposiciones previstas, en la Ley Federal de Protección de Datos Personales en Posesión de los Particulares, podrá interponer la queja o denuncia correspondiente ante el IFAI, para mayor información visite www.ifai.org.mx. </p>`).isMaximized();
		}


		<?php

			//error de valdiacion			
			if(isset($_POST['b_ingresar']))
			{

				if($validar=="" && $usuario_bloqueado=="")
				{
					?>
						error_ingreso();
					<?php
				}			
				else if($usuario_bloqueado!="")
				{
					?>
					usuario_bloqueado();
					<?php
				}
			}

			if(isset($_GET['invalid']))
			{
				?>
					error_codigo_validacion();
				<?php
			}
		?>
	</script>





</body>

</html>
