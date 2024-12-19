<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Room;
use App\Factory\RoomFactory;
use PHPUnit\Framework\TestCase;

class VertexFactoryTest extends TestCase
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

        $vertices = $squareSurface->getVertices()->toArray();

        $squareWidth = $vertices[1]->getX();

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals($squareWidth, $vertices[1]->getX());
        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals($squareWidth, $vertices[2]->getX());
        $this->assertEquals($squareWidth, $vertices[2]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals($squareWidth, $vertices[3]->getY());
    }

    public function test_generate_rectangle_edges(): void
    {
        $rectangularSurface = $this->room->getSurfaces()[1];

        $vertices = $rectangularSurface->getVertices()->toArray();

        $rectangleWidth = $vertices[2]->getX();
        $rectangleHeight = $vertices[2]->getY();

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals($rectangleWidth, $vertices[1]->getX());
        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals($rectangleWidth, $vertices[2]->getX());
        $this->assertEquals($rectangleHeight, $vertices[2]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals($rectangleHeight, $vertices[3]->getY());
    }
}