<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Building;
use App\Entity\Site;
use App\Factory\BuildingFactory;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class BuildingTest extends TestCase
{
    public Building $building;

    public function setUp(): void
    {
        $this->building = (new BuildingFactory())->generateBuilding(storyCount: 2, roomCount: 3, surfaceCount: 4, site: new Site('test', []));
    }

    public function test_I_can_make_a_valid_building(): void
    {
        $stories = $this->building->getStories();

        $this->assertCount(2, $stories);

        foreach ($stories as $story) {
            $this->assertCount(3, $story->getRooms());

            foreach ($story->getRooms() as $room) {
                $this->assertCount(4, $room->getSurfaces());
            }
        }
    }

    public function test_I_can_remove_a_story(): void
    {
        $stories = $this->building->getStories();

        $this->building->removeStory($stories[0]);

        $this->assertCount(1, $stories);
        $this->assertNotContains($stories[0], $this->building->getStories());
    }

    public function test_I_can_add_a_story(): void
    {
        $newStory = (new StoryFactory())->generateStory(3, 4, $this->building);

        $this->building->addStory($newStory);

        $this->assertCount(3, $this->building->getStories());
        $this->assertEquals($newStory, $this->building->getStories()->last());
    }

    public function test_I_can_remove_multiple_stories(): void
    {
        $stories = $this->building->getStories();

        $this->building->removeStories($stories->toArray());

        $this->assertCount(0, $this->building->getStories());
    }

    public function test_I_can_add_multiple_stories(): void
    {
        $newStories = (new StoryFactory())->generateStories(3, 3, 4, $this->building);

        $stories = $this->building->getStories();

        $this->building->removeStories($stories->toArray());

        $this->building->addStories($newStories);

        $this->assertCount(3, $this->building->getStories());
        $this->assertContains($newStories[0], $this->building->getStories());
        $this->assertContains($newStories[1], $this->building->getStories());
        $this->assertContains($newStories[2], $this->building->getStories());
    }
}
