<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Entity\ShoppingItem;
use App\Repository\ShoppingItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/shopping')]
class ShoppingController extends AbstractController
{
    #[Route('', name: 'app_shopping_index', methods: ['GET'])]
    public function index(ShoppingItemRepository $shoppingItemRepository): Response
    {
        // Affiche les articles non achetés en premier, puis les achetés
        $items = $shoppingItemRepository->findBy([], [
            'isPurchased' => 'ASC',
            'id' => 'DESC',
        ]);

        return $this->render('shopping/index.html.twig', [
            'items' => $items,
        ]);
    }

    #[Route('/add', name: 'app_shopping_add', methods: ['POST'])]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('shopping_add', $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton CSRF invalide.');
            return $this->redirectToRoute('app_shopping_index');
        }

        $name = trim((string) $request->request->get('name'));
        $quantity = max(1, (int) $request->request->get('quantity', 1));
        $estimatedPrice = $request->request->get('estimatedPrice');

        if ($name === '') {
            $this->addFlash('warning', 'Le nom de l’article est obligatoire.');
            return $this->redirectToRoute('app_shopping_index');
        }

$item = new ShoppingItem();
$item->setName($name);
$item->setQuantity($quantity);
$item->setIsPurchased(false);
$item->setCategory($request->request->get('category', 'alimentation')); // <-- Ajoutez cette ligne

        if ($estimatedPrice !== null && $estimatedPrice !== '') {
            $item->setEstimatedPrice((float) $estimatedPrice);
        }

        $em->persist($item);
        $em->flush();

        $this->addFlash('success', sprintf('« %s » ajouté à la liste.', $name));

        return $this->redirectToRoute('app_shopping_index');
    }

    #[Route('/{id}/delete', name: 'app_shopping_delete', methods: ['POST'])]
    public function delete(ShoppingItem $item, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $item->getId(), $request->request->get('_token'))) {
            $em->remove($item);
            $em->flush();
            $this->addFlash('info', 'Article supprimé.');
        }

        return $this->redirectToRoute('app_shopping_index');
    }

    #[Route('/convert-cart', name: 'app_shopping_convert_cart', methods: ['POST'])]
    public function convertCart(
        Request $request,
        ShoppingItemRepository $shoppingItemRepository,
        EntityManagerInterface $em
    ): Response {
        if (!$this->isCsrfTokenValid('shopping_convert_cart', $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');
            return $this->redirectToRoute('app_shopping_index');
        }

        // Récupère les IDs des cases cochées (items[])
        $itemIds = $request->request->all('items');

        if (empty($itemIds)) {
            $this->addFlash('warning', 'Aucun article sélectionné.');
            return $this->redirectToRoute('app_shopping_index');
        }

        $items = $shoppingItemRepository->findBy(['id' => $itemIds]);

        if (empty($items)) {
            $this->addFlash('warning', 'Articles introuvables.');
            return $this->redirectToRoute('app_shopping_index');
        }

        // 1. Création de la dépense globale en DH
        $expense = new Expense();
        $expense->setTitle(trim((string) $request->request->get('title', 'Courses')));
        $expense->setAmount((float) $request->request->get('amount', 0));
        $expense->setCategory((string) $request->request->get('category', 'alimentation'));

        $dateString = (string) $request->request->get('date', 'now');
        $expense->setCreatedAt(new \DateTimeImmutable($dateString));


        // 2. Marquage des articles sélectionnés comme achetés
        foreach ($items as $item) {
            $item->setIsPurchased(true);
        }

        $em->persist($expense);
        $em->flush();

        $this->addFlash(
            'success',
            sprintf(
                'Dépense « %s » de %.2f DH enregistrée (%d article(s) validé(s)).',
                $expense->getTitle(),
                $expense->getAmount(),
                count($items)
            )
        );

        return $this->redirectToRoute('app_shopping_index');
    }
}
