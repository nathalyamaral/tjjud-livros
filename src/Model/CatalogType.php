<?php
declare(strict_types=1);
namespace App\Model;
enum CatalogType: string
{
    case Author = 'autores';
    case Subject = 'assuntos';
    public function table(): string { return match($this) { self::Author => 'Autor', self::Subject => 'Assunto' }; }
    public function idColumn(): string { return match($this) { self::Author => 'CodAu', self::Subject => 'codAs' }; }
    public function nameColumn(): string { return match($this) { self::Author => 'Nome', self::Subject => 'Descricao' }; }
    public function label(): string { return match($this) { self::Author => 'Autor', self::Subject => 'Assunto' }; }
    public function fieldLabel(): string { return match($this) { self::Author => 'Nome', self::Subject => 'Descrição' }; }
    public function maxLength(): int { return match($this) { self::Author => 40, self::Subject => 20 }; }
    public function validate(mixed $value): string
    {
        if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > $this->maxLength()) {
            throw new ValidationError($this->fieldLabel().' deve ter de 1 a '.$this->maxLength().' caracteres.');
        }
        return trim($value);
    }
}
