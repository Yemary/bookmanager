<?php

class Pago
{
    public const METODOS = [
        'tarjeta'       => 'Tarjeta de crédito o débito',
        'transferencia' => 'Transferencia bancaria',
        'efectivo'      => 'Efectivo (al recibir o retirar)',
    ];

    public function limpiarNumero(string $numero): string
    {
        return preg_replace('/[\s-]/', '', $numero);
    }

    public function ultimos4(string $numero): string
    {
        return substr($numero, -4);
    }

    public function marca(string $numero): string
    {
        if (preg_match('/^4/', $numero)) {
            return 'Visa';
        }
        if (preg_match('/^(5[1-5]|2[2-7])/', $numero)) {
            return 'Mastercard';
        }
        if (preg_match('/^3[47]/', $numero)) {
            return 'American Express';
        }
        return 'Tarjeta';
    }

    // Algoritmo de Luhn: comprueba que el número tenga formato de tarjeta real
    private function luhn(string $numero): bool
    {
        $suma = 0;
        $alternar = false;
        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $digito = (int) $numero[$i];
            if ($alternar) {
                $digito *= 2;
                if ($digito > 9) {
                    $digito -= 9;
                }
            }
            $suma += $digito;
            $alternar = !$alternar;
        }
        return $suma % 10 === 0;
    }

    // Devuelve una lista de errores (vacía si todo está bien)
    public function validarTarjeta(array $d): array
    {
        $errores = [];

        $nombre = trim($d['tarjeta_nombre'] ?? '');
        $numero = $this->limpiarNumero((string) ($d['tarjeta_numero'] ?? ''));
        $venc   = trim($d['tarjeta_venc'] ?? '');
        $cvv    = trim($d['tarjeta_cvv'] ?? '');

        if ($nombre === '' || strlen($nombre) > 60) {
            $errores[] = 'Escribe el nombre que aparece en la tarjeta.';
        }

        $numeroValido = ctype_digit($numero) && strlen($numero) >= 13 && strlen($numero) <= 19 && $this->luhn($numero);
        if (!$numeroValido) {
            $errores[] = 'El número de tarjeta no es válido.';
        }

        if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $venc, $m)) {
            $errores[] = 'El vencimiento debe tener el formato MM/AA (ejemplo: 12/30).';
        } else {
            $vence  = DateTime::createFromFormat('Y-n-j H:i', (2000 + (int) $m[2]) . '-' . (int) $m[1] . '-1 00:00');
            $esteMes = new DateTime('first day of this month 00:00');
            if ($vence < $esteMes) {
                $errores[] = 'La tarjeta está vencida.';
            }
        }

        $largoCvv = $numeroValido && $this->marca($numero) === 'American Express' ? 4 : 3;
        if (!ctype_digit($cvv) || strlen($cvv) !== $largoCvv) {
            $errores[] = "El código de seguridad (CVV) debe tener $largoCvv dígitos.";
        }

        return $errores;
    }
}