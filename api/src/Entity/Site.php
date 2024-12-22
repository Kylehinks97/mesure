<?php

namespace App\Entity;

use App\Repository\SiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SiteRepository::class)]
#[ORM\Table(name: 'site', schema: 'main')]
class Site
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Building>
     */
    #[ORM\OneToMany(targetEntity: Building::class, mappedBy: 'site', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $buildings;

    #[ORM\ManyToOne(inversedBy: 'sites')]
    #[ORM\JoinColumn(nullable: false)]
    private Project $project;

    public function __construct(string $name, array $buildings)
    {
        $this->name = $name;
        $this->buildings = new ArrayCollection($buildings);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Building>
     */
    public function getBuildings(): Collection
    {
        return $this->buildings;
    }

    public function addBuilding(Building $building): static
    {
        if (!$this->buildings->contains($building)) {
            $this->buildings->add($building);
            $building->setSite($this);
        }

        return $this;
    }

    public function removeBuilding(Building $building): void
    {
        $this->buildings->removeElement($building);
    }

    public function removeBuildings(array $buildings): void
    {
        foreach ($buildings as $building) {
            if (!$building instanceof Building) {
                throw new \RuntimeException('Building must be an instance of Building');
            }

            $this->buildings->removeElement($building);
        }
    }

    public function addBuildings(array $buildings): void
    {
        foreach ($buildings as $building) {
            if (!$building instanceof Building) {
                throw new \RuntimeException('Building must be an instance of Building');
            }

            $this->buildings->add($building);
        }
    }

    public function getProject(): ?Project
    {
        return $this->project;
    }

    public function setProject(?Project $project): static
    {
        $this->project = $project;

        return $this;
    }
}
