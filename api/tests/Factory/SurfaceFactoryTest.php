<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Factory\EdgeFactory;
use App\Factory\SurfaceFactory;
use App\Factory\VertexFactory;
use PHPUnit\Framework\TestCase;

class SurfaceFactoryTest extends TestCase
{
    public SurfaceFactory $surfaceFactory;
    public EdgeFactory $edgeFactory;
    public VertexFactory $vertexFactory;

    public function setUp(): void
    {
        $this->edgeFactory = new EdgeFactory();
        $this->vertexFactory = new VertexFactory();
        $this->surfaceFactory = new SurfaceFactory();
    }

    public function test_generate_square_surface(): void
    {
        $surface = $this->surfaceFactory->generateSquareSurface(10);

        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals(4, $surface->getVertices()->count());

        $this->assertEquals(10, $surface->getEdges()[0]->getLength());
        $this->assertEquals(10, $surface->getEdges()[1]->getLength());
        $this->assertEquals(10, $surface->getEdges()[2]->getLength());
        $this->assertEquals(10, $surface->getEdges()[3]->getLength());

        $this->assertEquals(0, $surface->getVertices()[0]->getX());
        $this->assertEquals(0, $surface->getVertices()[0]->getY());
        $this->assertEquals(10, $surface->getVertices()[1]->getX());
        $this->assertEquals(0, $surface->getVertices()[1]->getY());
        $this->assertEquals(10, $surface->getVertices()[2]->getX());
        $this->assertEquals(10, $surface->getVertices()[2]->getY());
        $this->assertEquals(0, $surface->getVertices()[3]->getX());
        $this->assertEquals(10, $surface->getVertices()[3]->getY());
    }

    public function test_generate_rectangle_edges(): void
    {
        $surface = $this->surfaceFactory->generateRectangularSurface(30, 10);

        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals(4, $surface->getVertices()->count());
        $this->assertEquals(30, $surface->getEdges()[0]->getLength());
        $this->assertEquals(10, $surface->getEdges()[1]->getLength());
        $this->assertEquals(30, $surface->getEdges()[2]->getLength());
        $this->assertEquals(10, $surface->getEdges()[3]->getLength());

        $this->assertEquals(0, $surface->getVertices()[0]->getX());
        $this->assertEquals(0, $surface->getVertices()[0]->getY());
        $this->assertEquals(30, $surface->getVertices()[1]->getX());
        $this->assertEquals(0, $surface->getVertices()[1]->getY());
        $this->assertEquals(30, $surface->getVertices()[2]->getX());
        $this->assertEquals(10, $surface->getVertices()[2]->getY());
        $this->assertEquals(0, $surface->getVertices()[3]->getX());
        $this->assertEquals(10, $surface->getVertices()[3]->getY());
    }

    public function test_generate_a_given_number_of_surfaces(): void
    {
        $surfaces = $this->surfaceFactory->generateSurfaces(17);

        $this->assertCount(17, $surfaces);
        $this->assertNotEquals($surfaces[0], $surfaces[1]);
    }
}