<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BoutiqueController extends AbstractController
{
    /**
     * Page d'accueil de la boutique - Affiche tous les produits sous forme de cartes
     */
    #[Route('/', name: 'boutique_index', methods: ['GET'])]
    public function index(ProduitRepository $produitRepository): Response
    {
        return $this->render('boutique/index.html.twig', [
            'produits' => $produitRepository->findAll(),
        ]);
    }

    /**
     * Affiche les détails d'un produit côté boutique
     */
    #[Route('/produit/{id}/details', name: 'boutique_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Produit $produit): Response
    {
        return $this->render('boutique/show.html.twig', [
            'produit' => $produit,
        ]);
    }
}
