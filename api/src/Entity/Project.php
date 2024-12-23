<?php

namespace App\Entity;

use App\Repository\ProjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
#[ORM\Table(name: 'project', schema: 'main')]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * @var Collection<int, Site>
     */
    #[ORM\OneToMany(targetEntity: Site::class, mappedBy: 'project', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $sites;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'projects')]
    #[ORM\JoinTable(name: 'main.user_project')]
    private Collection $users;

    public function __construct(string $name, array $sites)
    {
        $this->name = $name;
        $this->sites = new ArrayCollection($sites);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Site>
     */
    public function getSites(): Collection
    {
        return $this->sites;
    }

    public function addSite(Site $site): static
    {
        if (!$this->sites->contains($site)) {
            $this->sites->add($site);
            $site->setProject($this);
        }

        return $this;
    }

    public function removeSite(Site $site): void
    {
        $this->sites->removeElement($site);
    }

    public function removeSites(array $sites): void
    {
        foreach ($sites as $site) {
            if (!$site instanceof Site) {
                    throw new \RuntimeException('Site must be an instance of Site');
            }

            $this->sites->removeElement($site);
        }
    }

    public function addSites(array $sites): void
    {
        foreach ($sites as $site) {
            if (!$site instanceof Site) {
                throw new \RuntimeException('Site must be an instance of Site');
            }

            $this->sites->add($site);
        }
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addProject($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        $this->users->removeElement($user);
    }
}
