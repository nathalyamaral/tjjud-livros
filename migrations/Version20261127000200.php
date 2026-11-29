<?php
declare(strict_types=1);
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261127000200 extends AbstractMigration
{
    public function getDescription(): string { return 'View do relatório: uma linha por autor e livro'; }
    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE VIEW vw_livros_por_autor AS
            SELECT a."CodAu" AS autor_id, a."Nome" AS autor,
                   l."Codl" AS livro_id, l."Titulo" AS titulo,
                   l."Editora" AS editora, l."Edicao" AS edicao,
                   l."AnoPublicacao" AS ano, l."Valor" AS valor,
                   COALESCE(sa.assuntos, '') AS assuntos
              FROM "Autor" a
              JOIN "Livro_Autor" la ON la."Autor_CodAu" = a."CodAu"
              JOIN "Livro" l ON l."Codl" = la."Livro_Codl"
              LEFT JOIN (
                  SELECT ls."Livro_Codl", STRING_AGG(s."Descricao", ', ' ORDER BY s."Descricao", s."codAs") AS assuntos
                    FROM "Livro_Assunto" ls JOIN "Assunto" s ON s."codAs" = ls."Assunto_codAs"
                   GROUP BY ls."Livro_Codl"
              ) sa ON sa."Livro_Codl" = l."Codl"
            SQL);
    }
    public function down(Schema $schema): void { $this->addSql('DROP VIEW vw_livros_por_autor'); }
}
