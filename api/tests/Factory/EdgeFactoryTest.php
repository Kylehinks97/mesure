<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Room;
use App\Factory\EdgeFactory;
use App\Factory\SurfaceFactory;
use PHPUnit\Framework\TestCase;

class EdgeFactoryTest extends TestCase
{
    public EdgeFactory $edgeFactory;

    public function setUp(): void
    {
        $this->edgeFactory = new EdgeFactory();
    }

    public function test_generate_square_edges(): void
    {
        $squareSurface = (new SurfaceFactory())->generateSquareSurface(10, new Room('test', []));

        $edges = $squareSurface->getEdges();

        foreach ($edges as $edge) {
            $this->assertEquals(10, $edge->getLength());
        }
    }

    public function test_generate_rectangle_edges(): void
    {
        $rectangularSurface = (new SurfaceFactory())->generateRectangularSurface(10, 20, new Room('test', []));

        $edges = $rectangularSurface->getEdges();

        $this->assertEquals(10, $edges[0]->getLength());
        $this->assertEquals(20, $edges[1]->getLength());
        $this->assertEquals(10, $edges[2]->getLength());
        $this->assertEquals(20, $edges[3]->getLength());
    }
}