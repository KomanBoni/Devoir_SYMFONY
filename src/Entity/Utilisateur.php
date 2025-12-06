<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\Table(name: 'Utilisateur')]
#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé.')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_utilisateur', type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'nom', type: Types::STRING, length: 50)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(min: 2, max: 50, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $nom = null;

    #[ORM\Column(name: 'email', type: Types::STRING, length: 100, unique: true)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Email(message: 'L\'email n\'est pas valide.')]
    #[Assert\Length(max: 100, maxMessage: 'L\'email ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $email = null;

    #[ORM\Column(name: 'mot_de_passe', type: Types::STRING, length: 255)]
    private ?string $password = null;

    #[ORM\Column(name: 'role', type: Types::STRING, length: 20, enumType: RoleEnum::class)]
    private RoleEnum $role = RoleEnum::UTILISATEUR;

    #[ORM\OneToMany(targetEntity: Defi::class, mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private Collection $defis;

    #[ORM\OneToMany(targetEntity: Retour::class, mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private Collection $retours;

    #[ORM\OneToMany(targetEntity: Commentaire::class, mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private Collection $commentaires;

    #[ORM\OneToMany(targetEntity: Don::class, mappedBy: 'utilisateur', cascade: ['persist', 'remove'])]
    private Collection $dons;

    public function __construct()
    {
        $this->defis = new ArrayCollection();
        $this->retours = new ArrayCollection();
        $this->commentaires = new ArrayCollection();
        $this->dons = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function getRole(): RoleEnum
    {
        return $this->role;
    }

    public function setRole(RoleEnum $role): static
    {
        $this->role = $role;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        return match($this->role) {
            RoleEnum::ADMIN => ['ROLE_ADMIN', 'ROLE_MODERATEUR', 'ROLE_USER'],
            RoleEnum::MODERATEUR => ['ROLE_MODERATEUR', 'ROLE_USER'],
            RoleEnum::UTILISATEUR => ['ROLE_USER'],
        };
    }

    public function eraseCredentials(): void
    {
    }

    /**
     * @return Collection<int, Defi>
     */
    public function getDefis(): Collection
    {
        return $this->defis;
    }

    public function addDefi(Defi $defi): static
    {
        if (!$this->defis->contains($defi)) {
            $this->defis->add($defi);
            $defi->setUtilisateur($this);
        }
        return $this;
    }

    public function removeDefi(Defi $defi): static
    {
        if ($this->defis->removeElement($defi)) {
            if ($defi->getUtilisateur() === $this) {
                $defi->setUtilisateur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Retour>
     */
    public function getRetours(): Collection
    {
        return $this->retours;
    }

    public function addRetour(Retour $retour): static
    {
        if (!$this->retours->contains($retour)) {
            $this->retours->add($retour);
            $retour->setUtilisateur($this);
        }
        return $this;
    }

    public function removeRetour(Retour $retour): static
    {
        if ($this->retours->removeElement($retour)) {
            if ($retour->getUtilisateur() === $this) {
                $retour->setUtilisateur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Commentaire>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }

    public function addCommentaire(Commentaire $commentaire): static
    {
        if (!$this->commentaires->contains($commentaire)) {
            $this->commentaires->add($commentaire);
            $commentaire->setUtilisateur($this);
        }
        return $this;
    }

    public function removeCommentaire(Commentaire $commentaire): static
    {
        if ($this->commentaires->removeElement($commentaire)) {
            if ($commentaire->getUtilisateur() === $this) {
                $commentaire->setUtilisateur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Don>
     */
    public function getDons(): Collection
    {
        return $this->dons;
    }

    public function addDon(Don $don): static
    {
        if (!$this->dons->contains($don)) {
            $this->dons->add($don);
            $don->setUtilisateur($this);
        }
        return $this;
    }

    public function removeDon(Don $don): static
    {
        if ($this->dons->removeElement($don)) {
            if ($don->getUtilisateur() === $this) {
                $don->setUtilisateur(null);
            }
        }
        return $this;
    }
}

