<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Factory\EdgeFactory;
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
        $edges = $this->edgeFactory->generateSquareEdges(10);

        foreach ($edges as $edge) {
            $this->assertEquals(10, $edge->getLength());
        }
    }

    public function test_generate_rectangle_edges(): void
    {
        $edges = $this->edgeFactory->generateRectangularEdges(30, 10);

        $this->assertEquals(30, $edges[0]->getLength());
        $this->assertEquals(10, $edges[1]->getLength());
        $this->assertEquals(30, $edges[2]->getLength());
        $this->assertEquals(10, $edges[3]->getLength());
    }
}