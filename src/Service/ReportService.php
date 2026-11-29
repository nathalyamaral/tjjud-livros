<?php
declare(strict_types=1);
namespace App\Service;
use App\Model\Money;
use App\Repository\ReportRepository;
final class ReportService
{
    public function __construct(private ReportRepository $repository) {}
    public function grouped(): array
    {
        $groups = [];
        foreach ($this->repository->rows() as $row) {
            $id = (int)$row['autor_id'];
            $groups[$id] ??= ['autor' => $row['autor'], 'id' => $id, 'livros' => []];
            $row['valor'] = Money::toBrazilian((string)$row['valor']);
            $groups[$id]['livros'][] = $row;
        }
        return array_values($groups);
    }
}
