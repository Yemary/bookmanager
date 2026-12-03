<?php

// Nombre del género en español
function etiqueta_tipo(string $tipo): string
{
    $etiquetas = [
        'business'     => 'Negocios',
        'mod_cook'     => 'Cocina moderna',
        'trad_cook'    => 'Cocina tradicional',
        'popular_comp' => 'Computación popular',
        'psychology'   => 'Psicología',
        'UNDECIDED'    => 'Sin definir',
    ];
    return $etiquetas[$tipo] ?? $tipo;
}

function icono_tipo(string $tipo): string
{
    $iconos = [
        'business'     => 'bi-briefcase',
        'mod_cook'     => 'bi-cup-hot',
        'trad_cook'    => 'bi-egg-fried',
        'popular_comp' => 'bi-pc-display',
        'psychology'   => 'bi-lightbulb',
        'UNDECIDED'    => 'bi-question-circle',
    ];
    return $iconos[$tipo] ?? 'bi-book';
}

// ---------- Estado del libro ----------

function etiqueta_estado(string $estado): string
{
    $etiquetas = [
        'disponible'    => 'Disponible',
        'no_disponible' => 'No disponible',
        'caducado'      => 'Caducado',
    ];
    return $etiquetas[$estado] ?? $estado;
}

// Cinta sobre la portada (solo si NO está disponible)
function cinta_estado(string $estado): string
{
    if ($estado === 'disponible') {
        return '';
    }
    return '<span class="estado-badge estado-' . htmlspecialchars($estado) . '">'
         . htmlspecialchars(etiqueta_estado($estado)) . '</span>';
}

// Etiqueta redonda para tablas y formularios
function pill_estado(string $estado): string
{
    return '<span class="estado-pill estado-' . htmlspecialchars($estado) . '">'
         . htmlspecialchars(etiqueta_estado($estado)) . '</span>';
}


const PORTADAS_EXT = ['jpg', 'jpeg', 'png', 'webp'];

function carpeta_portadas(): string
{
    return __DIR__ . '/../assets/img/portadas/';
}

function id_portada_seguro(string $id): bool
{
    return (bool) preg_match('/^[A-Za-z0-9_-]{1,10}$/', $id);
}

function portada_url(string $id): ?string
{
    if (!id_portada_seguro($id)) {
        return null;
    }
    foreach (PORTADAS_EXT as $ext) {
        $ruta = carpeta_portadas() . $id . '.' . $ext;
        if (is_file($ruta)) {
            return BASE_URL . '/assets/img/portadas/' . $id . '.' . $ext . '?v=' . filemtime($ruta);
        }
    }
    return null;
}

function borrar_portada(string $id): void
{
    if (!id_portada_seguro($id)) {
        return;
    }
    foreach (PORTADAS_EXT as $ext) {
        $ruta = carpeta_portadas() . $id . '.' . $ext;
        if (is_file($ruta)) {
            unlink($ruta);
        }
    }
}

function portada_libro(string $titulo, string $tipo, string $tamano = '', string $id = ''): string
{
    $url = $id !== '' ? portada_url($id) : null;

    if ($url !== null) {
        return '<div class="book-photo ' . $tamano . '">'
             . '<img src="' . htmlspecialchars($url) . '" alt="Portada de ' . htmlspecialchars($titulo) . '" loading="lazy">'
             . '</div>';
    }

    $clase = preg_replace('/[^a-z_]/', '', strtolower($tipo));
    return '<div class="book-cover tipo-' . $clase . ' ' . $tamano . '">'
         . '<div class="book-cover-inner">'
         . '<span class="book-cover-title">' . htmlspecialchars($titulo) . '</span>'
         . '<i class="bi ' . icono_tipo($tipo) . '"></i>'
         . '</div></div>';
}