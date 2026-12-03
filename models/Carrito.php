<?php

class Carrito
{
    private const MAX_POR_LIBRO = 10;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }

    // Cantidad total de libros en el carrito (para el menú)
    public static function cantidad(): int
    {
        return array_sum($_SESSION['carrito'] ?? []);
    }

    private function libro(string $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id_titulo, titulo, tipo, precio, estado FROM titulos WHERE id_titulo = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Solo se pueden agregar libros disponibles y con precio
    public function agregar(string $id, int $cantidad = 1): bool
    {
        $libro = $this->libro($id);
        if (!$libro || $libro['estado'] !== 'disponible' || $libro['precio'] === null) {
            return false;
        }
        $cantidad = max(1, $cantidad);
        $actual = $_SESSION['carrito'][$id] ?? 0;
        $_SESSION['carrito'][$id] = min(self::MAX_POR_LIBRO, $actual + $cantidad);
        return true;
    }

    public function actualizar(string $id, int $cantidad): void
    {
        if (!isset($_SESSION['carrito'][$id])) {
            return;
        }
        if ($cantidad <= 0) {
            $this->quitar($id);
            return;
        }
        $_SESSION['carrito'][$id] = min(self::MAX_POR_LIBRO, $cantidad);
    }

    public function quitar(string $id): void
    {
        unset($_SESSION['carrito'][$id]);
    }

    public function vaciar(): void
    {
        $_SESSION['carrito'] = [];
    }

    // Lista del carrito con datos actuales de la base de datos
    public function detalle(): array
    {
        $items = [];
        foreach ($_SESSION['carrito'] as $id => $cantidad) {
            $id = (string) $id;
            $libro = $this->libro($id);
            if (!$libro) {
                unset($_SESSION['carrito'][$id]);
                continue;
            }
            $comprable = $libro['estado'] === 'disponible' && $libro['precio'] !== null;
            $precio = $libro['precio'] !== null ? (float) $libro['precio'] : 0.0;

            $items[] = [
                'id_titulo' => $libro['id_titulo'],
                'titulo'    => $libro['titulo'],
                'tipo'      => $libro['tipo'],
                'estado'    => $libro['estado'],
                'precio'    => $precio,
                'cantidad'  => (int) $cantidad,
                'subtotal'  => $comprable ? $precio * (int) $cantidad : 0.0,
                'comprable' => $comprable,
            ];
        }
        return $items;
    }

    public function total(array $items): float
    {
        return (float) array_sum(array_column($items, 'subtotal'));
    }
}