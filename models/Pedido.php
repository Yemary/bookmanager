<?php

class Pedido
{
    public const ESTADOS = ['pendiente', 'pagado', 'cancelado'];
    public const METODOS = ['tarjeta', 'transferencia', 'efectivo'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Crea el pedido con sus libros. La tarjeta queda pagada; los otros métodos, pendientes.
    public function crear(int $idUsuario, array $items, string $metodo, ?string $marca, ?string $ultimos4): int|false
    {
        $comprables = array_values(array_filter($items, fn($i) => $i['comprable']));
        if (empty($comprables) || !in_array($metodo, self::METODOS, true)) {
            return false;
        }

        $total      = array_sum(array_column($comprables, 'subtotal'));
        $estado     = $metodo === 'tarjeta' ? 'pagado' : 'pendiente';
        $referencia = 'BM-' . strtoupper(bin2hex(random_bytes(3)));

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                'INSERT INTO pedidos (id_usuario, total, metodo_pago, tarjeta_marca, tarjeta_ultimos4, estado, referencia)
                 VALUES (:usuario, :total, :metodo, :marca, :ultimos4, :estado, :referencia)'
            );
            $stmt->execute([
                ':usuario'    => $idUsuario,
                ':total'      => $total,
                ':metodo'     => $metodo,
                ':marca'      => $marca,
                ':ultimos4'   => $ultimos4,
                ':estado'     => $estado,
                ':referencia' => $referencia,
            ]);
            $idPedido = (int) $this->db->lastInsertId();

            $stmtItem = $this->db->prepare(
                'INSERT INTO pedido_items (id_pedido, id_titulo, titulo, precio, cantidad)
                 VALUES (:pedido, :id_titulo, :titulo, :precio, :cantidad)'
            );
            $stmtVentas = $this->db->prepare(
                'UPDATE titulos SET total_ventas = COALESCE(total_ventas, 0) + :cantidad WHERE id_titulo = :id'
            );

            foreach ($comprables as $i) {
                $stmtItem->execute([
                    ':pedido'    => $idPedido,
                    ':id_titulo' => $i['id_titulo'],
                    ':titulo'    => $i['titulo'],
                    ':precio'    => $i['precio'],
                    ':cantidad'  => $i['cantidad'],
                ]);
                $stmtVentas->execute([':cantidad' => $i['cantidad'], ':id' => $i['id_titulo']]);
            }

            $this->db->commit();
            return $idPedido;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log($e->getMessage());
            return false;
        }
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.nombre, u.correo
             FROM pedidos p JOIN usuarios u ON u.id_usuario = p.id_usuario
             WHERE p.id_pedido = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getItems(int $idPedido): array
    {
        $stmt = $this->db->prepare('SELECT * FROM pedido_items WHERE id_pedido = :id ORDER BY id_item');
        $stmt->execute([':id' => $idPedido]);
        return $stmt->fetchAll();
    }

    public function getByUsuario(int $idUsuario): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.nombre, u.correo
             FROM pedidos p JOIN usuarios u ON u.id_usuario = p.id_usuario
             WHERE p.id_usuario = :id ORDER BY p.creado DESC'
        );
        $stmt->execute([':id' => $idUsuario]);
        return $stmt->fetchAll();
    }

    public function getTodos(): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.nombre, u.correo
             FROM pedidos p JOIN usuarios u ON u.id_usuario = p.id_usuario
             ORDER BY p.creado DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // pendiente -> pagado o cancelado; pagado -> cancelado. Al cancelar se devuelven las ventas.
    public function cambiarEstado(int $id, string $nuevo): bool
    {
        $pedido = $this->getById($id);
        if (!$pedido || !in_array($nuevo, self::ESTADOS, true)) {
            return false;
        }

        $permitidos = [
            'pendiente' => ['pagado', 'cancelado'],
            'pagado'    => ['cancelado'],
            'cancelado' => [],
        ];
        if (!in_array($nuevo, $permitidos[$pedido['estado']], true)) {
            return false;
        }

        $stmt = $this->db->prepare('UPDATE pedidos SET estado = :estado WHERE id_pedido = :id');
        $ok = $stmt->execute([':estado' => $nuevo, ':id' => $id]);

        if ($ok && $nuevo === 'cancelado') {
            $stmtVentas = $this->db->prepare(
                'UPDATE titulos SET total_ventas = GREATEST(0, COALESCE(total_ventas, 0) - :cantidad) WHERE id_titulo = :id'
            );
            foreach ($this->getItems($id) as $item) {
                $stmtVentas->execute([':cantidad' => $item['cantidad'], ':id' => $item['id_titulo']]);
            }
        }
        return $ok;
    }
}