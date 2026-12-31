<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/users')]
#[IsGranted('ROLE_ADMIN')]
final class UserController extends AbstractController
{
    #[Route('', name: 'app_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('user/index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/{id}/toggle-admin', name: 'app_user_toggle_admin', methods: ['POST'])]
    public function toggleAdmin(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('toggle_admin' . $user->getId(), $request->getPayload()->getString('_token'))) {
            // Empêcher l'administrateur connecté de retirer son propre rôle
            if ($user === $this->getUser()) {
                $this->addFlash('warning', 'Vous ne pouvez pas modifier votre propre rôle.');
                return $this->redirectToRoute('app_user_index');
            }

            if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
                $user->setRoles([]);
                $this->addFlash('info', $user->getEmail() . ' est désormais un membre standard (ROLE_USER).');
            } else {
                $user->setRoles(['ROLE_ADMIN']);
                $this->addFlash('success', $user->getEmail() . ' est désormais administrateur (ROLE_ADMIN).');
            }

            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/delete', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete_user' . $user->getId(), $request->getPayload()->getString('_token'))) {
            // Empêcher l'administrateur connecté de supprimer son propre compte
            if ($user === $this->getUser()) {
                $this->addFlash('warning', 'Vous ne pouvez pas supprimer votre propre compte.');
                return $this->redirectToRoute('app_user_index');
            }

            $entityManager->remove($user);
            $entityManager->flush();

            $this->addFlash('danger', 'Le compte utilisateur a été supprimé.');
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }
}
