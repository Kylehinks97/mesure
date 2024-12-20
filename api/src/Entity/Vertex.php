<?php declare(strict_types=1);

namespace App\Entity;

use App\Repository\VertexRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VertexRepository::class)]
#[ORM\Table(name: 'vertex', schema: 'main')]
class Vertex
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column]
    private int $x;

    #[ORM\Column]
    private int $y;

    #[ORM\ManyToOne(targetEntity: Surface::class, cascade: ['persist', 'remove'], inversedBy: 'vertices')]
    #[ORM\JoinColumn(nullable: false)]
    private Surface $surface;

    public function __construct(int $x, int $y, Surface $surface) {
        $this->x = $x;
        $this->y = $y;
        $this->surface = $surface;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getX(): int
    {
        return $this->x;
    }

    public function setX(int $x): static
    {
        $this->x = $x;

        return $this;
    }

    public function getY(): int
    {
        return $this->y;
    }

    public function setY(int $y): static
    {
        $this->y = $y;

        return $this;
    }

    public function getSurface(): ?Surface
    {
        return $this->surface;
    }

    public function setSurface(?Surface $surface): static
    {
        $this->surface = $surface;

        return $this;
    }
}
