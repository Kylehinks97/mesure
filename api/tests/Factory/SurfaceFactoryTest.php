<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Room;
use App\Factory\SurfaceFactory;
use PHPUnit\Framework\TestCase;

class SurfaceFactoryTest extends TestCase
{
    public SurfaceFactory $surfaceFactory;

    public Room $room;

    public function setUp(): void
    {
        $this->surfaceFactory = new SurfaceFactory();
        $this->room = new Room('test', []);
    }

    public function test_I_can_make_a_valid_surface(): void
    {
        $squareSurface = $this->surfaceFactory->generateSquareSurface(1, $this->room);

        $vertices = $squareSurface->getVertices()->toArray();

        $length = $vertices[1]->getX();

        $this->assertEquals(0, $vertices[0]->getX());
        $this->assertEquals(0, $vertices[0]->getY());

        $this->assertEquals(0, $vertices[1]->getY());

        $this->assertEquals($length, $vertices[2]->getX());
        $this->assertEquals($length, $vertices[2]->getY());

        $this->assertEquals(0, $vertices[3]->getX());
        $this->assertEquals($length, $vertices[3]->getY());
    }

}