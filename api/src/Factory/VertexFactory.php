<?php

namespace App\Factory;

use App\Entity\Edge;
use App\Entity\Vertex;

class VertexFactory
{
    public function generateSquareVertices(int $max): array
    {
        return [
          new Vertex(0, 0),
          new Vertex($max, 0),
          new Vertex($max, $max),
          new Vertex(0, $max)
        ];
    }

    public function generateRectangularVertices(int $width, int $height): array
    {
        return [
            new Vertex(0, 0),
            new Vertex($width, 0),
            new Vertex($width, $height),
            new Vertex(0, $height)
        ];
    }
}