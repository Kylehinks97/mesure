<?php declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Building;
use App\Entity\Project;
use App\Entity\Room;
use App\Entity\Site;
use App\Entity\Story;
use App\Factory\ProjectFactory;
use App\Factory\SiteFactory;
use App\Factory\StoryFactory;
use PHPUnit\Framework\TestCase;

class ProjectTest extends TestCase
{
    public Project $project;

    public function setUp(): void
    {
        $this->project = (new ProjectFactory())->generateProject(
            siteCount: 1,
            buildingCount: 2,
            storyCount: 2,
            roomCount: 10,
            surfaceCount: 4,
        );
    }

    public function test_can_add_and_remove_a_site(): void
    {
        $site = new Site('test', []);

        $this->project->addSite($site);

        $this->assertCount(2, $this->project->getSites());

        $this->project->removeSite($site);

        $this->assertCount(1, $this->project->getSites());
    }

    public function test_can_add_and_remove_multiple_buildings(): void
    {
        $newSites = [
            new Site('test1', []),
            new Site('test2', []),
        ];

        $this->project->addSites($newSites);

        $this->assertCount(3, $this->project->getSites());

        $this->project->removeSites($newSites);

        $this->assertCount(1, $this->project->getSites());
    }
}
