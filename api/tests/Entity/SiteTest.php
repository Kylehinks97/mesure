<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Building;
use App\Entity\Room;
use App\Entity\Site;
use App\Entity\Story;
use App\Factory\SiteFactory;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class SiteTest extends TestCase
{
    public Site $site;

    public function setUp(): void
    {
        $this->site = (new SiteFactory())->generateSite(
            buildingCount: 2,
            storyCount: 2,
            roomCount: 10,
            surfaceCount: 4,
        );
    }

    public function test_can_add_and_remove_a_building(): void
    {
        $building = new Building('test', []);

        $this->site->addBuilding($building);

        $this->assertCount(3, $this->site->getBuildings());

        $this->site->removeBuilding($building);

        $this->assertCount(2, $this->site->getBuildings());
    }

    public function test_can_add_and_remove_multiple_buildings(): void
    {
        $newBuildings = [
            new Building('test1', []),
            new Building('test2', []),
        ];

        $this->site->addBuildings($newBuildings);

        $this->assertCount(4, $this->site->getBuildings());

        $this->site->removeBuildings($newBuildings);

        $this->assertCount(2, $this->site->getBuildings());
    }
}
