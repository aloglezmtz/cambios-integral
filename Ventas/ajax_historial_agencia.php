<?php
require_once "../../App/Configuracion/config.php";
require_once "../../Core/Ventas/class_agencias.inc.php";

$id_agencia = (int)($_POST['id_agencia'] ?? 0);

function styleComision($val) {
    if (floatval($val) > 18.0) {
        return 'style="background-color: #1d4ed8 !important; color: #ffffff !important; font-weight: 700; text-align: center; border-radius: 4px;"';
    }
    return '';
}

if ($id_agencia > 0) {
    $ag = new Agencia();
    $historial = $ag->obtener_historial($id_agencia);
    
    if (count($historial) > 0) {
        foreach ($historial as $h): 
            $usuario_mod = $h['nombre_usuario_modifico'] ?? $h['nombre_usuario'] ?? 'N/A';
        ?>
            <div class="panel <?= ($h['tipo'] == 'Alta' ? 'panel-success' : 'panel-info') ?>" style="margin-bottom: 15px; font-size: 12px;">
                <div class="panel-heading" style="padding: 6px 12px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color:#ffffff;">
                    <div class="row" style="align-items:center;">
                        <div class="col-md-4"><b>Fecha:</b> <?= htmlspecialchars($h['fecha_ultima_mod'] ?? $h['fecha_creacion']); ?></div>
                        <div class="col-md-4 text-center">
                            <span class="label label-primary" style="font-size:0.75rem; background:#3b82f6;"><?= strtoupper(htmlspecialchars($h['tipo'] ?? 'Modificacion')); ?></span>
                        </div>
                        <div class="col-md-4 text-right"><b>Modificó:</b> <?= htmlspecialchars($usuario_mod); ?></div>
                    </div>
                </div>
                <div class="panel-body" style="padding: 12px;">
                    <div class="row">
                        <!-- DATOS GENERALES -->
                        <div class="col-md-4">
                            <h5 style="margin-top:0; border-bottom: 2px solid #e2e8f0; color: #1e3a8a; font-weight:700; padding-bottom:4px;">DATOS GENERALES</h5>
                            <b>Agencia:</b> <?= htmlspecialchars($h['nombre']); ?><br>
                            <b>RFC:</b> <?= htmlspecialchars($h['rfc']); ?><br>
                            <b>Tel:</b> <?= htmlspecialchars($h['telefono']); ?><br>
                            <b>Correo:</b> <?= htmlspecialchars($h['correo']); ?><br>
                            <b>Estatus:</b> <?= ($h['estatus'] == '1' ? '<span class="label label-success">Activo</span>' : '<span class="label label-danger">Inactivo</span>'); ?><br>
                            <b>Valoración:</b> <?= htmlspecialchars($h['valoracion']); ?>
                        </div>

                        <!-- COMISIONES NACIONALES -->
                        <div class="col-md-4">
                            <h5 style="margin-top:0; border-bottom: 2px solid #e2e8f0; color: #b91c1c; font-weight:700; padding-bottom:4px;">COMISIONES (NAC)</h5>
                            <table class="table table-condensed table-bordered" style="margin-bottom:0; font-size: 11px;">
                                <tr>
                                    <th style="width:65%;">Nacional Individual</th><td <?= styleComision($h['com_nacional'] ?? 0); ?>><?= $h['com_nacional']; ?>%</td>
                                </tr>
                                <tr>
                                    <th>Grupal Nacional</th><td <?= styleComision($h['com_grupos'] ?? 0); ?>><?= $h['com_grupos']; ?>%</td>
                                </tr>
                            </table>
                        </div>

                        <!-- COMISIONES INTERNACIONALES -->
                        <div class="col-md-4">
                            <h5 style="margin-top:0; border-bottom: 2px solid #e2e8f0; color: #1d4ed8; font-weight:700; padding-bottom:4px;">COMISIONES (INT)</h5>
                            <table class="table table-condensed table-bordered" style="margin-bottom:0; font-size: 11px;">
                                <tr>
                                    <th style="width:65%;">Internacional Individual</th><td <?= styleComision($h['com_internacional'] ?? 0); ?>><?= $h['com_internacional']; ?>%</td>
                                </tr>
                                <tr>
                                    <th>Grupal Internacional</th><td <?= styleComision($h['com_grupos_internacional'] ?? 0); ?>><?= $h['com_grupos_internacional']; ?>%</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row" style="margin-top:12px;">
                        <!-- CRÉDITO Y OTROS -->
                        <div class="col-md-4">
                            <h5 style="margin-top:0; border-bottom: 2px solid #e2e8f0; color: #1e3a8a; font-weight:700; padding-bottom:4px;">CRÉDITO Y OTROS</h5>
                            <b>Tiene Crédito:</b> <?= ($h['tiene_credito'] == '1' ? '<span class="text-success" style="font-weight:700;">SÍ</span>' : 'NO'); ?><br>
                            <b>Límite:</b> $<?= number_format((float)($h['limite_credito'] ?? 0), 2); ?><br>
                            <b>Día Corte:</b> <?= htmlspecialchars($h['dia_corte_credito'] ?? '-'); ?><br>
                            <b>Convenio:</b> <?= htmlspecialchars($h['convenio'] ?? '-'); ?><br>
                            <b>Referencia:</b> <?= htmlspecialchars($h['referencia'] ?? '-'); ?>
                        </div>

                      
                        <div class="col-md-4">
                            
                        </div>

                        <!-- NEGOCIACIÓN Y AUDITORÍA -->
                        <div class="col-md-4">
                            <h5 style="margin-top:0; border-bottom: 2px solid #e2e8f0; color: #1e3a8a; font-weight:700; padding-bottom:4px;">NEGOCIACIÓN Y CAPTURA</h5>
                            <b>Fecha Negoc:</b> <?= htmlspecialchars($h['fecha_negociacion'] ?? '-'); ?><br>
                            <b>Negociador:</b> <?php 
                                if (!empty($h['id_negociador'])) {
                                    $neg = new Agencia();
                                    echo htmlspecialchars($neg->getNombreUsuario((int)$h['id_negociador']) ?? 'Pendiente');
                                } else { echo "Pendiente"; }
                            ?><br>
                            <b>Capturó Inicial:</b> <?= htmlspecialchars($h['nombre_usuario'] ?? 'N/A'); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach;
    } else {
        echo "<div class='alert alert-warning text-center'>No se encontró historial para esta agencia.</div>";
    }
} else {
    echo "<div class='alert alert-danger text-center'>ID de agencia no válido.</div>";
}
?>
