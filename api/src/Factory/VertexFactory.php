<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Surface;
use App\Entity\Vertex;

class VertexFactory
{
    public function generateSquareVertices(int $max, Surface $surface): array
    {
        return [
          new Vertex(0, 0, $surface),
          new Vertex($max, 0, $surface),
          new Vertex($max, $max, $surface),
          new Vertex(0, $max, $surface)
        ];
    }

    public function generateRectangularVertices(int $width, int $height, Surface $surface): array
    {
        return [
            new Vertex(0, 0, $surface),
            new Vertex($width, 0, $surface),
            new Vertex($width, $height, $surface),
            new Vertex(0, $height, $surface)
        ];
    }
}