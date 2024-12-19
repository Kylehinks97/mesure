<?php declare(strict_types=1);

namespace App\Tests;

use App\Entity\Room;
use App\Factory\RoomFactory;
use App\Factory\SurfaceFactory;
use PHPUnit\Framework\TestCase;

class RoomTest extends TestCase
{
    public SurfaceFactory $surfaceFactory;
    public RoomFactory $roomFactory;

    public Room $room;

    public function setUp(): void
    {
        parent::setUp();

        $this->surfaceFactory = new SurfaceFactory();
        $this->roomFactory = new RoomFactory();

        $this->room = $this->roomFactory->generateRoom(4);
    }

    public function test_I_can_make_a_valid_room(): void
    {
       $this->assertEquals(4, $this->room->getSurfaces()->count());
    }

    public function test_I_can_remove_a_surfaces(): void
    {
        $surfaces = $this->room->getSurfaces();

        $this->room->removeSurface($surfaces[0]);

        $this->assertEquals(3, $this->room->getSurfaces()->count());
    }

    public function test_I_can_add_a_surfaces(): void
    {
        $newSurface = $this->surfaceFactory->generateRectangularSurface(10, 40, $this->room);

        $this->room->addSurface($newSurface);

        $this->assertEquals(5, $this->room->getSurfaces()->count());
        $this->assertEquals($newSurface, $this->room->getSurfaces()->last());
    }

    public function test_I_can_remove_a_surface(): void
    {
        $surfaces = $this->room->getSurfaces();

        $firstSurface = $surfaces[0];

        $this->room->removeSurface($firstSurface);

        $this->assertEquals(3, $this->room->getSurfaces()->count());
        $this->assertNotContains($firstSurface, $this->room->getSurfaces());
    }

    public function test_I_can_remove_multiple_surfaces(): void
    {
        $surfaces = $this->room->getSurfaces()->toArray();

        $this->room->removeSurfaces($surfaces);

        $this->assertEquals(0, $this->room->getSurfaces()->count());
    }

    public function test_I_can_add_multiple_surfaces(): void
    {
        $newSurfaces = [
            $this->surfaceFactory->generateRectangularSurface(10, 40, $this->room),
            $this->surfaceFactory->generateSquareSurface(20, $this->room)
        ];

        $surfaces = $this->room->getSurfaces()->toArray();

        $this->room->removeSurfaces($surfaces);

        $this->room->addSurfaces($newSurfaces);

        $this->assertEquals(2, $this->room->getSurfaces()->count());
        $this->assertContains($newSurfaces[0], $this->room->getSurfaces());
        $this->assertContains($newSurfaces[1], $this->room->getSurfaces());
    }
}
