<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Form\ExpenseType;
use App\Repository\ExpenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/expense')]
final class ExpenseController extends AbstractController
{
    #[Route(name: 'app_expense_index', methods: ['GET'])]
    public function index(Request $request, ExpenseRepository $expenseRepository): Response
    {
        $selectedMonth = $request->query->get('month', date('Y-m')); // Mois en cours par défaut
        $selectedCategory = $request->query->get('category', '');
        $monthlyBudget = (float) $request->query->get('budget', 8000); // Budget par défaut : 8000 DH

        $allExpenses = $expenseRepository->findBy([], ['spentAt' => 'DESC']);

        // Filtrage par mois et par catégorie
        $filteredExpenses = array_filter($allExpenses, function (Expense $expense) use ($selectedMonth, $selectedCategory) {
            $matchMonth = !$selectedMonth || ($expense->getSpentAt() && $expense->getSpentAt()->format('Y-m') === $selectedMonth);
            $matchCategory = !$selectedCategory || $expense->getCategory() === $selectedCategory;
            return $matchMonth && $matchCategory;
        });

        // Calcul du total filtré et des données pour le graphique Chart.js
        $totalAmount = 0;
        $byCategory = [];
        foreach ($filteredExpenses as $expense) {
            $totalAmount += $expense->getAmount();
            $cat = $expense->getCategory() ?? 'Autre';
            $byCategory[$cat] = ($byCategory[$cat] ?? 0) + $expense->getAmount();
        }

        return $this->render('expense/index.html.twig', [
            'expenses' => $filteredExpenses,
            'selectedMonth' => $selectedMonth,
            'selectedCategory' => $selectedCategory,
            'monthlyBudget' => $monthlyBudget,
            'totalAmount' => $totalAmount,
            'categoryLabels' => array_keys($byCategory),
            'categoryValues' => array_values($byCategory),
        ]);
    }

    #[Route('/export/pdf', name: 'app_expense_export_pdf', methods: ['GET'])]
    public function exportPdf(Request $request, ExpenseRepository $expenseRepository): Response
    {
        $selectedMonth = $request->query->get('month', date('Y-m'));
        $allExpenses = $expenseRepository->findBy([], ['spentAt' => 'DESC']);

        $filteredExpenses = array_filter($allExpenses, function (Expense $expense) use ($selectedMonth) {
            return !$selectedMonth || ($expense->getSpentAt() && $expense->getSpentAt()->format('Y-m') === $selectedMonth);
        });

        $totalAmount = array_reduce($filteredExpenses, fn($sum, Expense $e) => $sum + $e->getAmount(), 0);

        $html = $this->renderView('expense/pdf.html.twig', [
            'expenses' => $filteredExpenses,
            'selectedMonth' => $selectedMonth,
            'totalAmount' => $totalAmount,
        ]);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="bilan-depenses-' . ($selectedMonth ?: 'global') . '.pdf"',
        ]);
    }

    // ... conservez vos méthodes new(), show(), edit() et delete() existantes


    #[Route('/new', name: 'app_expense_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $expense = new Expense();
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($expense);
            $entityManager->flush();

            $this->addFlash('success', 'La dépense a été ajoutée avec succès.');

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/new.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_expense_show', methods: ['GET'])]
    public function show(Expense $expense): Response
    {
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_expense_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'La dépense a été modifiée avec succès.');

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/edit.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_expense_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$expense->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($expense);
            $entityManager->flush();

            $this->addFlash('danger', 'La dépense a été supprimée.');
        }

        return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
    }




}
