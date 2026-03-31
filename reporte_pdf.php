<?php
require_once '../config.php';
require_once '../vendor/autoload.php'; // Requiere DomPDF
permitirSolo(['admin']);

use Dompdf\Dompdf;

// Obtener estadísticas reales
$ventas = $pdo->query("SELECT l.nombre_fantasia, SUM(p.total) as total_ventas, COUNT(p.id) as cant 
                       FROM pedidos p 
                       JOIN locales_puestos l ON p.id_puesto = l.id 
                       WHERE p.estado = 'entregado' 
                       GROUP BY l.id ORDER BY total_ventas DESC")->fetchAll();

$html = '
<style>
    body { font-family: sans-serif; color: #333; }
    .header { text-align: center; border-bottom: 2px solid #6366f1; padding-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th { background: #6366f1; color: white; padding: 10px; text-align: left; }
    td { padding: 10px; border-bottom: 1px solid #eee; }
    .total-box { margin-top: 30px; background: #f8fafc; padding: 20px; text-align: right; }
</style>

<div class="header">
    <h1>Reporte de Rendimiento - Feria Pro</h1>
    <p>Fecha de emisión: '.date('d/m/Y H:i').'</p>
</div>

<h3>Ventas por Puesto</h3>
<table>
    <thead>
        <tr>
            <th>Puesto</th>
            <th>Pedidos</th>
            <th>Total Recaudado</th>
        </tr>
    </thead>
    <tbody>';

$gran_total = 0;
foreach($ventas as $v) {
    $html .= '<tr>
                <td>'.$v['nombre_fantasia'].'</td>
                <td>'.$v['cant'].'</td>
                <td>$'.number_format($v['total_ventas'], 2).'</td>
              </tr>';
    $gran_total += $v['total_ventas'];
}

$html .= '    </tbody>
</table>

<div class="total-box">
    <h2>Total General de la Feria: $'.number_format($gran_total, 2).'</h2>
</div>';

// Inicializar Dompdf
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Reporte_FeriaPro_".date('Y-m-d').".pdf", ["Attachment" => false]);