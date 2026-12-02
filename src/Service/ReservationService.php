<?php
namespace App\Service;

use App\Entity\Reservation;
use App\Entity\Soiree;
use App\Entity\Utilisateur;
use App\Repository\ReservationRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    public function __construct(
        private ReservationRepository $reservationRepository,
        private EntityManagerInterface $em,
    ) {

    }
    public function reserverSoiree(Utilisateur $utilisateur, Soiree $soiree): Reservation
    {
         // vérifier si l'utilisateur a déjà effectué la réservation de cette soiree
        $reservationExistant = $this->reservationRepository->rechercheParUtilisateurEtSoiree(
            $utilisateur,
            $soiree
        );

        if ($reservationExistant) {
            throw new \RuntimeException('Vous avez déjà réservé cette soiree.');
        }

        if ($soiree->nbReservations() >= $soiree->getMaxParticipants()) {
            throw new \RuntimeException('La soiree est complète. Aucune place disponible.');
        }


        $maintenant = new DateTime();

        $reservation = new Reservation();
        $reservation->setDateReservation($maintenant);
        $reservation->setPrendPart($soiree);
        $reservation->setReserve($utilisateur);

        $this->em->persist($reservation);
        $this->em->flush();


        return  $reservation;
    }


    public function annulerSoiree(Reservation $reservation): void
    {
        $this->em->remove($reservation);
        $this->em->flush();

    }


}