<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\SiteFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    private SiteFactory $siteFactory;

    public function __construct(SiteFactory $siteFactory)
    {
        $this->siteFactory = $siteFactory;
    }

    public function load(ObjectManager $manager): void
    {
        $sites = $this->siteFactory->generateSites(
            siteCount: 2,
            buildingCount: 2,
            storyCount: 3,
            roomCount: 5,
            surfaceCount: 4
        );

        foreach ($sites as $site) {
            $manager->persist($site);
        }

        $manager->flush();
    }
}
