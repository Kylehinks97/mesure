<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Factory\EdgeFactory;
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
        $vertices = $this->vertexFactory->generateSquareVertices(10);

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals(10, $vertices[1]->getX());
        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals(10, $vertices[2]->getX());
        $this->assertEquals(10, $vertices[2]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals(10, $vertices[3]->getY());
    }

    public function test_generate_rectangle_edges(): void
    {
        $vertices = $this->vertexFactory->generateRectangularVertices(10, 30);

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals(10, $vertices[1]->getX());
        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals(10, $vertices[2]->getX());
        $this->assertEquals(30, $vertices[2]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals(30, $vertices[3]->getY());
    }
}