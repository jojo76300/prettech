<?php

namespace App\Entity;

use Symfony\Component\Validator\Context\ExecutionContextInterface;
use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]

    private ?materiel $materiel = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?emprunteur $emprunteur = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateEmprunt = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull]
    #[Assert\GreaterThan(propertyPath: 'dateEmprunt', message: 'La date de retour prévue doit être postérieure à la date d\'emprunt.')]
    private ?\DateTime $dateRetourPrevue = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateRetour = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMateriel(): ?materiel
    {
        return $this->materiel;
    }

    public function setMateriel(?materiel $materiel): static
    {
        $this->materiel = $materiel;

        return $this;
    }

    public function getEmprunteur(): ?emprunteur
    {
        return $this->emprunteur;
    }

    public function setEmprunteur(?emprunteur $emprunteur): static
    {
        $this->emprunteur = $emprunteur;

        return $this;
    }

    public function getDateEmprunt(): ?\DateTime
    {
        return $this->dateEmprunt;
    }

    public function setDateEmprunt(\DateTime $dateEmprunt): static
    {
        $this->dateEmprunt = $dateEmprunt;

        return $this;
    }

    public function getDateRetourPrevue(): ?\DateTime
    {
        return $this->dateRetourPrevue;
    }

    public function setDateRetourPrevue(\DateTime $dateRetourPrevue): static
    {
        $this->dateRetourPrevue = $dateRetourPrevue;

        return $this;
    }

    public function getDateRetour(): ?\DateTime
    {
        return $this->dateRetour;
    }

        public function estRendu(): bool
    {
        return null !== $this->dateRetour;
    }

    #[Assert\Callback]
    public function verifierDisponibilite(ExecutionContextInterface $context): void
    {
        if (null === $this->materiel || $this->estRendu()) {
            return;
        }

        if ('en_service' !== $this->materiel->getEtat()) {
            $context->buildViolation('Ce matériel est en réparation ou hors service.')
                ->atPath('materiel')
                ->addViolation();
        }

        foreach ($this->materiel->getEmprunts() as $emprunt) {
            if ($emprunt !== $this && !$emprunt->estRendu()) {
                $context->buildViolation('Ce matériel est déjà emprunté et n\'a pas été rendu.')
                    ->atPath('materiel')
                    ->addViolation();
            }
        }
    }

    public function setDateRetour(?\DateTime $dateRetour): static
    {
        $this->dateRetour = $dateRetour;

        return $this;
    }
}
