<?php

namespace App\Alumni\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class StatusUpdate
{

    use IdTrait;
    use LabelTrait;
    use TimestampTrait;

    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: AlumniProfile::class, inversedBy: 'statusUpdates')]
    private AlumniProfile $alumniProfile;

    public function getAlumniProfile(): ?AlumniProfile
    {
        return $this->alumniProfile;
    }

    public function setAlumniProfile(?AlumniProfile $alumniProfile): self
    {
        $this->alumniProfile = $alumniProfile;

        return $this;
    }

    #[ORM\OneToMany(targetEntity: StatusComment::class, mappedBy: 'statusUpdate')]
    private Collection $statusComments;

    /**
     * @return Collection<int, StatusComment>
     */
    public function getStatusComments(): Collection
    {
        return $this->statusComments;
    }

    #[ORM\ManyToMany(targetEntity: AlumniProfile::class, mappedBy: 'statusUpdateLikes')]
    private Collection $likedBy;

    public function addLikedBy(AlumniProfile $profile): static
    {
        if(!$this->likedBy->contains($profile)) {
            $this->likedBy->add($profile);
        }
        return $this;
    }

    public function removeLikedBy(AlumniProfile $profile): static
    {
        if($this->likedBy->removeElement($profile)) {
            if($profile->getStatusUpdateLikes()->contains($this)) {
                $profile->unlikeStatusUpdate($this);
            }
        }
        return $this;
    }

    public function __construct()
    {
     $this->statusComments = new ArrayCollection();
     $this->likedBy = new ArrayCollection();
    }

}