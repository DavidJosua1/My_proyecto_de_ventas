<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ProductoModel;

class Reporte extends BaseController
{
  public function venta()
  {
    // 🔒 Seguridad
    if (!session('logged_in') || !session('ultima_venta')) {
      return redirect()->to('/');
    }

    $idVenta = session('ultima_venta');

    $ventaModel = new VentaModel();
    $detalleModel = new DetalleVentaModel();

    $venta = $ventaModel->find($idVenta);

    $detalles = $detalleModel
      ->select('detalle_venta.*, productos.nombre')
      ->join('productos', 'productos.id_producto = detalle_venta.id_producto')
      ->where('id_venta', $idVenta)
      ->findAll();

    // 📄 HTML
    $html = view('reportes/venta_pdf', [
      'venta' => $venta,
      'detalles' => $detalles
    ]);

    // 🧾 PDF
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Mostrar en navegador
    return $dompdf->stream("reporte_venta_$idVenta.pdf", [
      'Attachment' => false // true = descarga directa
    ]);
  }
}
