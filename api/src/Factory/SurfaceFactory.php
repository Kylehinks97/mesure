<?php

namespace App\Factory;

use App\Entity\Edge;
use App\Entity\Surface;

class SurfaceFactory
{
    public function generateSurfaceName(): string
    {
        $names = [
            'TV wall',
            'Sofa wall',
            'Bed wall',
            'Kitchen window wall',
            'Living room window wall',
            'Bathroom window wall',
            'Dining room window wall',
            'Bathroom ceiling',
            'Living room ceiling',
            'Kitchen ceiling',
            'Bedroom ceiling',
            'Dining room ceiling',
        ];

        return $names[array_rand($names)];
    }

    public function generateSquareSurface(int $max): Surface
    {
        return new Surface(
            name: $this->generateSurfaceName(),
            vertices: (new VertexFactory())->generateSquareVertices($max),
            edges: (new EdgeFactory())->generateSquareEdges($max)
        );
    }

    public function generateRectangularSurface(int $width, int $height): Surface
    {
        return new Surface(
            name: $this->generateSurfaceName(),
            vertices: (new VertexFactory())->generateRectangularVertices($width, $height),
            edges: (new EdgeFactory())->generateRectangularEdges($width, $height)
        );
    }

    public function generateSurfaces(int $surfaceCount): array
    {
        $surfaces = [];

        for ($i = 0; $i < $surfaceCount; $i++) {
            if ($i % 2 === 0) {
                $surfaces[] = $this->generateSquareSurface(random_int(10, 100));
            } else {
                $surfaces[] = $this->generateRectangularSurface(random_int(10, 100), random_int(10, 100));
            }
        }

        return $surfaces;
    }
}