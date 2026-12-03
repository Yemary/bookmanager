<?php
require_once __DIR__ . '/../config/config.php';
$titulo_pagina = $titulo_pagina ?? 'BookManager';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo_pagina) ?> | BookManager</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>
<body class="auth-page">

    <!-- Boceto: estantería con libros, planta y globo terráqueo -->
    <div class="deco deco-shelf">
        <svg viewBox="0 0 260 320" aria-hidden="true">
            <rect x="10" y="10" width="240" height="300" rx="6"/>
            <line x1="10" y1="110" x2="250" y2="110"/>
            <line x1="10" y1="210" x2="250" y2="210"/>
            <!-- estante de arriba -->
            <rect x="24" y="40" width="22" height="70" rx="2"/>
            <line x1="24" y1="58" x2="46" y2="58"/>
            <rect x="48" y="28" width="18" height="82" rx="2"/>
            <line x1="48" y1="46" x2="66" y2="46"/>
            <rect x="68" y="50" width="26" height="60" rx="2"/>
            <line x1="68" y1="68" x2="94" y2="68"/>
            <rect x="104" y="44" width="20" height="66" rx="2" transform="rotate(14 124 110)"/>
            <rect x="136" y="36" width="24" height="74" rx="2"/>
            <line x1="136" y1="54" x2="160" y2="54"/>
            <path d="M196 110 l4 -24 h28 l4 24"/>
            <path d="M214 86 c-10 -14 -4 -26 0 -34 c6 8 10 20 0 34"/>
            <path d="M214 86 c10 -12 20 -14 26 -12 c-4 10 -14 16 -26 12"/>
            <!-- estante del medio -->
            <rect x="24" y="140" width="28" height="70" rx="2"/>
            <line x1="24" y1="158" x2="52" y2="158"/>
            <rect x="54" y="128" width="20" height="82" rx="2"/>
            <rect x="76" y="150" width="24" height="60" rx="2"/>
            <line x1="76" y1="168" x2="100" y2="168"/>
            <rect x="130" y="190" width="90" height="20" rx="2"/>
            <rect x="140" y="170" width="76" height="20" rx="2"/>
            <rect x="134" y="150" width="84" height="20" rx="2"/>
            <!-- estante de abajo -->
            <rect x="26" y="248" width="24" height="62" rx="2"/>
            <rect x="52" y="236" width="20" height="74" rx="2"/>
            <line x1="52" y1="254" x2="72" y2="254"/>
            <rect x="74" y="256" width="26" height="54" rx="2"/>
            <circle cx="190" cy="268" r="26"/>
            <path d="M164 268 h52"/>
            <ellipse cx="190" cy="268" rx="12" ry="26"/>
            <path d="M178 294 h24 l4 16 h-32z"/>
        </svg>
    </div>

    <!-- Boceto: pila de libros con taza de café -->
    <div class="deco deco-stack">
        <svg viewBox="0 0 220 200" aria-hidden="true">
            <rect x="20" y="150" width="150" height="26" rx="3"/>
            <path d="M40 150 v26 M48 150 v26"/>
            <rect x="32" y="122" width="126" height="28" rx="3"/>
            <path d="M146 122 v28 M138 122 v28"/>
            <rect x="26" y="96" width="136" height="26" rx="3"/>
            <path d="M44 96 v26 M52 96 v26"/>
            <path d="M64 62 h50 v22 q0 12 -25 12 q-25 0 -25 -12z"/>
            <path d="M114 70 h8 a8 8 0 0 1 0 16 h-8"/>
            <path d="M78 50 q-6 -8 0 -14 q6 -6 0 -14"/>
            <path d="M98 50 q-6 -8 0 -14 q6 -6 0 -14"/>
        </svg>
    </div>

    <!-- Boceto: libro abierto con marcador -->
    <div class="deco deco-open">
        <svg viewBox="0 0 220 140" aria-hidden="true">
            <path d="M110 30 C80 14 40 14 12 28 V112 C40 98 80 98 110 114 C140 98 180 98 208 112 V28 C180 14 140 14 110 30 Z"/>
            <line x1="110" y1="30" x2="110" y2="114"/>
            <path d="M30 48 q28 -6 62 6 M30 64 q28 -6 62 6 M30 80 q28 -6 62 6"/>
            <path d="M128 54 q34 -12 62 -6 M128 70 q34 -12 62 -6 M128 86 q34 -12 62 -6"/>
            <path d="M150 14 v40 l9 -8 l9 8 v-40"/>
        </svg>
    </div>

    <i class="deco deco-icon deco-icon-1 bi bi-bookmark-heart"></i>
    <i class="deco deco-icon deco-icon-2 bi bi-stars"></i>
    <i class="deco deco-icon deco-icon-3 bi bi-journal-bookmark"></i>

    <div class="auth-card">
        <div class="auth-avatar"><span><i class="bi bi-book-half"></i></span></div>
        <div class="auth-brand">BookManager<small>Librería</small></div>