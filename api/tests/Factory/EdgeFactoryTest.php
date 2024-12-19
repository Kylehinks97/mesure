<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Room;
use App\Factory\RoomFactory;
use PHPUnit\Framework\TestCase;

class EdgeFactoryTest extends TestCase
{
    public Room $room;
    public array $surfaces;

    public function setUp(): void
    {
        $roomFactory = new RoomFactory();

        $this->room = $roomFactory->generateRoom(2);
    }

    public function test_generate_square_edges(): void
    {
        $squareSurface = $this->room->getSurfaces()[0];

        $edges = $squareSurface->getEdges();

        $length = $edges[0]->getLength();

        foreach ($edges as $edge) {
            $this->assertEquals($length, $edge->getLength());
        }
    }

    public function test_generate_rectangle_edges(): void
    {
        $rectangularSurface = $this->room->getSurfaces()[1];

        $edges = $rectangularSurface->getEdges();

        $width = $edges[0]->getLength();
        $height = $edges[1]->getLength();

        $this->assertEquals($width, $edges[0]->getLength());
        $this->assertEquals($height, $edges[1]->getLength());
        $this->assertEquals($width, $edges[2]->getLength());
        $this->assertEquals($height, $edges[3]->getLength());
    }
}