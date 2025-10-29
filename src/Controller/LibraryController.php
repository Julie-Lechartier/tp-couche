<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\DataAccess\DBManager;
use App\Entity\Livre;

#[Route('/bibliotheque')]
class LibraryController extends AbstractController
{
    private DBManager $dBManager;

    public function __construct(DBManager $dBManager)
    {
        $this->dBManager = $dBManager;
    }

    #[Route('/', name: 'bibliotheque_home')]
    public function index(): Response
    {
        $livres = $this->dBManager->obtenirTousLesLivres();
        return $this->json(array_map(
            fn(Livre $l) => $l->showInfo(),
            $livres
        ));
    }

    #[Route('/ajouter', name: 'bibliotheque_ajouter')]
    public function ajouter(): Response
    {
        $livre = new Livre();
        $livre->setIsbn('1234567890')
            ->setTitle('Titre Exemple')
            ->setAuthor('Auteur Exemple')
            ->setYear(2025);
        $this->dBManager->ajouterLivre($livre);

        return new Response('Livre ajouté');
    }

    #[Route('/emprunter/{isbn}', name: 'bibliotheque_emprunter')]
    public function emprunter(string $isbn): Response
    {
        $success = $this->dBManager->emprunterLivre($isbn);
        return new Response($success ? "Emprunt OK" : "Impossible d’emprunter");
    }

    #[Route('/retourner/{isbn}', name: 'bibliotheque_retourner')]
    public function retourner(string $isbn): Response
    {
        $success = $this->dBManager->retournerLivre($isbn);
        return new Response($success ? "Retour OK" : "Impossible de retourner");
    }
}
