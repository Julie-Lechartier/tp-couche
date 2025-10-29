<?php

namespace App\DataAccess;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Livre;

class DBManager
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function ajouterLivre(Livre $livre): bool
    {
        $this->em->persist($livre);
        $this->em->flush();
        return true;
    }

    /**
     * @return Livre[]
     */
    public function obtenirTousLesLivres(): array
    {
        return $this->em->getRepository(Livre::class)->findAll();
    }

    public function rechercherLivre(string $isbn): ?Livre
    {
        return $this->em->getRepository(Livre::class)->findOneBy(['isbn' => $isbn]);
    }

    public function emprunterLivre(string $isbn): bool
    {
        $livre = $this->rechercherLivre($isbn);
        if ($livre && $livre->isAvailable()) {
            $livre->setAvailable(false);
            $this->em->flush();
            return true;
        }
        return false;
    }

    public function retournerLivre(string $isbn): bool
    {
        $livre = $this->rechercherLivre($isbn);
        if ($livre && !$livre->isAvailable()) {
            $livre->setAvailable(true);
            $this->em->flush();
            return true;
        }
        return false;
    }
}
