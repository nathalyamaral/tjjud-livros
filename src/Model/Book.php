<?php
declare(strict_types=1);
namespace App\Model;
final readonly class Book
{
    private function __construct(
        public string $title, public string $publisher, public int $edition,
        public string $year, public string $price, public array $authorIds, public array $subjectIds,
    ) {}
    public static function fromInput(array $input): self
    {
        $title = self::text($input, 'titulo', 'Título');
        $publisher = self::text($input, 'editora', 'Editora');
        $edition = filter_var($input['edicao'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range'=>1,'max_range'=>2147483647]]);
        if ($edition === false) { throw new ValidationError('A edição deve ser um inteiro positivo.'); }
        $year = $input['ano'] ?? '';
        if (!is_string($year) || !preg_match('/^[0-9]{4}$/D', $year) || $year === '0000') {
            throw new ValidationError('Informe o ano com quatro dígitos e diferente de 0000.');
        }
        $price = $input['valor'] ?? '';
        if (!is_string($price)) { throw new ValidationError('Valor inválido.'); }
        return new self($title, $publisher, $edition, $year, Money::fromBrazilian($price),
            self::ids($input['autores'] ?? [], 'autor'), self::ids($input['assuntos'] ?? [], 'assunto'));
    }
    private static function text(array $input, string $key, string $label): string
    {
        $value = $input[$key] ?? '';
        if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > 40) {
            throw new ValidationError($label.' deve ter de 1 a 40 caracteres.');
        }
        return trim($value);
    }
    private static function ids(mixed $values, string $label): array
    {
        if (!is_array($values) || !$values) { throw new ValidationError('Selecione pelo menos um '.$label.'.'); }
        $ids = [];
        foreach ($values as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>2147483647]]);
            if ($id === false) { throw new ValidationError('Identificador de '.$label.' inválido.'); }
            $ids[] = $id;
        }
        return array_values(array_unique($ids));
    }
}
