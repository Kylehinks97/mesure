<?php declare(strict_types=1);

namespace App\Entity;

use App\Repository\SurfaceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SurfaceRepository::class)]
#[ORM\Table(name: 'surface', schema: 'main')]
class Surface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Edge>
     */
    #[ORM\OneToMany(targetEntity: Edge::class, mappedBy: 'surface',  cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $edges;

    /**
     * @var Collection<int, Vertex>
     */
    #[ORM\OneToMany(targetEntity: Vertex::class, mappedBy: 'surface', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $vertices;

    #[ORM\ManyToOne(targetEntity: Room::class, inversedBy: 'surfaces')]
    #[ORM\JoinColumn(nullable: false)]
    private Room $room;

    public function __construct(string $name, array $vertices, array $edges, Room $room)
    {
        $this->name = $name;
        $this->vertices = new ArrayCollection($vertices);
        $this->edges = new ArrayCollection($edges);
        $this->room = $room;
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
     * @return Collection<int, Edge>
     */
    public function getEdges(): Collection
    {
        return $this->edges;
    }

    public function addEdge(Edge $edge): static
    {
        if (!$this->edges->contains($edge)) {
            $this->edges->add($edge);
            $edge->setSurface($this);
        }

        return $this;
    }

    public function removeEdge(Edge $edge): void
    {
        $this->edges->removeElement($edge);
    }

    /**
     * @return Collection<int, Vertex>
     */
    public function getVertices(): Collection
    {
        return $this->vertices;
    }

    public function addVertex(Vertex $vertex): static
    {
        if (!$this->vertices->contains($vertex)) {
            $this->vertices->add($vertex);
            $vertex->setSurface($this);
        }

        return $this;
    }

    public function removeVertex(Vertex $vertex): void
    {
        $this->vertices->removeElement($vertex);
    }

    public function addEdges(array $edges): void
    {
        foreach ($edges as $edge) {
            if (!$edge instanceof Edge) {
                throw new \RuntimeException('Edge must be an instance of Edge');
            }

            $this->edges->add($edge);
        }
    }

    public function addVertices(array $vertices): void
    {
        foreach ($vertices as $vertex) {
            if (!$vertex instanceof Vertex) {
                throw new \RuntimeException('Vertex must be an instance of Vertex');
            }

            $this->vertices->add($vertex);
        }
    }

    public function removeEdges(array $edges): void
    {
        foreach ($edges as $edge) {
            if (!$edge instanceof Edge) {
                throw new \RuntimeException('Edge must be an instance of Edge');
            }
            $this->edges->removeElement($edge);
        }
    }

    public function removeVertices(array $vertices): void
    {
        foreach ($vertices as $vertex) {
            if (!$vertex instanceof Vertex) {
                throw new \RuntimeException('Vertex must be an instance of Vertex');
            }
            $this->vertices->removeElement($vertex);
        }
    }

    public function getRoom(): Room
    {
        return $this->room;
    }

    public function setRoom(Room $room): static
    {
        $this->room = $room;

        return $this;
    }
}
