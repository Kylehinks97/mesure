<?php declare(strict_types=1);

namespace App\Entity;

use App\Repository\RoomRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoomRepository::class)]
#[ORM\Table(name: 'room', schema: 'main')]
class Room
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Surface>
     */
    #[ORM\OneToMany(targetEntity: Surface::class, mappedBy: 'room', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $surfaces;

    #[ORM\ManyToOne(targetEntity: Story::class, cascade: ['persist', 'remove'], inversedBy: 'rooms')]
    #[ORM\JoinColumn(nullable: false)]
    private Story $story;

    public function __construct(string $name, array $surfaces)
    {
        $this->name = $name;
        $this->surfaces = new ArrayCollection($surfaces);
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
     * @return Collection<int, Surface>
     */
    public function getSurfaces(): Collection
    {
        return $this->surfaces;
    }

    public function addSurface(Surface $surface): static
    {
        if (!$this->surfaces->contains($surface)) {
            $this->surfaces->add($surface);
            $surface->setRoom($this);
        }

        return $this;
    }

    public function removeSurface(Surface $surface): void
    {
        $this->surfaces->removeElement($surface);
    }

    public function removeSurfaces(array $surfaces): void
    {
        foreach ($surfaces as $surface) {
            if (!$surface instanceof Surface) {
                throw new \RuntimeException('Surface must be an instance of Surface');
            }
            $this->surfaces->removeElement($surface);
        }
    }

    public function addSurfaces(array $surfaces): void
    {
        foreach ($surfaces as $surface) {
            if (!$surface instanceof Surface) {
                throw new \RuntimeException('Surface must be an instance of Surface');
            }
            $this->surfaces->add($surface);
        }
    }

    public function getStory(): Story
    {
        return $this->story;
    }

    public function setStory(Story $story): static
    {
        $this->story = $story;

        return $this;
    }
}
