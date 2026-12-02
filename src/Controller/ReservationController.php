<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Entity\Soiree;
use App\Entity\Utilisateur;
use App\Repository\JeuRepository;
use App\Repository\ReservationRepository;
use App\Repository\SoireeRepository;
use App\Service\ReservationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReservationController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/soiree/{id}/reserver', name: 'app_reservation', methods:['POST'])]
    public function reserver(Request $request, Soiree $soiree, ReservationService $reservationService): Response
    {
        // vérifier le token
        if (!$this->isCsrfTokenValid(
            'reserver_' . $soiree->getId(),
            $request->request->get('_token')
        )) {
            $this->addFlash('error', 'Jeton de sécurité invalide');
            return $this->redirectToRoute('app_soiree');
        }

        // récuperer l'utilisateur connecté
        $utilisateur = $this->getUser();
        if (!$utilisateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        try {
            $reservation = $reservationService->reserverSoiree(
                $utilisateur,
                $soiree
            );
               // $this->addFlash('success', 'Réservation confirmée');
            $this->addFlash('success', sprintf(
                'Réservation confirmée pour (soiree %s) !',
                $reservation->getPrendPart()->getNomSoiree(),
                $reservation->getDateReservation()
            ));
        } catch(\RuntimeException $e){
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_soiree');
    }





    #[IsGranted('ROLE_USER')]
    #[Route('/reservation/{id}/annuler', name: 'app_annulation', methods:['POST'])]
    public function annuler(Request $request, Reservation $reservation, ReservationService $reservationService): Response
    {
        // vérifier le token
        if (!$this->isCsrfTokenValid(
            'annuler_' . $reservation->getId(),
            $request->request->get('_token')
        )) {
            $this->addFlash('error', 'Jeton de sécurité invalide');
            return $this->redirectToRoute('app_reservation_index');
        }

        // récuperer l'utilisateur connecté
        $utilisateur = $this->getUser();
        if (!$utilisateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        try {
            $reservationService->annulerSoiree(
                $reservation
            );
               // $this->addFlash('success', 'Réservation confirmée');
            $this->addFlash('success', sprintf(
                'Réservation annulée pour %s',
                $reservation->getPrendPart()->getNomSoiree(),
                $reservation->getDateReservation()
            ));
        } catch(\RuntimeException $e){
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_reservation_index');
    }



    #[Route('/reservation', name: 'app_reservation_index')]
    public function indexReservation(ReservationRepository $reservationRepository, SoireeRepository $soireeRepository, JeuRepository $jeuRepository): Response
    {

        $utilisateur = $this->getUser();
        if (!$utilisateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }


        // récuperer toutes les oeuvres de la bdd
        $reservations = $reservationRepository->findAll();
        $soirees = $soireeRepository->findAll();
        $jeux = $jeuRepository->findAll();

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
            'soirees' => $soirees,
            'utilisateur' => $utilisateur,
            'jeux' => $jeux,
        ]);
    }
}
