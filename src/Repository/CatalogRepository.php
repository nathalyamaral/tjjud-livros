<?php
declare(strict_types=1);
namespace App\Repository;
use App\Model\CatalogType;
use App\Model\RecordNotFound;
use Doctrine\DBAL\Connection;
final class CatalogRepository
{
    public function __construct(private Connection $db) {}
    private function select(CatalogType $type): string
    {
        // Identificadores provêm exclusivamente do enum; entradas são parâmetros.
        return sprintf('SELECT "%s" AS id, "%s" AS nome FROM "%s"', $type->idColumn(), $type->nameColumn(), $type->table());
    }
    public function all(CatalogType $type): array
    {
        return $this->db->fetchAllAssociative($this->select($type).' ORDER BY nome, id');
    }
    public function get(CatalogType $type, int $id): array
    {
        $row = $this->db->fetchAssociative($this->select($type).sprintf(' WHERE "%s" = ?', $type->idColumn()), [$id]);
        return $row ?: throw new RecordNotFound('Registro não encontrado.');
    }
    public function save(CatalogType $type, string $name, ?int $id): int
    {
        if ($id === null) {
            return (int) $this->db->fetchOne(sprintf('INSERT INTO "%s" ("%s") VALUES (?) RETURNING "%s"', $type->table(), $type->nameColumn(), $type->idColumn()), [$name]);
        }
        $count = $this->db->executeStatement(sprintf('UPDATE "%s" SET "%s" = ? WHERE "%s" = ?', $type->table(), $type->nameColumn(), $type->idColumn()), [$name, $id]);
        if (!$count) { throw new RecordNotFound('Registro não encontrado.'); }
        return $id;
    }
    public function delete(CatalogType $type, int $id): void
    {
        $count = $this->db->executeStatement(sprintf('DELETE FROM "%s" WHERE "%s" = ?', $type->table(), $type->idColumn()), [$id]);
        if (!$count) { throw new RecordNotFound('Registro não encontrado.'); }
    }
}
