<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CpfCnpjValido implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $digits = preg_replace('/\D/', '', (string) $value);

        if (! in_array(strlen($digits), [11, 14], true)) {
            $fail('O campo :attribute deve conter um CPF ou CNPJ válido.');

            return;
        }

        if (preg_match('/^(\d)\1+$/', $digits) === 1) {
            $fail('O campo :attribute deve conter um CPF ou CNPJ válido.');

            return;
        }

        $valid = strlen($digits) === 11
            ? $this->isValidCpf($digits)
            : $this->isValidCnpj($digits);

        if (! $valid) {
            $fail('O campo :attribute deve conter um CPF ou CNPJ válido.');
        }
    }

    private function isValidCpf(string $cpf): bool
    {
        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($i = 0; $i < $t; $i++) {
                $sum += (int) $cpf[$i] * (($t + 1) - $i);
            }
            $digit = ((10 * $sum) % 11) % 10;
            if ((int) $cpf[$t] !== $digit) {
                return false;
            }
        }

        return true;
    }

    private function isValidCnpj(string $cnpj): bool
    {
        $weights = [
            [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2],
            [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2],
        ];

        for ($t = 12; $t < 14; $t++) {
            $sum = 0;
            foreach ($weights[$t - 12] as $i => $weight) {
                $sum += (int) $cnpj[$i] * $weight;
            }
            $remainder = $sum % 11;
            $digit = $remainder < 2 ? 0 : 11 - $remainder;
            if ((int) $cnpj[$t] !== $digit) {
                return false;
            }
        }

        return true;
    }
}
