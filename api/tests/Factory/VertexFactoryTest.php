<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Room;
use App\Factory\SurfaceFactory;
use App\Factory\VertexFactory;
use PHPUnit\Framework\TestCase;

class VertexFactoryTest extends TestCase
{
    public VertexFactory $vertexFactory;

    public function setUp(): void
    {
       $this->vertexFactory = new VertexFactory();
    }

    public function test_generate_square_edges(): void
    {
        $squareSurface = (new SurfaceFactory())->generateSquareSurface(10, new Room('test', []));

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
        $rectangularSurface = (new SurfaceFactory())->generateRectangularSurface(10, 20, new Room('test', []));

        $vertices = $rectangularSurface->getVertices()->toArray();

        $rectangleWidth = $vertices[2]->getX();
        $rectangleHeight = $vertices[2]->getY();

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals($rectangleWidth, $vertices[1]->getX());
        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals($rectangleHeight, $vertices[3]->getY());
    }
}