<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Room;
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

    public function generateSquareSurface(int $max, Room $room): Surface
    {
        $surface = new Surface(
            name: $this->generateSurfaceName(),
            vertices: [],
            edges: [],
            room: $room
        );

        $surface->addEdges((new EdgeFactory())->generateSquareEdgesForSurface($max, $surface));
        $surface->addVertices((new VertexFactory())->generateSquareVertices($max, $surface));

        return $surface;
    }

    public function generateRectangularSurface(int $width, int $height, Room $room): Surface
    {
        $surface = new Surface(
            name: $this->generateSurfaceName(),
            vertices: [],
            edges: [],
            room: $room
        );

        $surface->addEdges((new EdgeFactory())->generateRectangularEdgesForSurface($width, $height, $surface));
        $surface->addVertices((new VertexFactory())->generateRectangularVertices($width, $height, $surface));

        return $surface;
    }

    public function generateSurfaces(int $surfaceCount, Room $room): array
    {
        $surfaces = [];

        for ($i = 0; $i < $surfaceCount; $i++) {
            if ($i % 2 === 0) {
                $surfaces[] = $this->generateSquareSurface(random_int(10, 100), $room);
            } else {
                $surfaces[] = $this->generateRectangularSurface(random_int(10, 100), random_int(10, 100), $room);
            }
        }

        return $surfaces;
    }
}