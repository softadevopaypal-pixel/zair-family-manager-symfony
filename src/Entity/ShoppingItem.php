<?php

namespace App\Entity;

use App\Repository\ShoppingItemRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ShoppingItemRepository::class)]
class ShoppingItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $quantity = null;

    #[ORM\Column(length: 255, nullable: true)]
private ?string $category = null;


    #[ORM\Column]
    private ?bool $isBought = false;

    #[ORM\ManyToOne(inversedBy: 'shoppingItems')]
    private ?Family $addedBy = null;

    #[ORM\Column]
    private ?bool $isPurchased = null;

    #[ORM\Column]
    private ?float $estimatedPrice = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getQuantity(): ?string
    {
        return $this->quantity;
    }

    public function setQuantity(?string $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function isBought(): ?bool
    {
        return $this->isBought;
    }

    public function setIsBought(bool $isBought): static
    {
        $this->isBought = $isBought;

        return $this;
    }

    public function getAddedBy(): ?Family
    {
        return $this->addedBy;
    }

    public function setAddedBy(?Family $addedBy): static
    {
        $this->addedBy = $addedBy;

        return $this;
    }

    public function isPurchased(): ?bool
    {
        return $this->isPurchased;
    }

    public function setIsPurchased(bool $isPurchased): static
    {
        $this->isPurchased = $isPurchased;

        return $this;
    }

    public function getEstimatedPrice(): ?float
    {
        return $this->estimatedPrice;
    }

    public function setEstimatedPrice(float $estimatedPrice): static
    {
        $this->estimatedPrice = $estimatedPrice;

        return $this;
    }
}
