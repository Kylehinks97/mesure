<?php

namespace App\Entity;

use App\Repository\BuildingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BuildingRepository::class)]
#[ORM\Table(name: 'building', schema: 'main')]
class Building
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Story>
     */
    #[ORM\OneToMany(targetEntity: Story::class, mappedBy: 'building', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $stories;

    #[ORM\ManyToOne(inversedBy: 'buildings')]
    #[ORM\JoinColumn(nullable: false)]
    private Site $site;

    public function __construct(string $name, array $stories, Site $site)
    {
        $this->name = $name;
        $this->stories = new ArrayCollection($stories);
        $this->site = $site;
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
     * @return Collection<int, Story>
     */
    public function getStories(): Collection
    {
        return $this->stories;
    }

    public function addStory(Story $story): static
    {
        if (!$this->stories->contains($story)) {
            $this->stories->add($story);
            $story->setBuilding($this);
        }

        return $this;
    }

    public function removeStory(Story $story): void
    {
        $this->stories->removeElement($story);
    }

    public function removeStories(array $stories): void
    {
        foreach ($stories as $story) {
            if (!$story instanceof Story) {
                throw new \RuntimeException('Room must be an instance of Room');
            }

            $this->stories->removeElement($story);
        }
    }

    public function addStories(array $stories): void
    {
        foreach ($stories as $story) {
            if (!$story instanceof Story) {
                throw new \RuntimeException('Room must be an instance of Room');
            }

            $this->stories->add($story);
        }
    }

    public function getSite(): Site
    {
        return $this->site;
    }

    public function setSite(Site $site): static
    {
        $this->site = $site;

        return $this;
    }
}
