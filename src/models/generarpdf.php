<?php

require_once __DIR__ . '../../../vendor/autoload.php';

if (ob_get_length()) {
    ob_clean();
}

$input = json_decode(file_get_contents('php://input'), true);

$datos = $input['datos'] ?? [];
$imagen = $input['imagen'] ?? '';

if (empty($datos)) {
    http_response_code(400);
    exit('No hay datos para generar el PDF');
}

date_default_timezone_set('America/El_Salvador');

$fechaReporte = date('d/m/Y H:i:s');

 
$filas = "";

foreach ($datos as $producto => $info) {
    $filas .= "<tr>
        <td>$producto</td>
        <td>{$info}</td>
    </tr>";
}
arsort($datos);

$productoTop = array_key_first($datos);
$cantidadTop = $datos[$productoTop];
$html = "
    <h3>Resumen</h3>
    <p>El producto más producido es <strong>$productoTop</strong> con una cantidad de <strong>$cantidadTop kg</strong>.</p>
    <h3>Gráfico</h3>
    <img src='$imagen' width='600'>

    <h3>Datos</h3>
    <table border='1' width='100%' cellpadding='5' cellspacing='0'>
        <tr>
            <th>Producto</th>
            <th>Información</th>
        </tr>
        $filas
    </table>
";

$mpdf = new \Mpdf\Mpdf([
    'margin_top' => 50,
    'margin_bottom' => 20,
]);

$logoPath = __DIR__ . '/../../img/logo.png';

$header = '
    <table width="100%">
        <tr>
            <td width="30%">
                <img src="' . $logoPath . '" width="100">
            </td>
            <td width="70%" style="text-align: right;">
                <h2>Reporte de productos y sus producciones</h2>
                <small>Generado en: ' . $fechaReporte . '</small>
            </td>
        </tr>
    </table>
    <hr>
';

$mpdf->SetHTMLHeader($header);
$mpdf->WriteHTML($html);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="reporte_clima.pdf"');

echo $mpdf->Output('', 'S');
exit;
?>