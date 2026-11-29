<?php
declare(strict_types=1);
namespace App\Tests\Integration;
use App\Model\{Book,CatalogType};
use App\Repository\{BookRepository,CatalogRepository,ReportRepository};
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
final class ReportTest extends KernelTestCase
{
    private Connection $db;
    protected function setUp(): void
    {
        self::bootKernel();
        $this->db = self::getContainer()->get(Connection::class);
        if ($this->db->fetchOne('SELECT current_database()') !== 'livros_test') { throw new \LogicException('Use exclusivamente livros_test.'); }
        $this->db->beginTransaction();
    }
    protected function tearDown(): void { if (isset($this->db) && $this->db->isTransactionActive()) $this->db->rollBack(); parent::tearDown(); }
    public function testCoauthorsAndSubjectsDoNotMultiplyRows(): void
    {
        $catalog = new CatalogRepository($this->db);
        $a = $catalog->save(CatalogType::Author,'Autor A',null);
        $b = $catalog->save(CatalogType::Author,'Autor B',null);
        $s = $catalog->save(CatalogType::Subject,'Direito',null);
        $t = $catalog->save(CatalogType::Subject,'Tecnologia',null);
        $books = new BookRepository($this->db);
        $id = $books->save(Book::fromInput(['titulo'=>'Teste','editora'=>'Editora','edicao'=>'1','ano'=>'2025','valor'=>'59,90','autores'=>[$a,$b],'assuntos'=>[$s,$t]]),null);
        $rows = array_values(array_filter((new ReportRepository($this->db))->rows(),fn($row)=>(int)$row['livro_id']===$id));
        self::assertCount(2,$rows);
        self::assertSame('Direito, Tecnologia',$rows[0]['assuntos']);
        $this->expectException(ForeignKeyConstraintViolationException::class);
        $catalog->delete(CatalogType::Author,$a);
    }
}
