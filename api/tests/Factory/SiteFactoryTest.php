<?php declare(strict_types=1);

namespace App\Tests\Factory;

use App\Entity\Building;
use App\Entity\Project;
use App\Factory\SiteFactory;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class SiteFactoryTest extends TestCase
{
    public SiteFactory $siteFactory;

    public function setUp(): void
    {
        $this->siteFactory = new SiteFactory();
    }

    public function test_can_generate_a_site(): void
    {
        $site = $this->siteFactory->generateSite(
            buildingCount: 2,
            storyCount: 2,
            roomCount: 10,
            surfaceCount: 4,
            project: new Project('name', [])
        );

        foreach ($site->getBuildings() as $building) {
            $this->assertCount(2, $building->getStories());
        }
    }

    public function test_can_generate_multiple_sites(): void
    {
        $sites = $this->siteFactory->generateSites(
            siteCount: 2,
            buildingCount: 2,
            storyCount: 3,
            roomCount: 5,
            surfaceCount: 4,
            project: new Project('name', [])
        );

        $this->assertCount(2, $sites);
    }
}