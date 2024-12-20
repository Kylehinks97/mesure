<?php declare(strict_types=1);

namespace App\Factory;

use App\Entity\Story;

class StoryFactory
{
    public function generateStoryName(): string
    {
        $names = [
            'Basement',
            'Ground floor',
            'First floor',
            'Second floor',
            'Third floor',
            'Fourth floor',
            'Fifth floor',
        ];

        return $names[array_rand($names)];
    }

    public function generateStory(int $roomCount, int $surfaceCount): Story
    {
        $story = new Story(
            name: $this->generateStoryName(),
            rooms: []
        );

        $rooms = (new RoomFactory())->generateRooms($roomCount, $surfaceCount, $story);

        $story->addRooms($rooms);

        return $story;
    }

    public function generateStories(int $storyCount, int $roomCount, $surfaceCount): array
    {
        $stories = [];

        for ($i = 0; $i < $storyCount; $i++) {
            $stories[] = $this->generateStory($roomCount, $surfaceCount);
        }

        return $stories;
    }
}