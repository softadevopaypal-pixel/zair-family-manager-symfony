<?php

namespace App\Controller;

use App\Repository\EventRepository;
use App\Repository\ExpenseRepository;
use App\Repository\HizbQuranRepository;
use App\Repository\MissionsRepository;
use App\Repository\ShoppingItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        ExpenseRepository $expenseRepository,
        ShoppingItemRepository $shoppingItemRepository,
        MissionsRepository $missionsRepository,
        HizbQuranRepository $hizbQuranRepository,
        EventRepository $eventRepository
    ): Response {
        $now = new \DateTimeImmutable();
        $startOfMonth = $now->modify('first day of this month')->setTime(0, 0, 0);
        $endOfMonth = $now->modify('last day of this month')->setTime(23, 59, 59);

        // Remplacez 'date' par le nom exact de votre champ (ex: 'createdAt')
$allExpenses = $expenseRepository->findBy([], ['date' => 'DESC']);
        $totalExpensesAll = 0;
        $totalExpensesMonth = 0;
        $expensesByCategory = [];

        foreach ($allExpenses as $expense) {
            $amount = (float) $expense->getAmount();
            $totalExpensesAll += $amount;

            $cat = ucfirst((string) ($expense->getCategory() ?: 'Autre'));
            $expensesByCategory[$cat] = ($expensesByCategory[$cat] ?? 0) + $amount;

            if ($expense->getDate() >= $startOfMonth && $expense->getDate() <= $endOfMonth) {
                $totalExpensesMonth += $amount;
            }
        }

        // Budget mensuel de référence en DH
        $monthlyBudget = 8000.00;
        $remainingBalance = $monthlyBudget - $totalExpensesMonth;

        // 2. Statistiques Liste de courses (articles non achetés)
        $pendingItems = $shoppingItemRepository->findBy(['isPurchased' => false]);
        $estimatedShoppingTotal = 0;
        foreach ($pendingItems as $item) {
            $estimatedShoppingTotal += ((float) $item->getEstimatedPrice()) * $item->getQuantity();
        }

        // 3. Missions, Hizb Quran & Événements
        $allMissions = $missionsRepository->findAll();
        $allHizbs = $hizbQuranRepository->findAll();
        $upcomingEvents = $eventRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('dashboard/index.html.twig', [
            'monthlyBudget' => $monthlyBudget,
            'totalExpensesMonth' => $totalExpensesMonth,
            'remainingBalance' => $remainingBalance,
            'totalExpensesAll' => $totalExpensesAll,
            'expensesByCategory' => $expensesByCategory,
            'recentExpenses' => array_slice($allExpenses, 0, 5),
            'pendingShoppingCount' => count($pendingItems),
            'estimatedShoppingTotal' => $estimatedShoppingTotal,
            'missionsCount' => count($allMissions),
            'hizbs' => $allHizbs,
            'upcomingEvents' => $upcomingEvents,
            'currentMonthName' => $now->format('m/Y'),
        ]);
    }
}
