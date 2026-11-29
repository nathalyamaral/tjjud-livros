<?php
declare(strict_types=1);
namespace App\Controller;
use App\Service\{ReportService, PdfReport};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class ReportController extends AbstractController
{
    #[Route('/relatorio', name: 'report_index', methods: ['GET'])]
    public function index(ReportService $report): Response { return $this->render('report/index.html.twig', ['groups'=>$report->grouped()]); }
    #[Route('/relatorio/pdf', name: 'report_pdf', methods: ['GET'])]
    public function pdf(ReportService $report, PdfReport $pdf): Response
    {
        return new Response($pdf->render($this->renderView('report/pdf.html.twig', ['groups'=>$report->grouped()])), 200, [
            'Content-Type'=>'application/pdf', 'Content-Disposition'=>'attachment; filename="livros-por-autor.pdf"', 'Cache-Control'=>'no-store',
        ]);
    }
}
