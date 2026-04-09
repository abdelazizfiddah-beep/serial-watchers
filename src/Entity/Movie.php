<?php
namespace App\Entity;

use App\Repository\MovieRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MovieRepository::class)]
class Movie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Titre obligatoire')]
    #[Assert\Length(min: 2, max: 255)]
    private ?string $titre = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Année obligatoire')]
    #[Assert\Range(min: 1900, max: 2026, notInRangeMessage: 'Année entre 1900 et 2026')]
    private ?int $annee = null;

    #[ORM\ManyToOne(inversedBy: 'movies')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'Réalisateur obligatoire')]
    private ?Director $realisateur = null;

    // GETTERS/SETTERS
    public function getId(): ?int { return $this->id; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    public function getAnnee(): ?int { return $this->annee; }
    public function setAnnee(int $annee): static { $this->annee = $annee; return $this; }

    public function getRealisateur(): ?Director { return $this->realisateur; }
    public function setRealisateur(?Director $realisateur): static 
    { 
        $this->realisateur = $realisateur;
        return $this;
    }
}
