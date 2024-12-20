<?php declare(strict_types=1);

namespace App\Entity;

use App\Repository\StoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StoryRepository::class)]
#[ORM\Table(name: 'story', schema: 'main')]
class Story
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Room>
     */
    #[ORM\OneToMany(targetEntity: Room::class, mappedBy: 'story',  cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $rooms;

    #[ORM\ManyToOne(targetEntity: Building::class, cascade: ['persist', 'remove'], inversedBy: 'stories')]
    #[ORM\JoinColumn(nullable: false)]
    private Building $building;

    public function __construct(string $name, array $rooms)
    {
        $this->name = $name;
        $this->rooms = new ArrayCollection($rooms);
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
     * @return Collection<int, Room>
     */
    public function getRooms(): Collection
    {
        return $this->rooms;
    }

    public function addRoom(Room $room): static
    {
        if (!$this->rooms->contains($room)) {
            $this->rooms->add($room);
            $room->setStory($this);
        }

        return $this;
    }

    public function removeRoom(Room $room): void
    {
        $this->rooms->removeElement($room);
    }

    public function removeRooms(array $rooms): void
    {
        foreach ($rooms as $room) {
            if (!$room instanceof Room) {
                throw new \RuntimeException('Room must be an instance of Room');
            }

            $this->rooms->removeElement($room);
        }
    }

    public function addRooms(array $rooms): void
    {
        foreach ($rooms as $room) {
            if (!$room instanceof Room) {
                throw new \RuntimeException('Room must be an instance of Room');
            }

            $this->rooms->add($room);
        }
    }

    public function getBuilding(): ?Building
    {
        return $this->building;
    }

    public function setBuilding(?Building $building): static
    {
        $this->building = $building;

        return $this;
    }
}
