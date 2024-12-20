<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\StoryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private StoryFactory $storyFactory;

    public function __construct(StoryFactory $storyFactory)
    {
        $this->storyFactory = $storyFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $stories = $this->storyFactory->generateStories(storyCount: 3, roomCount: 5, surfaceCount: 4);

        foreach ($stories as $story) {
            $manager->persist($story);
        }

        $manager->flush();
    }
}
