<?php
declare(strict_types=1);
namespace App\Model;
final class Money
{
    // Nenhum cálculo em float: centavos preservados como string decimal.
    public static function fromBrazilian(string $value): string
    {
        $value = trim($value);
        if (!preg_match('/^(?:[0-9]{1,10}|[0-9]{1,3}(?:\.[0-9]{3}){1,3}),[0-9]{2}$/D', $value)) {
            throw new ValidationError('Informe o valor em reais, por exemplo 59,90 ou 1.234,56.');
        }
        [$whole, $cents] = explode(',', str_replace('.', '', $value));
        $whole = ltrim($whole, '0') ?: '0';
        if (strlen($whole) > 10) { throw new ValidationError('Valor acima do limite permitido.'); }
        return $whole.'.'.$cents;
    }
    public static function toBrazilian(string $decimal): string
    {
        [$whole, $cents] = explode('.', $decimal, 2);
        return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $whole).','.str_pad($cents, 2, '0');
    }
}
