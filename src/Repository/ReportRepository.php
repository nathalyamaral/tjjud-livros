<?php
declare(strict_types=1);
namespace App\Repository;
use Doctrine\DBAL\Connection;
final class ReportRepository
{
    public function __construct(private Connection $db) {}
    public function rows(): array
    {
        return $this->db->fetchAllAssociative('SELECT autor_id, autor, livro_id, titulo, editora, edicao, ano, valor, assuntos FROM vw_livros_por_autor ORDER BY autor, autor_id, titulo, livro_id');
    }
}
