<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Building;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class StoryFactoryTest extends TestCase
{
    public StoryFactory $storyFactory;

    public function setUp(): void
    {
        $this->storyFactory = new StoryFactory();
    }

    public function test_can_generate_a_story(): void
    {
        $story = $this->storyFactory->generateStory(10, 4, new Building('test', []));

        foreach ($story->getRooms() as $room) {
            $this->assertEquals(4, $room->getSurfaces()->count());
        }
    }

    public function test_can_generate_multiple_stories(): void
    {
        $stories = $this->storyFactory->generateStories(
            storyCount: 3,
            roomCount: 5,
            surfaceCount: 4,
            building: new Building('test', [])
        );

        $this->assertCount(3, $stories);
    }
}