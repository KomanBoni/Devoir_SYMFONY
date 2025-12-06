<?php

namespace App\Entity;

use App\Repository\CommentaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CommentaireRepository::class)]
#[ORM\Table(name: 'Commentaire')]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_commentaire', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'texte', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le texte est obligatoire.')]
    #[Assert\Length(min: 5, minMessage: 'Le commentaire doit contenir au moins {{ limit }} caractères.')]
    private ?string $texte = null;

    #[ORM\Column(name: 'date_commentaire', type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateCommentaire = null;

    #[ORM\Column(name: 'etat_modération', type: Types::STRING, length: 20, enumType: EtatModerationEnum::class)]
    private EtatModerationEnum $etatModeration = EtatModerationEnum::EN_ATTENTE;

    #[ORM\ManyToOne(targetEntity: Retour::class, inversedBy: 'commentaires')]
    #[ORM\JoinColumn(name: 'id_retour', referencedColumnName: 'id_retour', nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'Le retour est obligatoire.')]
    private ?Retour $retour = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'commentaires')]
    #[ORM\JoinColumn(name: 'id_utilisateur', referencedColumnName: 'id_utilisateur', nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $utilisateur = null;

    public function __construct()
    {
        $this->dateCommentaire = new \DateTime();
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

    public function getDateCommentaire(): ?\DateTimeInterface
    {
        return $this->dateCommentaire;
    }

    public function setDateCommentaire(\DateTimeInterface $dateCommentaire): static
    {
        $this->dateCommentaire = $dateCommentaire;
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

    public function getRetour(): ?Retour
    {
        return $this->retour;
    }

    public function setRetour(?Retour $retour): static
    {
        $this->retour = $retour;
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

