<?php

namespace App\Alumni\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class StatusComment
{

    use IdTrait;
    use LabelTrait;
    use TimestampTrait;


    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: StatusUpdate::class, inversedBy: 'statusComments')]
    private ?StatusUpdate $statusUpdate = null;

    public function getStatusUpdate(): ?StatusUpdate
    {
        return $this->statusUpdate;
    }

    public function setStatusUpdate(?StatusUpdate $statusUpdate): self
    {
        $this->statusUpdate = $statusUpdate;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: StatusComment::class, inversedBy: 'children')]
    private ?StatusComment $parent = null;

    public function getParent(): ?StatusComment
    {
        return $this->parent;
    }

    public function setParent(?StatusComment $parent): self
    {
        $this->parent = $parent;

        return $this;
    }

    #[ORM\OneToMany(targetEntity: StatusComment::class, mappedBy: 'parent')]
    private Collection $children;

    /**
     * @return Collection<int, StatusComment>
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    #[ORM\ManyToOne(targetEntity: AlumniProfile::class, inversedBy: 'statusComments')]
    private ?AlumniProfile $alumniProfile = null;

    public function getAlumniProfile(): ?AlumniProfile
    {
        return $this->alumniProfile;
    }

    public function setAlumniProfile(?AlumniProfile $alumniProfile): self
    {
        $this->alumniProfile = $alumniProfile;

        return $this;
    }

    /*
     * Methoden
     */

    public function __construct()
    {
        $this->children = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->label;
    }

}