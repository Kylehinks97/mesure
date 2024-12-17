<?php

namespace App\Factory;

use App\Entity\Edge;

class EdgeFactory
{
    public function generateSquareEdges(int $max): array
    {
        return [
          new Edge($max),
          new Edge($max),
          new Edge($max),
          new Edge($max),
        ];
    }

    public function generateRectangularEdges(int $width, int $height): array
    {
        return [
            new Edge($width),
            new Edge($height),
            new Edge($width),
            new Edge($height),
        ];
    }
}