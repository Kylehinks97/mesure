<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Room;
use App\Entity\Story;
use App\Factory\RoomFactory;
use App\Factory\SurfaceFactory;
use PHPUnit\Framework\TestCase;

class RoomTest extends TestCase
{
    public Room $room;

    public function setUp(): void
    {
        $this->room = (new RoomFactory())->generateRoom(4, new Story('test', []));
    }

    public function test_I_can_make_a_valid_room(): void
    {
       $this->assertEquals(4, $this->room->getSurfaces()->count());
       $this->assertNotNull($this->room->getStory());
       $this->assertEquals('test', $this->room->getStory()->getName());
    }

    public function test_I_can_remove_a_surfaces(): void
    {
        $surfaces = $this->room->getSurfaces();

        $this->room->removeSurface($surfaces[0]);

        $this->assertCount(3, $this->room->getSurfaces());
    }

    public function test_I_can_add_a_surfaces(): void
    {
        $newSurface = (new SurfaceFactory())->generateSquareSurface(10, $this->room);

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
            (new SurfaceFactory())->generateSquareSurface(10, $this->room),
            (new SurfaceFactory())->generateSquareSurface(20, $this->room)
        ];

        $surfaces = $this->room->getSurfaces()->toArray();

        $this->room->removeSurfaces($surfaces);

        $this->room->addSurfaces($newSurfaces);

        $this->assertEquals(2, $this->room->getSurfaces()->count());
        $this->assertContains($newSurfaces[0], $this->room->getSurfaces());
        $this->assertContains($newSurfaces[1], $this->room->getSurfaces());
    }
}
