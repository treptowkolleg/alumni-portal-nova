<?php

namespace App\School\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\System\Entity\UniqueLabelTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class City
{

    /*
     * Bausteine
     */

    use IdTrait;
    use UniqueLabelTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

    #[ORM\Column(length: 255, unique: true)]
    #[Gedmo\Slug(fields: ['label'])]
    private ?string $slug = null;

    /**
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: School::class, mappedBy: 'cityLocation')]
    private Collection $schools;


    /**
     * @return Collection<int, School>
     */
    public function getSchools(): Collection
    {
        return $this->schools;
    }

    public function addSchool(School $school): static
    {
        if (!$this->schools->contains($school)) {
            $this->schools->add($school);
            $school->setCityLocation($this);
        }
        return $this;
    }

    public function removeSchool(School $school): static
    {
        if ($this->schools->removeElement($school)) {
            if ($school->getCityLocation() === $this) {
                $school->setCityLocation(null);
            }
        }
        return $this;
    }

    /*
     * Methoden
     */

    public function __construct()
    {
        $this->schools = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->label;
    }

}