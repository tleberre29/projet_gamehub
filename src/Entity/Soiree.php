<?php

namespace App\Entity;

use App\Repository\SoireeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SoireeRepository::class)]
class Soiree
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date_soiree = null;

    #[ORM\Column]
    private ?int $max_participants = null;

    #[ORM\ManyToOne(inversedBy: 'soirees')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jeu $est_joue = null;

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'prend_part')]
    private Collection $reservations;

    #[ORM\Column(length: 255)]
    private ?string $nom_soiree = null;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateSoiree(): ?\DateTime
    {
        return $this->date_soiree;
    }

    public function setDateSoiree(\DateTime $date_soiree): static
    {
        $this->date_soiree = $date_soiree;

        return $this;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->max_participants;
    }

    public function setMaxParticipants(int $max_participants): static
    {
        $this->max_participants = $max_participants;

        return $this;
    }

    public function getEstJoue(): ?Jeu
    {
        return $this->est_joue;
    }

    public function setEstJoue(?Jeu $est_joue): static
    {
        $this->est_joue = $est_joue;

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setPrendPart($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getPrendPart() === $this) {
                $reservation->setPrendPart(null);
            }
        }

        return $this;
    }

    public function nbReservations(): int
    {
        return $this->reservations->count();
    }

    public function getNomSoiree(): ?string
    {
        return $this->nom_soiree;
    }

    public function setNomSoiree(string $nom_soiree): static
    {
        $this->nom_soiree = $nom_soiree;

        return $this;
    }

    public function __toString(): string
    {
        return $this->nom_soiree;
    }

}
