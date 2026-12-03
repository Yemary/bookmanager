<?php

function dinero(float $monto): string
{
    return '$' . number_format($monto, 2);
}

function etiqueta_metodo(string $metodo): string
{
    $etiquetas = [
        'tarjeta'       => 'Tarjeta',
        'transferencia' => 'Transferencia bancaria',
        'efectivo'      => 'Efectivo',
    ];
    return $etiquetas[$metodo] ?? $metodo;
}

function icono_metodo(string $metodo): string
{
    $iconos = [
        'tarjeta'       => 'bi-credit-card',
        'transferencia' => 'bi-bank',
        'efectivo'      => 'bi-cash-coin',
    ];
    return $iconos[$metodo] ?? 'bi-wallet2';
}

function etiqueta_pedido(string $estado): string
{
    $etiquetas = [
        'pendiente' => 'Pendiente de pago',
        'pagado'    => 'Pagado',
        'cancelado' => 'Cancelado',
    ];
    return $etiquetas[$estado] ?? $estado;
}

function pill_pedido(string $estado): string
{
    return '<span class="estado-pill pill-' . htmlspecialchars($estado) . '">'
         . htmlspecialchars(etiqueta_pedido($estado)) . '</span>';
}