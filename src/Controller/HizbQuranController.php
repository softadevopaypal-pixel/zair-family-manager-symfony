<?php

namespace App\Controller;

use App\Entity\HizbQuran;
use App\Form\HizbQuranType;
use App\Repository\HizbQuranRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/hizb/quran')]
final class HizbQuranController extends AbstractController
{
    #[Route(name: 'app_hizb_quran_index', methods: ['GET'])]
    public function index(HizbQuranRepository $hizbQuranRepository): Response
    {
        return $this->render('hizb_quran/index.html.twig', [
            'hizb_qurans' => $hizbQuranRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_hizb_quran_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $hizbQuran = new HizbQuran();
        $form = $this->createForm(HizbQuranType::class, $hizbQuran);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($hizbQuran);
            $entityManager->flush();
$this->addFlash('success', 'Le Hizb Quran a été enregistré avec succès.');

            return $this->redirectToRoute('app_hizb_quran_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('hizb_quran/new.html.twig', [
            'hizb_quran' => $hizbQuran,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_hizb_quran_show', methods: ['GET'])]
    public function show(HizbQuran $hizbQuran): Response
    {
        return $this->render('hizb_quran/show.html.twig', [
            'hizb_quran' => $hizbQuran,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_hizb_quran_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, HizbQuran $hizbQuran, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(HizbQuranType::class, $hizbQuran);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
$this->addFlash('success', 'Le Hizb Quran a été mis à jour avec succès.');

            return $this->redirectToRoute('app_hizb_quran_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('hizb_quran/edit.html.twig', [
            'hizb_quran' => $hizbQuran,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_hizb_quran_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, HizbQuran $hizbQuran, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$hizbQuran->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($hizbQuran);
            $entityManager->flush();
$this->addFlash('danger', 'Le Hizb Quran a été supprimé.');
        }

        return $this->redirectToRoute('app_hizb_quran_index', [], Response::HTTP_SEE_OTHER);
    }


#[Route('/{id}/increment', name: 'app_hizb_quran_increment', methods: ['POST'])]
public function increment(Request $request, HizbQuran $hizbQuran, EntityManagerInterface $entityManager): Response
{
    if ($this->isCsrfTokenValid('increment'.$hizbQuran->getId(), $request->getPayload()->getString('_token'))) {
        $current = $hizbQuran->getNumberhizb() ?? 0;

        if ($current < 60) {
            $hizbQuran->setNumberhizb($current + 1);
            $entityManager->flush();
            $this->addFlash('success', 'Progression mise à jour : Hizb ' . ($current + 1) . ' / 60 !');
        } else {
            $this->addFlash('info', 'Félicitations ! Les 60 Hizb sont déjà complétés.');
        }
    }

    return $this->redirectToRoute('app_family_index', [], Response::HTTP_SEE_OTHER);
}



}
