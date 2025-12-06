<?php

namespace App\Entity;

use App\Repository\DefiRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DefiRepository::class)]
#[ORM\Table(name: 'Defi')]
class Defi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_defi', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'titre', type: Types::STRING, length: 100)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(min: 5, max: 100, minMessage: 'Le titre doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le titre ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $titre = null;

    #[ORM\Column(name: 'description', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    #[Assert\Length(min: 10, minMessage: 'La description doit contenir au moins {{ limit }} caractères.')]
    private ?string $description = null;

    #[ORM\Column(name: 'date_creation', type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\Column(name: 'type', type: Types::STRING, length: 20, enumType: TypeDefiEnum::class)]
    private TypeDefiEnum $type = TypeDefiEnum::OFFICIEL;

    #[ORM\Column(name: 'etat_modération', type: Types::STRING, length: 20, enumType: EtatModerationEnum::class)]
    private EtatModerationEnum $etatModeration = EtatModerationEnum::EN_ATTENTE;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'defis')]
    #[ORM\JoinColumn(name: 'id_utilisateur', referencedColumnName: 'id_utilisateur', nullable: true, onDelete: 'SET NULL')]
    private ?Utilisateur $utilisateur = null;

    #[ORM\OneToMany(targetEntity: Retour::class, mappedBy: 'defi', cascade: ['persist', 'remove'])]
    private \Doctrine\Common\Collections\Collection $retours;

    public function __construct()
    {
        $this->retours = new \Doctrine\Common\Collections\ArrayCollection();
        $this->dateCreation = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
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

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): static
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    public function getType(): TypeDefiEnum
    {
        return $this->type;
    }

    public function setType(TypeDefiEnum $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getEtatModeration(): EtatModerationEnum
    {
        return $this->etatModeration;
    }

    public function setEtatModeration(EtatModerationEnum $etatModeration): static
    {
        $this->etatModeration = $etatModeration;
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

    /**
     * @return \Doctrine\Common\Collections\Collection<int, Retour>
     */
    public function getRetours(): \Doctrine\Common\Collections\Collection
    {
        return $this->retours;
    }

    public function addRetour(Retour $retour): static
    {
        if (!$this->retours->contains($retour)) {
            $this->retours->add($retour);
            $retour->setDefi($this);
        }
        return $this;
    }

    public function removeRetour(Retour $retour): static
    {
        if ($this->retours->removeElement($retour)) {
            if ($retour->getDefi() === $this) {
                $retour->setDefi(null);
            }
        }
        return $this;
    }
}

