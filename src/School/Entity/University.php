<?php

namespace App\School\Entity;


use App\Alumni\Entity\AlumniProfile;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;


#[ORM\Entity]
class University
{

    /*
     * Bausteine
     */

    use IdTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $shortTitle = null;

    #[ORM\Column(length: 128, unique: true)]
    #[Gedmo\Slug(fields: ['shortTitle'])]
    private $slug;

    #[ORM\Column(length: 100)]
    private ?string $county = null;

    #[ORM\Column(length: 255)]
    private ?string $city = null;

    #[ORM\Column(length: 5)]
    private ?string $plz = null;

    #[ORM\Column(length: 255)]
    private ?string $street = null;

    #[ORM\Column(length: 255)]
    private ?string $website = null;


    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: AlumniProfile::class, mappedBy: 'university')]
    private Collection $alumniProfiles;


    /**
     * @return Collection<int, AlumniProfile>
     */
    public function getAlumniProfiles(): Collection
    {
        return $this->alumniProfiles;
    }

    public function addAlumniProfile(AlumniProfile $alumniProfile): static
    {
        if (!$this->alumniProfiles->contains($alumniProfile)) {
            $this->alumniProfiles->add($alumniProfile);
            $alumniProfile->setUniversity($this);
        }
        return $this;
    }

    public function removeAlumniProfile(AlumniProfile $alumniProfile): static
    {
        if ($this->alumniProfiles->removeElement($alumniProfile)) {
            if ($alumniProfile->getUniversity() === $this) {
                $alumniProfile->setUniversity(null);
            }
        }
        return $this;
    }

    /*
     * Methoden
     */

    public function __toString(): string
    {
        return $this->shortTitle;
    }

    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string|null $title
     * @return University
     */
    public function setTitle(?string $title): University
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getShortTitle(): ?string
    {
        return $this->shortTitle;
    }

    /**
     * @param string|null $shortTitle
     * @return University
     */
    public function setShortTitle(?string $shortTitle): University
    {
        $this->shortTitle = $shortTitle;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getSlug()
    {
        return $this->slug;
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
     * @return University
     */
    public function setCounty(?string $county): University
    {
        $this->county = $county;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCity(): ?string
    {
        return $this->city;
    }

    /**
     * @param string|null $city
     * @return University
     */
    public function setCity(?string $city): University
    {
        $this->city = $city;
        return $this;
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
     * @return University
     */
    public function setPlz(?string $plz): University
    {
        $this->plz = $plz;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getStreet(): ?string
    {
        return $this->street;
    }

    /**
     * @param string|null $street
     * @return University
     */
    public function setStreet(?string $street): University
    {
        $this->street = $street;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getWebsite(): ?string
    {
        return $this->website;
    }

    /**
     * @param string|null $website
     * @return University
     */
    public function setWebsite(?string $website): University
    {
        $this->website = $website;
        return $this;
    }

}