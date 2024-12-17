<?php

namespace App\Tests;

use App\Entity\Edge;
use App\Entity\Surface;
use App\Entity\Vertex;
use App\Factory\EdgeFactory;
use App\Factory\VertexFactory;
use PHPUnit\Framework\TestCase;

class SurfaceTest extends TestCase
{
    public Surface $surface;
    public array $vertices;
    public array $edges;
    public VertexFactory $vertexFactory;
    public EdgeFactory $edgeFactory;

    public function setUp(): void
    {
        parent::setUp();

        $this->vertexFactory = new VertexFactory();
        $this->edgeFactory = new EdgeFactory();

        $vertices = $this->vertexFactory->generateSquareVertices(10);
        $edges = $this->edgeFactory->generateSquareEdges(10);

        $this->vertices = $vertices;
        $this->edges = $edges;

        $surface = new Surface(
            name: 'test',
            vertices: $vertices,
            edges : $edges
        );

        $this->surface = $surface;
    }

    public function test_I_can_make_a_valid_surface(): void
    {
        $surface = $this->surface;

        $this->assertEquals('test', $surface->getName());

        // Test Vertices
        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals($this->vertices, $surface->getVertices()->toArray());

        $newVertex = new Vertex(1, 0);

        $surface->addVertex($newVertex);

        $this->assertEquals(5, $surface->getVertices()->count());
        $this->assertNotEquals($this->vertices, $surface->getVertices()->toArray());

        $surface->removeVertex($newVertex);

        $this->assertEquals(4, $surface->getVertices()->count());
        $this->assertEquals($this->vertices, $surface->getVertices()->toArray());

        // Test Edges
        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals($this->edges, $surface->getEdges()->toArray());

        $newEdge = new Edge(10);

        $surface->addEdge($newEdge);

        $this->assertEquals(5, $surface->getEdges()->count());
        $this->assertNotEquals($this->edges, $surface->getEdges()->toArray());

        $surface->removeEdge($newEdge);

        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals($this->edges, $surface->getEdges()->toArray());
    }

    public function test_I_can_remove_multiple_edges(): void
    {
        $surface = $this->surface;

        $surface->removeEdges($this->edges);

        $this->assertEquals(0, $surface->getEdges()->count());
    }

    public function test_I_can_remove_multiple_vertices(): void
    {
        $surface = $this->surface;

        $surface->removeVertices($this->vertices);

        $this->assertEquals(0, $surface->getVertices()->count());
    }

    public function test_I_can_add_multiple_edges(): void
    {
        $surface = $this->surface;

        $surface->removeEdges($this->edges);

        $this->assertEquals(0, $surface->getEdges()->count());

        $surface->addEdges($this->edges);

        $this->assertEquals(4, $surface->getEdges()->count());
    }

    public function test_I_can_add_multiple_vertices(): void
    {
        $surface = $this->surface;

        $surface->removeVertices($this->vertices);

        $this->assertEquals(0, $surface->getVertices()->count());

        $surface->addVertices($this->vertices);

        $this->assertEquals(4, $surface->getVertices()->count());
    }
}
