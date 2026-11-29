<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Model\{Book, Money, CatalogType, ValidationError};
use PHPUnit\Framework\TestCase;
final class BookTest extends TestCase
{
    private function valid(): array { return ['titulo'=>' Livro ','editora'=>'Editora','edicao'=>'1','ano'=>'2025','valor'=>'1.234,56','autores'=>['1','2','1'],'assuntos'=>['3']]; }
    public function testValidBookNormalizesMoneyAndLinks(): void
    {
        $book = Book::fromInput($this->valid());
        self::assertSame('Livro',$book->title);
        self::assertSame('1234.56',$book->price);
        self::assertSame([1,2],$book->authorIds);
        self::assertSame('1.234,56', Money::toBrazilian($book->price));
    }
    public function testRejectsBookWithoutAuthors(): void { $this->expectException(ValidationError::class); Book::fromInput(array_replace($this->valid(),['autores'=>[]])); }
    public function testRejectsNegativeMoney(): void { $this->expectException(ValidationError::class); Money::fromBrazilian('-1,00'); }
    public function testRejectsInvalidYear(): void { $this->expectException(ValidationError::class); Book::fromInput(array_replace($this->valid(),['ano'=>'25'])); }
    public function testSubjectLength(): void { $this->expectException(ValidationError::class); CatalogType::Subject->validate(str_repeat('a',21)); }
}
