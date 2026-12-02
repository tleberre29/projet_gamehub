<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date_reservation = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Soiree $prend_part = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $reserve = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateReservation(): ?\DateTime
    {
        return $this->date_reservation;
    }

    public function setDateReservation(\DateTime $date_reservation): static
    {
        $this->date_reservation = $date_reservation;

        return $this;
    }

    public function getPrendPart(): ?Soiree
    {
        return $this->prend_part;
    }

    public function setPrendPart(?Soiree $prend_part): static
    {
        $this->prend_part = $prend_part;

        return $this;
    }

    public function removePrendPart(): static
    {
        $this->prend_part = null;

        return $this;
    }

    public function getReserve(): ?Utilisateur
    {
        return $this->reserve;
    }

    public function setReserve(?Utilisateur $reserve): static
    {
        $this->reserve = $reserve;

        return $this;
    }


    public function removeReserve(): static
    {
        $this->reserve = null;

        return $this;
    }
}
