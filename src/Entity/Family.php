<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\FamilyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FamilyRepository::class)]
#[ApiResource]
class Family
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private ?string $FirstName = null;

    #[ORM\Column(length: 120)]
    private ?string $LastName = null;

    #[ORM\Column(length: 120)]
    private ?string $Relation = null;

    #[ORM\Column(length: 60, nullable: true)]
    private ?string $DateCreation = null;

    /**
     * @var Collection<int, Missions>
     */
    #[ORM\OneToMany(targetEntity: Missions::class, mappedBy: 'family')]
    private Collection $missions;

    /**
     * @var Collection<int, HizbQuran>
     */
    #[ORM\OneToMany(targetEntity: HizbQuran::class, mappedBy: 'family')]
    private Collection $hizbQurans;

    /**
     * @var Collection<int, Event>
     */
    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'family')]
    private Collection $events;

    /**
     * @var Collection<int, ShoppingItem>
     */
    #[ORM\OneToMany(targetEntity: ShoppingItem::class, mappedBy: 'addedBy')]
    private Collection $shoppingItems;

    public function __construct()
    {
        $this->missions = new ArrayCollection();
        $this->hizbQurans = new ArrayCollection();
        $this->events = new ArrayCollection();
        $this->shoppingItems = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->FirstName;
    }

    public function setFirstName(string $FirstName): static
    {
        $this->FirstName = $FirstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->LastName;
    }

    public function setLastName(string $LastName): static
    {
        $this->LastName = $LastName;

        return $this;
    }

    public function getRelation(): ?string
    {
        return $this->Relation;
    }

    public function setRelation(string $Relation): static
    {
        $this->Relation = $Relation;

        return $this;
    }

    public function getDateCreation(): ?string
    {
        return $this->DateCreation;
    }

    public function setDateCreation(?string $DateCreation): static
    {
        $this->DateCreation = $DateCreation;

        return $this;
    }

    /**
     * @return Collection<int, Missions>
     */
    public function getMissions(): Collection
    {
        return $this->missions;
    }

    public function addMission(Missions $mission): static
    {
        if (!$this->missions->contains($mission)) {
            $this->missions->add($mission);
            $mission->setFamily($this);
        }

        return $this;
    }

    public function removeMission(Missions $mission): static
    {
        if ($this->missions->removeElement($mission)) {
            // set the owning side to null (unless already changed)
            if ($mission->getFamily() === $this) {
                $mission->setFamily(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, HizbQuran>
     */
    public function getHizbQurans(): Collection
    {
        return $this->hizbQurans;
    }

    public function addHizbQuran(HizbQuran $hizbQuran): static
    {
        if (!$this->hizbQurans->contains($hizbQuran)) {
            $this->hizbQurans->add($hizbQuran);
            $hizbQuran->setFamily($this);
        }

        return $this;
    }

    public function removeHizbQuran(HizbQuran $hizbQuran): static
    {
        if ($this->hizbQurans->removeElement($hizbQuran)) {
            // set the owning side to null (unless already changed)
            if ($hizbQuran->getFamily() === $this) {
                $hizbQuran->setFamily(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Event>
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function addEvent(Event $event): static
    {
        if (!$this->events->contains($event)) {
            $this->events->add($event);
            $event->setFamily($this);
        }

        return $this;
    }

    public function removeEvent(Event $event): static
    {
        if ($this->events->removeElement($event)) {
            // set the owning side to null (unless already changed)
            if ($event->getFamily() === $this) {
                $event->setFamily(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ShoppingItem>
     */
    public function getShoppingItems(): Collection
    {
        return $this->shoppingItems;
    }

    public function addShoppingItem(ShoppingItem $shoppingItem): static
    {
        if (!$this->shoppingItems->contains($shoppingItem)) {
            $this->shoppingItems->add($shoppingItem);
            $shoppingItem->setAddedBy($this);
        }

        return $this;
    }

    public function removeShoppingItem(ShoppingItem $shoppingItem): static
    {
        if ($this->shoppingItems->removeElement($shoppingItem)) {
            // set the owning side to null (unless already changed)
            if ($shoppingItem->getAddedBy() === $this) {
                $shoppingItem->setAddedBy(null);
            }
        }

        return $this;
    }
}
