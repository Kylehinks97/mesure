<?php

namespace App\Tests;

use App\Entity\Edge;
use App\Entity\Room;
use App\Entity\Surface;
use App\Entity\Vertex;
use App\Factory\EdgeFactory;
use App\Factory\RoomFactory;
use App\Factory\VertexFactory;
use PHPUnit\Framework\TestCase;

class SurfaceTest extends TestCase
{
    public Surface $surface;
    public array $vertices;
    public array $edges;
    public VertexFactory $vertexFactory;
    public EdgeFactory $edgeFactory;
    public RoomFactory $roomFactory;
    public Room $room;

    public function setUp(): void
    {
        parent::setUp();

        $this->vertexFactory = new VertexFactory();
        $this->edgeFactory = new EdgeFactory();
        $this->roomFactory = new RoomFactory();

        $room = $this->roomFactory->generateRoom(1);
        $this->room = $room;

        $surface = new Surface(
            name: 'test',
            vertices: [],
            edges : [],
            room: $this->room
        );

        $vertices = $this->vertexFactory->generateSquareVertices(10, $surface);
        $edges = $this->edgeFactory->generateSquareEdgesForSurface(10, $surface);

        $surface->addEdges($edges);
        $surface->addVertices($vertices);

        $this->vertices = $vertices;
        $this->edges = $edges;
        $this->surface = $surface;
    }

    public function test_I_can_make_a_valid_surface(): void
    {
        $surface = $this->surface;

        $this->assertEquals('test', $surface->getName());

        // Test Vertices
        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals($this->vertices, $surface->getVertices()->toArray());

        $newVertex = new Vertex(1, 0, $surface);

        $surface->addVertex($newVertex);

        $this->assertEquals(5, $surface->getVertices()->count());
        $this->assertNotEquals($this->vertices, $surface->getVertices()->toArray());

        $surface->removeVertex($newVertex);

        $this->assertEquals(4, $surface->getVertices()->count());
        $this->assertEquals($this->vertices, $surface->getVertices()->toArray());

        // Test Edges
        $this->assertEquals(4, $surface->getEdges()->count());
        $this->assertEquals($this->edges, $surface->getEdges()->toArray());

        $newEdge = new Edge(10, $surface);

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
