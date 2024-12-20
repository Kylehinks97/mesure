<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Edge;
use App\Entity\Room;
use App\Entity\Surface;
use App\Entity\Vertex;
use App\Factory\SurfaceFactory;
use PHPUnit\Framework\TestCase;

class SurfaceTest extends TestCase
{
    public Surface $surface;

    public function setUp(): void
    {
        $this->surface = (new SurfaceFactory())->generateSquareSurface(max: 10, room: new Room(name: 'test', surfaces: []));
    }

    public function test_I_can_make_a_valid_surface(): void
    {
        $this->assertEquals(4, $this->surface->getEdges()->count());
        $this->assertEquals(4 , $this->surface->getVertices()->count());
    }

    public function test_I_can_add_and_remove_a_vertex(): void
    {
        $newVertex = new Vertex(x: 1, y: 0, surface: $this->surface);

        $this->surface->addVertex($newVertex);

        $this->assertEquals(5, $this->surface->getVertices()->count());
        $this->assertContains($newVertex, $this->surface->getVertices()->toArray());

        $this->surface->removeVertex($newVertex);

        $this->assertEquals(4, $this->surface->getVertices()->count());
        $this->assertNotContains($newVertex, $this->surface->getVertices()->toArray());
    }

    public function test_I_can_add_and_remove_an_edge(): void
    {
        $edges = $this->surface->getEdges();

        $this->assertCount(4, $edges);

        $newEdge = new Edge(10, $this->surface);

        $this->surface->addEdge($newEdge);

        $this->assertCount(5, $edges);
        $this->assertContains($newEdge, $this->surface->getEdges()->toArray());

        $this->surface->removeEdge($newEdge);

        $this->assertCount(4, $edges);
        $this->assertNotContains($newEdge, $this->surface->getEdges()->toArray());
    }

    public function test_I_can_remove_multiple_edges(): void
    {
        $edges = $this->surface->getEdges();

        $this->surface->removeEdges($edges->toArray());

        $this->assertCount(0, $edges);
    }

    public function test_I_can_remove_multiple_vertices(): void
    {
        $vertices = $this->surface->getVertices();

        $this->surface->removeVertices($vertices->toArray());

        $this->assertCount(0, $vertices);
    }

    public function test_I_can_add_multiple_edges(): void
    {
        $edges = $this->surface->getEdges();

        $this->surface->addEdges($edges->toArray());

        $this->assertCount(8, $edges);
    }

    public function test_I_can_add_multiple_vertices(): void
    {
        $vertices = $this->surface->getVertices();

        $this->surface->addVertices($vertices->toArray());

        $this->assertCount(8, $vertices);
    }
}
