<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\HizbQuranRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: HizbQuranRepository::class)]
#[ApiResource]
class HizbQuran
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Veuillez saisir un numéro de Hizb.')] // ← 2. Ajoutez ici
    #[Assert\Range(
        min: 1,
        max: 60,
        notInRangeMessage: 'Le numéro de Hizb doit être compris entre {{ min }} et {{ max }}.'
    )]
    private ?int $NumberHizb = null;

    #[ORM\ManyToOne(inversedBy: 'hizbQurans')]
    private ?Family $family = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumberHizb(): ?int
    {
        return $this->NumberHizb;
    }

    public function setNumberHizb(int $NumberHizb): static
    {
        $this->NumberHizb = $NumberHizb;

        return $this;
    }

    public function getFamily(): ?Family
    {
        return $this->family;
    }

    public function setFamily(?Family $family): static
    {
        $this->family = $family;

        return $this;
    }
}
