<?php

namespace App\Factory;

use App\Entity\Edge;
use App\Entity\Surface;

class EdgeFactory
{
    public function generateSquareEdgesForSurface(int $max, Surface $surface): array
    {
        return [
          new Edge($max, $surface),
          new Edge($max, $surface),
          new Edge($max, $surface),
          new Edge($max, $surface),
        ];
    }

    public function generateRectangularEdgesForSurface(int $width, int $height, Surface $surface): array
    {
        return [
            new Edge($width, $surface),
            new Edge($height, $surface),
            new Edge($width, $surface),
            new Edge($height, $surface),
        ];
    }
}