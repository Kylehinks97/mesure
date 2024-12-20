<?php declare(strict_types=1);

namespace App\Entity;

use App\Repository\EdgeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EdgeRepository::class)]
#[ORM\Table(name: 'edge', schema: 'main')]
class Edge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column]
    private int $length;

    #[ORM\ManyToOne(targetEntity: Surface::class, cascade: ['persist', 'remove'], inversedBy: 'edges')]
    #[ORM\JoinColumn(nullable: false)]
    private Surface $surface;

    public function __construct(int $length, Surface $surface)
    {
        $this->length = $length;
        $this->surface = $surface;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLength(): int
    {
        return $this->length;
    }

    public function setLength(int $length): static
    {
        $this->length = $length;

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
