<?php

namespace App\Entity;

use App\Repository\RetourRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RetourRepository::class)]
#[ORM\Table(name: 'Retour')]
class Retour
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_retour', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'texte', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le texte est obligatoire.')]
    #[Assert\Length(min: 10, minMessage: 'Le texte doit contenir au moins {{ limit }} caractères.')]
    private ?string $texte = null;

    #[ORM\Column(name: 'date_retour', type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateRetour = null;

    #[ORM\Column(name: 'etat_modération', type: Types::STRING, length: 20, enumType: EtatModerationEnum::class)]
    private EtatModerationEnum $etatModeration = EtatModerationEnum::EN_ATTENTE;

    #[ORM\ManyToOne(targetEntity: Defi::class, inversedBy: 'retours')]
    #[ORM\JoinColumn(name: 'id_defi', referencedColumnName: 'id_defi', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Le défi est obligatoire.')]
    private ?Defi $defi = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'retours')]
    #[ORM\JoinColumn(name: 'id_utilisateur', referencedColumnName: 'id_utilisateur', nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $utilisateur = null;

    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'retour', cascade: ['persist', 'remove'])]
    private \Doctrine\Common\Collections\Collection $commentaires;

    public function __construct()
    {
        $this->commentaires = new \Doctrine\Common\Collections\ArrayCollection();
        $this->dateRetour = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTexte(): ?string
    {
        return $this->texte;
    }

    public function setTexte(string $texte): static
    {
        $this->texte = $texte;
        return $this;
    }

    public function getDateRetour(): ?\DateTimeInterface
    {
        return $this->dateRetour;
    }

    public function setDateRetour(\DateTimeInterface $dateRetour): static
    {
        $this->dateRetour = $dateRetour;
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

    public function getDefi(): ?Defi
    {
        return $this->defi;
    }

    public function setDefi(?Defi $defi): static
    {
        $this->defi = $defi;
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
     * @return \Doctrine\Common\Collections\Collection<int, Commentaire>
     */
    public function getCommentaires(): \Doctrine\Common\Collections\Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setRetour($this);
        }
        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            if ($commentaire->getRetour() === $this) {
                $commentaire->setRetour(null);
            }
        }
        return $this;
    }
}

