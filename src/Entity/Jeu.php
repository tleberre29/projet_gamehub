<?php

namespace App\Entity;

use App\Repository\JeuRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JeuRepository::class)]
class Jeu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $nb_joueurs = null;

    #[ORM\Column]
    private ?int $duree_moyenne = null;

    #[ORM\Column]
    private ?int $age_minimum = null;

    /**
     * @var Collection<int, Soiree>
     */
    #[ORM\OneToMany(targetEntity: Soiree::class, mappedBy: 'est_joue')]
    private Collection $soirees;

    #[ORM\ManyToOne]
    private ?Categorie $est_contenu = null;

    public function __construct()
    {
        $this->soirees = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function __toString(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getNbJoueurs(): ?int
    {
        return $this->nb_joueurs;
    }

    public function setNbJoueurs(int $nb_joueurs): static
    {
        $this->nb_joueurs = $nb_joueurs;

        return $this;
    }

    public function getDureeMoyenne(): ?int
    {
        return $this->duree_moyenne;
    }

    public function setDureeMoyenne(int $duree_moyenne): static
    {
        $this->duree_moyenne = $duree_moyenne;

        return $this;
    }

    public function getAgeMinimum(): ?int
    {
        return $this->age_minimum;
    }

    public function setAgeMinimum(int $age_minimum): static
    {
        $this->age_minimum = $age_minimum;

        return $this;
    }

    /**
     * @return Collection<int, Soiree>
     */
    public function getSoirees(): Collection
    {
        return $this->soirees;
    }

    public function addSoiree(Soiree $soiree): static
    {
        if (!$this->soirees->contains($soiree)) {
            $this->soirees->add($soiree);
            $soiree->setEstJoue($this);
        }

        return $this;
    }

    public function removeSoiree(Soiree $soiree): static
    {
        if ($this->soirees->removeElement($soiree)) {
            // set the owning side to null (unless already changed)
            if ($soiree->getEstJoue() === $this) {
                $soiree->setEstJoue(null);
            }
        }

        return $this;
    }

    public function getEstContenu(): ?Categorie
    {
        return $this->est_contenu;
    }

    public function setEstContenu(?Categorie $est_contenu): static
    {
        $this->est_contenu = $est_contenu;

        return $this;
    }

    public function getIdCategorie(): ?int
    {
        return $this->est_contenu ? $this->est_contenu->getId() : null;
    }
}
