<?php
declare(strict_types=1);
namespace App\Controller;
use App\Model\{CatalogType, RecordNotFound, ValidationError};
use App\Repository\CatalogRepository;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
#[Route('/{tipo}', requirements: ['tipo'=>'autores|assuntos'])]
final class CatalogController extends AbstractController
{
    public function __construct(private CatalogRepository $repository) {}
    #[Route('', name: 'catalog_index', methods: ['GET'])]
    public function index(string $tipo): Response
    {
        $type = CatalogType::from($tipo);
        return $this->render('catalog/index.html.twig', ['type'=>$type,'items'=>$this->repository->all($type)]);
    }
    #[Route('/novo', name: 'catalog_new', methods: ['GET','POST'])]
    #[Route('/{id}/editar', name: 'catalog_edit', requirements: ['id'=>'[1-9][0-9]*'], methods: ['GET','POST'])]
    public function form(Request $request, string $tipo, ?int $id = null): Response
    {
        $type = CatalogType::from($tipo);
        try { $name = $id === null ? '' : $this->repository->get($type,$id)['nome']; }
        catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        $error = null; $status = 200;
        if ($request->isMethod('POST')) {
            $input = $request->request->all();
            if (!$this->isCsrfTokenValid($tipo.'_save_'.($id ?? 'new'), is_string($input['_token'] ?? null) ? $input['_token'] : null)) { throw $this->createAccessDeniedException('Token CSRF inválido.'); }
            $name = is_string($input['nome'] ?? null) ? $input['nome'] : '';
            try {
                $this->repository->save($type, $type->validate($name), $id);
                $this->addFlash('success', $type->label().' salvo com sucesso.');
                return $this->redirectToRoute('catalog_index', ['tipo'=>$tipo], 303);
            } catch (ValidationError $e) { $error = $e->getMessage(); $status = 422; }
            catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        }
        return $this->render('catalog/form.html.twig', ['type'=>$type,'id'=>$id,'name'=>$name,'error'=>$error], new Response(status: $status));
    }
    #[Route('/{id}/excluir', name: 'catalog_delete', requirements: ['id'=>'[1-9][0-9]*'], methods: ['POST'])]
    public function delete(Request $request, string $tipo, int $id): Response
    {
        $type = CatalogType::from($tipo);
        if (!$this->isCsrfTokenValid($tipo.'_delete_'.$id, $request->request->getString('_token'))) { throw $this->createAccessDeniedException('Token CSRF inválido.'); }
        try { $this->repository->delete($type,$id); $this->addFlash('success', 'Registro excluído.'); }
        catch (ForeignKeyConstraintViolationException) { $this->addFlash('danger', 'Registro vinculado a um livro. Remova o vínculo antes de excluir.'); }
        catch (RecordNotFound $e) { throw $this->createNotFoundException($e->getMessage(), $e); }
        return $this->redirectToRoute('catalog_index', ['tipo'=>$tipo], 303);
    }
}
