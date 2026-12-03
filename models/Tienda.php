<?php

class Tienda
{
    private PDO $db;
    private string $tabla = 'tiendas';

    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Copia los datos del formulario a las propiedades privadas
    private function asignar(array $d): void
    {
        $this->id_tienda     = trim($d['id_tienda'] ?? '');
        $this->nombre_tienda = trim($d['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($d['direcc_tienda'] ?? '');
        $this->ciudad        = trim($d['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($d['estado'] ?? ''));
        $this->pais          = strtoupper(trim($d['pais'] ?? ''));
        $this->cod_postal    = trim($d['cod_postal'] ?? '');
        $this->terminos      = trim($d['terminos'] ?? '');
    }

    // Devuelve una lista de errores (vacía si todo está bien)
    public function validar(array $d, bool $esNuevo = true): array
    {
        $errores = [];

        $id     = trim($d['id_tienda'] ?? '');
        $nombre = trim($d['nombre_tienda'] ?? '');
        $direcc = trim($d['direcc_tienda'] ?? '');
        $ciudad = trim($d['ciudad'] ?? '');
        $estado = trim($d['estado'] ?? '');
        $pais   = trim($d['pais'] ?? '');
        $cp     = trim($d['cod_postal'] ?? '');
        $term   = trim($d['terminos'] ?? '');

        if ($esNuevo) {
            if (strlen($id) !== 4) {
                $errores[] = 'El código de la tienda debe tener exactamente 4 caracteres.';
            } elseif ($this->existe($id)) {
                $errores[] = 'Ya existe una tienda con ese código.';
            }
        }

        if ($nombre === '') {
            $errores[] = 'El nombre de la tienda no puede estar vacío.';
        } elseif (strlen($nombre) > 40) {
            $errores[] = 'El nombre no puede pasar de 40 caracteres.';
        }

        if ($direcc === '') {
            $errores[] = 'La dirección no puede estar vacía.';
        } elseif (strlen($direcc) > 40) {
            $errores[] = 'La dirección no puede pasar de 40 caracteres.';
        }

        if ($ciudad === '') {
            $errores[] = 'La ciudad no puede estar vacía.';
        } elseif (strlen($ciudad) > 15) {
            $errores[] = 'La ciudad no puede pasar de 15 caracteres.';
        }

        if (strlen($estado) !== 2) {
            $errores[] = 'El estado debe tener 2 caracteres (ej. CA).';
        }

        if (strlen($pais) !== 3) {
            $errores[] = 'El país debe tener 3 caracteres (ej. USA).';
        }

        if ($cp === '' || strlen($cp) > 5) {
            $errores[] = 'El código postal es obligatorio y máximo de 5 caracteres.';
        }

        if ($term === '' || strlen($term) > 6) {
            $errores[] = 'Los términos son obligatorios y máximo de 6 caracteres (ej. Net 30).';
        }

        return $errores;
    }

    public function existe(string $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} ORDER BY nombre_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $datos): bool
    {
        $this->asignar($datos);

        $sql = "INSERT INTO {$this->tabla}
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->asignar($datos);

        $sql = "UPDATE {$this->tabla}
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
            ':id'            => $id,
        ]);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabla} WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }
}