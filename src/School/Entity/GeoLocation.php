<?php

namespace App\School\Entity;

use App\Alumni\Entity\AlumniProfile;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\System\Entity\UniqueLabelTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class GeoLocation
{

    /*
     * Bausteine
     */

    use IdTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

    #[ORM\Column(length: 5, unique: true)]
    private ?string $plz = null;

    #[ORM\Column(length: 255)]
    private ?string $state = null;

    #[ORM\Column(length: 255)]
    private ?string $county = null;

    #[ORM\Column(length: 255)]
    private ?string $geo2d = null;

    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: School::class, mappedBy: 'location')]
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
            $school->setLocation($this);
        }
        return $this;
    }

    public function removeSchool(School $school): static
    {
        if ($this->schools->removeElement($school)) {
            if ($school->getLocation() === $this) {
                $school->setLocation(null);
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
        return $this->plz;
    }

    /**
     * @return string|null
     */
    public function getPlz(): ?string
    {
        return $this->plz;
    }

    /**
     * @param string|null $plz
     * @return GeoLocation
     */
    public function setPlz(?string $plz): GeoLocation
    {
        $this->plz = $plz;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getState(): ?string
    {
        return $this->state;
    }

    /**
     * @param string|null $state
     * @return GeoLocation
     */
    public function setState(?string $state): GeoLocation
    {
        $this->state = $state;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCounty(): ?string
    {
        return $this->county;
    }

    /**
     * @param string|null $county
     * @return GeoLocation
     */
    public function setCounty(?string $county): GeoLocation
    {
        $this->county = $county;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getGeo2d(): ?string
    {
        return $this->geo2d;
    }

    /**
     * @param string|null $geo2d
     * @return GeoLocation
     */
    public function setGeo2d(?string $geo2d): GeoLocation
    {
        $this->geo2d = $geo2d;
        return $this;
    }


}