<?php

class Titulo
{
    public const TIPOS = [
        'business',
        'mod_cook',
        'popular_comp',
        'psychology',
        'trad_cook',
        'UNDECIDED',
    ];

    public const ESTADOS = ['disponible', 'no_disponible', 'caducado'];

    private PDO $db;
    private string $tabla = 'titulos';

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '1';
    private string $estado = 'disponible';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Convierte '' en null y el resto en número
    private function numeroOpcional($valor): ?float
    {
        $valor = trim((string) $valor);
        return $valor === '' ? null : (float) $valor;
    }

    // Copia los datos del formulario a las propiedades privadas
    private function asignar(array $d): void
    {
        $this->id_titulo    = trim($d['id_titulo'] ?? '');
        $this->titulo       = trim($d['titulo'] ?? '');
        $this->tipo         = trim($d['tipo'] ?? '');
        $this->id_pub       = trim($d['id_pub'] ?? '');
        $this->precio       = $this->numeroOpcional($d['precio'] ?? '');
        $this->avance       = $this->numeroOpcional($d['avance'] ?? '');
        $ventas             = $this->numeroOpcional($d['total_ventas'] ?? '');
        $this->total_ventas = $ventas === null ? null : (int) $ventas;
        $this->notas        = trim($d['notas'] ?? '');
        $this->fecha_pub    = trim($d['fecha_pub'] ?? '') . ' 00:00:00';
        $this->contrato     = trim($d['contrato'] ?? '1');
        $this->estado       = trim($d['estado'] ?? 'disponible');
    }

    // Devuelve una lista de errores (vacía si todo está bien)
    public function validar(array $d, bool $esNuevo = true): array
    {
        $errores = [];

        $id     = trim($d['id_titulo'] ?? '');
        $titulo = trim($d['titulo'] ?? '');
        $tipo   = trim($d['tipo'] ?? '');
        $idPub  = trim($d['id_pub'] ?? '');
        $precio = trim((string) ($d['precio'] ?? ''));
        $avance = trim((string) ($d['avance'] ?? ''));
        $ventas = trim((string) ($d['total_ventas'] ?? ''));
        $notas  = trim($d['notas'] ?? '');
        $fecha  = trim($d['fecha_pub'] ?? '');
        $contr  = trim($d['contrato'] ?? '');
        $estado = trim($d['estado'] ?? '');

        if ($esNuevo) {
            if (strlen($id) !== 6) {
                $errores[] = 'El código del título debe tener exactamente 6 caracteres.';
            } elseif (!preg_match('/^[A-Za-z0-9]{6}$/', $id)) {
                $errores[] = 'El código solo puede tener letras y números.';
            } elseif ($this->existe($id)) {
                $errores[] = 'Ya existe un título con ese código.';
            }
        }

        if ($titulo === '') {
            $errores[] = 'El título no puede estar vacío.';
        } elseif (strlen($titulo) > 60) {
            $errores[] = 'El título no puede pasar de 60 caracteres.';
        }

        if (!in_array($tipo, self::TIPOS, true)) {
            $errores[] = 'Selecciona un tipo válido.';
        }

        if ($idPub === '' || !$this->existePublicador($idPub)) {
            $errores[] = 'Selecciona una editorial válida.';
        }

        if ($precio !== '' && (!is_numeric($precio) || (float) $precio < 0)) {
            $errores[] = 'El precio debe ser un número igual o mayor que 0.';
        }

        if ($avance !== '' && (!is_numeric($avance) || (float) $avance < 0)) {
            $errores[] = 'El avance debe ser un número igual o mayor que 0.';
        }

        if ($ventas !== '' && (filter_var($ventas, FILTER_VALIDATE_INT) === false || (int) $ventas < 0)) {
            $errores[] = 'El total de ventas debe ser un número entero igual o mayor que 0.';
        }

        if (strlen($notas) > 255) {
            $errores[] = 'Las notas no pueden pasar de 255 caracteres.';
        }

        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fecha) {
            $errores[] = 'La fecha de publicación no es válida.';
        }

        if ($contr !== '0' && $contr !== '1') {
            $errores[] = 'Selecciona si tiene contrato o no.';
        }

        if (!in_array($estado, self::ESTADOS, true)) {
            $errores[] = 'Selecciona un estado válido.';
        }

        return $errores;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    // Lista de editoriales para el <select> del formulario
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->tabla} t
                LEFT JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->asignar($datos);

        $sql = "INSERT INTO {$this->tabla}
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato, estado)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato, :estado)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
            ':estado'       => $this->estado,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->asignar($datos);

        $sql = "UPDATE {$this->tabla}
                SET titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato,
                    estado       = :estado
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
            ':estado'       => $this->estado,
            ':id'           => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Los títulos más vendidos (para el inicio)
    public function getMasVendidos(int $limite = 6): array
    {
        $sql = "SELECT id_titulo, titulo, tipo, precio, total_ventas, estado
                FROM {$this->tabla}
                WHERE total_ventas IS NOT NULL
                ORDER BY total_ventas DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    
    // Otros libros del mismo género (para la ficha del libro)
    public function getRelacionados(string $tipo, string $excluirId, int $limite = 6): array
    {
        $sql = "SELECT id_titulo, titulo, tipo, precio, estado
                FROM {$this->tabla}
                WHERE tipo = :tipo AND id_titulo <> :id
                ORDER BY total_ventas DESC
                LIMIT :limite";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':tipo', $tipo);
        $stmt->bindValue(':id', $excluirId);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}