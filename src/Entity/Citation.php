<?php

namespace App\Entity;

use App\Repository\CitationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CitationRepository::class)]
#[ORM\Table(name: 'Citation')]
class Citation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_citation', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'texte', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le texte est obligatoire.')]
    private ?string $texte = null;

    #[ORM\Column(name: 'auteur', type: Types::STRING, length: 100)]
    #[Assert\NotBlank(message: 'L\'auteur est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'L\'auteur ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $auteur = null;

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

    public function getAuteur(): ?string
    {
        return $this->auteur;
    }

    public function setAuteur(string $auteur): static
    {
        $this->auteur = $auteur;
        return $this;
    }
}

