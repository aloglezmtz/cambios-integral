<?php
   require_once "./App/Configuracion/config.php";
   require_once 'Core/Gerencia/class_noticias.inc.php';
   require_once 'Core/Principal.inc.php';

  Conectar::seguridad();
  date_default_timezone_set('America/Monterrey');//zona horaria
  if(isset($_GET['fecha'])){$fecha_actual=$_GET['fecha'];}
  else{ $fecha_actual=date("Y-m-d"); }

	$not=new Noticia;
	$listado_oficinas=$not->obtener_oficinas_permitidas($_SESSION['rol']);
	$lista_oficinas=explode(",",$listado_oficinas);

?>
<!DOCTYPE html>
<html lang='es' class=''>

	<head>
		<?php require_once "./App/metas.php"; ?>
		<link rel="stylesheet" href="<?php echo dominio; ?>/css/calendario.css">
		<style>
				@import url('https://fonts.googleapis.com/css?family=Open+Sans:400,700');			
				::selection { background: #808080; color: #E6E6E6;		}
				::-moz-selection { background: #808080; color: #E6E6E6;		}
				body {	 background-color: #f9f7f1;	  color: #404040;  padding: 20px;		}
				blockquote {font-family: 'Oswald', sans-serif;  line-height: 1.2em;  font-size: 1.8em;  column-span: 2;  -webkit-column-span: 2;  margin: 0px;  padding: 0px;  margin-left: 5px;	}
				h1 {  font-family: 'Oswald', sans-serif;  text-transform: uppercase;  font-size: 4em;  line-height: 1em;  text-align: center; font-weight: 700;	  padding: 0px;  margin: 0px;  margin-bottom: 32px;		}
				h2,
				h3,
				h4,
				h5,
				h6 { font-family: 'PT Sans Narrow', sans-serif;	}
				h2 {  font-size: 3em; line-height: 1em; margin-top: 10px;  margin-bottom: 10px;	}
				h3 { font-size: 2.4em; margin: 0px;  padding: 0px;  line-height: 0.8em;  padding-top: 20px;	}
				.time {  text-align: center; font-family: 'PT Sans Narrow', sans-serif; border-top: 3px solid #333;  border-bottom: 3px solid #333; font-size: 1.6em;  padding-top: 12px;  padding-bottom: 12px;  margin-bottom: 30px;  font-weight: 700;  text-transform: uppercase;		}
				@media only all and (min-width: 600px) {
			  article {	-moz-columns: 3;
				-webkit-columns: 3;	columns: 3;		-webkit-column-gap: 40px;	-moz-column-gap: 40px;column-gap: 40px;	line-height: 1.5em;	font-size: 1em;	-webkit-column-rule: 2px outset #444;	-moz-column-rule: 2px outset #444;column-rule: 2px outset #444;	  }
			  h1 {		font-size: 8em;column-span: all;	-webkit-column-span: all;  }
        .time {	column-span: all;-webkit-column-span: all;  }
        p {text-align: justify;text-justify: inter-word;	-webkit-hyphens: auto;-moz-hyphens: auto;-ms-hyphens: auto;	hyphens: auto;font-weight:bold;	font-size:16px;  }	}
        .altura-noticias{	height:250px!important;border-right:3px solid #333333;	border-bottom:2px solid #333333;}
        .color_mujer{ color:#F7A9A9;  }
        .color_hombre{ color:#56B4CB; }
		</style>
	</head>
	<body>
		<?php
			require_once("App/Elementos/nav-principal.php");
			require_once('App/Mensajes/mensajes.php');
		?>

		<br/>
		<br/>
		<br/>
			<link href='https://fonts.googleapis.com/css?family=PT+Sans+Narrow:400,700|PT+Serif+Caption|PT+Serif:400,700,400italic,700italic|Oswald:400,700' rel='stylesheet' type='text/css'>
			<article>
			  <h1>Cumpleaños Imacop</h1>
        <?php
          $fecha_abajo=date("Y-m-d", strtotime("{$fecha_actual} - 1 month"));
          $fecha_arriba=date("Y-m-d", strtotime("{$fecha_actual} + 1 month"));
        ?>
			  <div class="time">
          <a class="btn btn-white" href="./Festejados?fecha=<?php echo $fecha_abajo; ?>" role="button"><i class='fa fa-caret-square-o-left fa-2x'></i></a>
				      <time>
                Festejados de
                <?php
                  echo Helper::obtener_nombre_mes($fecha_actual)
                 ?>
             </time>
          <a class="btn btn-white" href="./Festejados?fecha=<?php echo $fecha_arriba; ?>" role="button"><i class='fa fa-caret-square-o-right fa-2x'></i></a>
			  </div>
			</article>

			  <?php
          $mes=$fecha_actual[5].$fecha_actual[6];
					$pri=new Principio;
					$empleado=$pri->empleados_festejados($mes);
					$tam_empleados=count($empleado);
					for($i=0;$i<$tam_empleados;$i++)
					{
            ?>
            <div class='col-md-6'>
                <div class="panel panel-default">
                  <div class="panel-body">
                    <?php
                      $pri=new Principio;
                      $foto=$pri->foto_empleado((int)$empleado[$i]['id_empleado']);
                      if($foto==""){
                        if($empleado[$i]['sexo']=="M"){
                          echo "<i style='height:50px;' class='fa fa-male fa-3x  color_hombre'></i>";
                        }else{
                            echo "<i style='height:50px;' class='fa fa-female fa-3x color_mujer'></i>";
                        }
                      }
                      else
                      {
                          $image_result=Helper::verificar_existencia_imagen($foto);
                          if($image_result[1]==true)
                          {
                            ?>
                            <img style='height:50px;' src="<?php echo $foto; ?>" alt=".foto empleado." class="img-rounded">
                            <?php
                          }
                          else{
                            if($empleado[$i]['sexo']=="M"){
                              echo "<i style='height:50px;' class='fa fa-male fa-3x  color_hombre'></i>";
                            }else{
                                echo "<i style='height:50px;' class='fa fa-female fa-3x color_mujer'></i>";
                            }
                          }
                      }

                    ?>
                    &nbsp;&nbsp;<span class='texto_sans'><?php echo $empleado[$i]['nombre']; ?></span>
                    &nbsp;&nbsp;<span class='texto_sans'>( <?php echo strftime("%e de %B", strtotime($empleado[$i]['fecha_nacimiento'])); ?> )</span>
                    &nbsp;&nbsp;<a href="mailto:<?php echo $empleado[$i]['correo']; ?>?Subject=Feliz Cumpleaños" data-toggle="tooltip" data-placement="top" title='Enviar Felicitación' ><i class='fa fa-envelope-open fa-2x'></i></a>
                  </div>
                </div>
            </div>
            <?php
          }
			  ?>



				<!--******************************************************************************************** -->
				<?php	require_once 'gadgets.php'; ?>




    		<?php
          require_once "./App/scripts.php";
    			require_once 'gadget_scripts.php';
    		?>




	</body>
</html>
