<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/helpers.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],97)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	if(isset($_POST['b_guardar'])){
		$bli=new Blitz;
		$bli->subir_solo_imagenes((int)$_POST['c_id']);
		exit;
	}


	if(isset($_GET['eliminar'])){
		$bli=new Blitz;
		$bli->eliminar_imagen($_GET['eliminar'],$_GET['id']);
	}


?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">
	<style>
		.botonInputFileModificado	{	border-radius: 5px;background-color: #fff;	color: gray;	border: 2px solid #eee;	width: 200px;	height:80px;	font-size:16px;	padding-top:25px;	}
		.botonInputFileModificado .inputImagenOculto {opacity: 0;	position: absolute;	margin-left: -125px;	width: 225px;	}
		.botonInputFileModificado .boton {	text-align: center;	}
		.gallery{	background:#eee;	min-height:250px;	}
	</style>
	<script>
		function validar_eliminar(id,id_blitz)
		{
			var r=confirm("Seguro Que Deseas Eliminar el Registro?");
			if (r == true)
			{
				window.location='../Ventas/BlitzImagenes?eliminar='+id+'&id='+id_blitz;
			}
			else
			{
				alert('Operación cancelada');
				return false;
			}
		}
	</script>
</head>

<body>

		<?php	require_once("../../App/Elementos/nav-modulos.php"); 	?>

		<!-- Page Content -->
    <div class="row">
			<!-- Container -->
			<div class='col-md-12'>

				<div class='col-md-3'></div>

				<div class='col-md-9'>

					<h3 class='animated pulse infinite'>
						<span class='glyphicon glyphicon-edit'></span>
							Editar Blitz Mundo Imacop
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Editar Blitz Mundo Imacop
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


								<input type="hidden" class="form-control" name='c_id' value="<?php echo $_GET['id']; ?>">


								<div class="col-md-12 col-sm-12 col-xs-12">
										<div class="botonInputFileModificado">
											<input type="file" accept="image/*" class="inputImagenOculto" id="gallery-photo-add" name="c_imagen[]" multiple />
											<div class="boton">Click <b>Aqui</b> Subir Archivos</div>
										</div>
										<div class="gallery" id='gallery'></div>
								</div>

						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->

								<!-- Guardar -->
								<button type="submit" name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/EditBlitz?id=<?php echo $_GET['id']; ?>'" type="button" class="btn btn-danger">Cancelar</button>
						</div>

					</div><!-- Panel -->
				</form>




				<div class="table-responsive ">
					<h4>Lista de Imagenes</h4>
					<table  id="mytable" class="table table-striped table-bordered table-list">
						<thead>
							<tr>
								<th>Imagen</th>
								<th class='text-center'><span class='glyphicon glyphicon-cog'></span></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$bli=new Blitz;
							$lista_imagenes=$bli->listar_imagenes($_GET['id']);
							for($i=0;$i<sizeof($lista_imagenes);$i++)
							{
								?>
								<tr>
									<td>
										<?php
											$image_result=Helper::verificar_existencia_imagen($lista_imagenes[$i]['ruta']);
											if($image_result[1]==true)
											{
												?>
													<img src="<?php echo "../".$lista_imagenes[$i]['ruta']; ?>" class="img-responsive" alt="Responsive image" style='width:120px;' />
												<?php
											}
											else{
												echo $image_result[0];
											}
										?>
									</td>
									<td><a onClick="return validar_eliminar(<?php echo $lista_imagenes[$i]['id_imagen']; ?>,<?php echo $_GET['id']; ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>


				</div><!-- col-md-9 -->

				<!--******************************************************************************************** -->
				<?php	require_once('../../gadgets_modulos.php');	?>

			</div>
			<!--Fin del Container -->



  </div>
	<!-- /.container -->



	<?php require_once "../../App/scripts.php"; ?>
	<script>
	$(function()
	{
			var imagesPreview = function(input, placeToInsertImagePreview) {
			$( "#gallery" ).text("");
			if (input.files)
			{
				var filesAmount = input.files.length;
				for (i = 0; i < filesAmount; i++) {
					var reader = new FileReader();
					reader.onload = function(event) {
						$($.parseHTML('<img style="width:120px;">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
					}
					reader.readAsDataURL(input.files[i]);
				}
			}
		};

		$('#gallery-photo-add').on('change', function() {
			imagesPreview(this, 'div.gallery');
		});
	});
	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>

</body>

</html>
