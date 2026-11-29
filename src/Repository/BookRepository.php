<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\Book;
use App\Model\RecordNotFound;
use App\Model\Money;
use Doctrine\DBAL\Connection;
final class BookRepository
{
    public function __construct(private Connection $db) {}
    private const SELECT = 'SELECT "Codl" AS id, "Titulo" AS titulo, "Editora" AS editora, "Edicao" AS edicao, "AnoPublicacao" AS ano, "Valor" AS valor FROM "Livro"';
    public function all(): array
    {
        $rows = $this->db->fetchAllAssociative(self::SELECT.' ORDER BY "Titulo", "Codl"');
        foreach ($rows as &$row) { $row['valor'] = Money::toBrazilian((string)$row['valor']); }
        return $rows;
    }
    public function get(int $id): array
    {
        $row = $this->db->fetchAssociative(self::SELECT.' WHERE "Codl" = ?', [$id]);
        if (!$row) { throw new RecordNotFound('Livro não encontrado.'); }
        $row['valor'] = Money::toBrazilian((string)$row['valor']);
        $row['autores'] = array_map('intval', $this->db->fetchFirstColumn('SELECT "Autor_CodAu" FROM "Livro_Autor" WHERE "Livro_Codl" = ?', [$id]));
        $row['assuntos'] = array_map('intval', $this->db->fetchFirstColumn('SELECT "Assunto_codAs" FROM "Livro_Assunto" WHERE "Livro_Codl" = ?', [$id]));
        return $row;
    }
    public function save(Book $book, ?int $id): int
    {
        return $this->db->transactional(function (Connection $db) use ($book, $id): int {
            $values = [$book->title, $book->publisher, $book->edition, $book->year, $book->price];
            if ($id === null) {
                $id = (int)$db->fetchOne('INSERT INTO "Livro" ("Titulo","Editora","Edicao","AnoPublicacao","Valor") VALUES (?,?,?,?,?) RETURNING "Codl"', $values);
            } else {
                // UPDATE mantém bloqueio da linha até o fim da transação.
                if (!$db->executeStatement('UPDATE "Livro" SET "Titulo"=?,"Editora"=?,"Edicao"=?,"AnoPublicacao"=?,"Valor"=? WHERE "Codl"=?', [...$values,$id])) {
                    throw new RecordNotFound('Livro não encontrado.');
                }
                $db->executeStatement('DELETE FROM "Livro_Autor" WHERE "Livro_Codl" = ?', [$id]);
                $db->executeStatement('DELETE FROM "Livro_Assunto" WHERE "Livro_Codl" = ?', [$id]);
            }
            foreach ($book->authorIds as $author) { $db->executeStatement('INSERT INTO "Livro_Autor" ("Livro_Codl","Autor_CodAu") VALUES (?,?)', [$id,$author]); }
            foreach ($book->subjectIds as $subject) { $db->executeStatement('INSERT INTO "Livro_Assunto" ("Livro_Codl","Assunto_codAs") VALUES (?,?)', [$id,$subject]); }
            return $id;
        });
    }
    public function delete(int $id): void
    {
        if (!$this->db->executeStatement('DELETE FROM "Livro" WHERE "Codl" = ?', [$id])) { throw new RecordNotFound('Livro não encontrado.'); }
    }
}
