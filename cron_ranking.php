<?php
require_once '../config.php';
// Este archivo se ejecuta vía CRON cada medianoche

// 1. Resetear rankings
$pdo->query("UPDATE locales_puestos SET reputacion = 'bronce'");

// 2. Ascender a Plata (Más de 50 ventas o 1000 vistas)
$pdo->query("UPDATE locales_puestos SET reputacion = 'plata' 
            WHERE id IN (SELECT id_puesto FROM pedidos WHERE estado='entregado' GROUP BY id_puesto HAVING COUNT(*) > 50)
            OR vistas_totales > 1000");

// 3. Ascender a Oro (Más de 150 ventas y 5000 vistas)
$pdo->query("UPDATE locales_puestos SET reputacion = 'oro' 
            WHERE id IN (SELECT id_puesto FROM pedidos WHERE estado='entregado' GROUP BY id_puesto HAVING COUNT(*) > 150)
            AND vistas_totales > 5000");

echo "Ranking de la Feria actualizado correctamente.";