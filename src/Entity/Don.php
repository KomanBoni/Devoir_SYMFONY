<?php

namespace App\Entity;

use App\Repository\DonRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DonRepository::class)]
#[ORM\Table(name: 'Don')]
class Don
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_don', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'montant', type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Le montant est obligatoire.')]
    #[Assert\Positive(message: 'Le montant doit être positif.')]
    private ?string $montant = null;

    #[ORM\Column(name: 'date_don', type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDon = null;

    #[ORM\Column(name: 'anonymat', type: Types::BOOLEAN)]
    private bool $anonymat = false;

    #[ORM\Column(name: 'utilisation', type: Types::TEXT, nullable: true)]
    private ?string $utilisation = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'dons')]
    #[ORM\JoinColumn(name: 'id_utilisateur', referencedColumnName: 'id_utilisateur', nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $utilisateur = null;

    public function __construct()
    {
        $this->dateDon = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMontant(): ?string
    {
        return $this->montant;
    }

    public function setMontant(string $montant): static
    {
        $this->montant = $montant;
        return $this;
    }

    public function getDateDon(): ?\DateTimeInterface
    {
        return $this->dateDon;
    }

    public function setDateDon(\DateTimeInterface $dateDon): static
    {
        $this->dateDon = $dateDon;
        return $this;
    }

    public function isAnonymat(): bool
    {
        return $this->anonymat;
    }

    public function setAnonymat(bool $anonymat): static
    {
        $this->anonymat = $anonymat;
        return $this;
    }

    public function getUtilisation(): ?string
    {
        return $this->utilisation;
    }

    public function setUtilisation(?string $utilisation): static
    {
        $this->utilisation = $utilisation;
        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}

