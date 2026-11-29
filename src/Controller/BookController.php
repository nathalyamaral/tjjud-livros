<?php
declare(strict_types=1);
namespace App\Controller;
use App\Model\{Book, CatalogType, RecordNotFound, ValidationError};
use App\Repository\{BookRepository, CatalogRepository};
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
#[Route('/livros')]
final class BookController extends AbstractController
{
    public function __construct(private BookRepository $books, private CatalogRepository $catalog) {}
    #[Route('', name: 'book_index', methods: ['GET'])]
    public function index(): Response { return $this->render('book/index.html.twig', ['books'=>$this->books->all()]); }
    #[Route('/novo', name: 'book_new', methods: ['GET','POST'])]
    #[Route('/{id}/editar', name: 'book_edit', requirements: ['id'=>'[1-9][0-9]*'], methods: ['GET','POST'])]
    public function form(Request $request, ?int $id = null): Response
    {
        try {
            $data = $id === null ? ['titulo'=>'','editora'=>'','edicao'=>'1','ano'=>'','valor'=>'','autores'=>[],'assuntos'=>[]] : $this->books->get($id);
        } catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        $error = null;
        $status = 200;
        if ($request->isMethod('POST')) {
            $submitted = $request->request->all();
            if (!$this->isCsrfTokenValid('book_save_'.($id ?? 'new'), is_string($submitted['_token'] ?? null) ? $submitted['_token'] : null)) { throw $this->createAccessDeniedException('Token CSRF inválido.'); }
            // Valores inesperados não são enviados ao Twig como arrays em campos de texto.
            $data = [];
            foreach (['titulo','editora','edicao','ano','valor'] as $field) { $data[$field] = is_string($submitted[$field] ?? null) ? $submitted[$field] : ''; }
            foreach (['autores','assuntos'] as $field) { $data[$field] = is_array($submitted[$field] ?? null) ? array_filter($submitted[$field], 'is_scalar') : []; }
            try {
                $this->books->save(Book::fromInput($submitted), $id);
                $this->addFlash('success', 'Livro salvo com sucesso.');
                return $this->redirectToRoute('book_index', [], 303);
            } catch (ValidationError $e) { $error = $e->getMessage(); $status = 422; }
            catch (ForeignKeyConstraintViolationException) { $error = 'Autor ou assunto não existe mais. Atualize a seleção.'; $status = 422; }
            catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        }
        return $this->render('book/form.html.twig', ['id'=>$id,'data'=>$data,'error'=>$error,'authors'=>$this->catalog->all(CatalogType::Author),'subjects'=>$this->catalog->all(CatalogType::Subject)], new Response(status: $status));
    }
    #[Route('/{id}/excluir', name: 'book_delete', requirements: ['id'=>'[1-9][0-9]*'], methods: ['POST'])]
    public function delete(Request $request, int $id): Response
    {
        if (!$this->isCsrfTokenValid('book_delete_'.$id, $request->request->getString('_token'))) { throw $this->createAccessDeniedException('Token CSRF inválido.'); }
        try { $this->books->delete($id); }
        catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        $this->addFlash('success', 'Livro excluído.');
        return $this->redirectToRoute('book_index', [], 303);
    }
}
