<?php

class Usuario
{
    private PDO $db;
    private string $tabla = 'usuarios';

    private string $nombre = '';
    private string $correo = '';
    private string $clave = '';
    private string $rol = 'cliente';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function contar(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla}");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function existeCorreo(string $correo): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->tabla} WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function validarRegistro(array $d): array
    {
        $errores = [];

        $nombre    = trim($d['nombre'] ?? '');
        $correo    = strtolower(trim($d['correo'] ?? ''));
        $clave     = (string) ($d['clave'] ?? '');
        $confirmar = (string) ($d['confirmar'] ?? '');

        if ($nombre === '') {
            $errores[] = 'El nombre no puede estar vacío.';
        } elseif (strlen($nombre) > 60) {
            $errores[] = 'El nombre no puede pasar de 60 caracteres.';
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 100) {
            $errores[] = 'Escribe un correo válido.';
        } elseif ($this->existeCorreo($correo)) {
            $errores[] = 'Ya existe una cuenta con ese correo.';
        }

        if (strlen($clave) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }

        if ($clave !== $confirmar) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        return $errores;
    }

    public function registrar(array $d): array|false
    {
        $this->nombre = trim($d['nombre'] ?? '');
        $this->correo = strtolower(trim($d['correo'] ?? ''));
        $this->clave  = password_hash((string) ($d['clave'] ?? ''), PASSWORD_DEFAULT);
        $this->rol    = $this->contar() === 0 ? 'admin' : 'cliente';

        $stmt = $this->db->prepare(
            "INSERT INTO {$this->tabla} (nombre, correo, clave, rol)
             VALUES (:nombre, :correo, :clave, :rol)"
        );
        $ok = $stmt->execute([
            ':nombre' => $this->nombre,
            ':correo' => $this->correo,
            ':clave'  => $this->clave,
            ':rol'    => $this->rol,
        ]);

        return $ok ? $this->getById((int) $this->db->lastInsertId()) : false;
    }

    public function verificar(string $correo, string $clave): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->tabla} WHERE correo = :correo");
        $stmt->execute([':correo' => strtolower(trim($correo))]);
        $u = $stmt->fetch();

        if (!$u || !password_verify($clave, $u['clave'])) {
            return false;
        }
        unset($u['clave']);
        return $u;
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT id_usuario, nombre, correo, rol FROM {$this->tabla} WHERE id_usuario = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}