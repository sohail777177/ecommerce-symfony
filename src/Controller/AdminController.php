<?php

namespace App\Controller;

use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    /**
     * Tableau de bord administrateur - Vue d'ensemble
     */
    #[Route('/', name: 'admin_dashboard', methods: ['GET'])]
    public function dashboard(ProduitRepository $produitRepository): Response
    {
        $produits = $produitRepository->findAll();
        $totalProduits = count($produits);
        
        // Calculer le prix moyen
        $prixTotal = 0;
        foreach ($produits as $produit) {
            $prixTotal += $produit->getPrix();
        }
        $prixMoyen = $totalProduits > 0 ? $prixTotal / $totalProduits : 0;

        return $this->render('admin/dashboard.html.twig', [
            'produits' => $produits,
            'totalProduits' => $totalProduits,
            'prixMoyen' => $prixMoyen,
        ]);
    }

    /**
     * Redirection vers l'ajout de produit
     */
    #[Route('/produit/nouveau', name: 'admin_produit_new', methods: ['GET'])]
    public function newProduit(): Response
    {
        return $this->redirectToRoute('produit_new');
    }
}
