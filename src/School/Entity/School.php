<?php

namespace App\School\Entity;

use App\Alumni\Entity\AlumniProfile;
use App\Blog\Entity\BlogPost;
use App\Event\Entity\Event;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class School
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
    private ?string $titleSoundEx = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $county = null;

    #[ORM\Column(length: 128, unique: true)]
    #[Gedmo\Slug(fields: ['title'])]
    private $slug;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $district = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $subDistrict = null;

    #[ORM\Column(length: 5, nullable: true)]
    private ?string $plz = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $street = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bsn = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lat = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lon = null;


    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: AlumniProfile::class, mappedBy: 'school')]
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
            $alumniProfile->setSchool($this);
        }
        return $this;
    }

    public function removeAlumniProfile(AlumniProfile $alumniProfile): static
    {
        if ($this->alumniProfiles->removeElement($alumniProfile)) {
            if ($alumniProfile->getSchool() === $this) {
                $alumniProfile->setSchool(null);
            }
        }
        return $this;
    }

    #[ORM\OneToMany(targetEntity: BlogPost::class, mappedBy: 'school')]
    private Collection $posts;


    /**
     * @return Collection<int, BlogPost>
     */
    public function getPosts(): Collection
    {
        return $this->posts;
    }

    public function addPost(BlogPost $post): static
    {
        if (!$this->posts->contains($post)) {
            $this->posts->add($post);
            $post->setSchool($this);
        }
        return $this;
    }

    public function removePost(BlogPost $post): static
    {
        if ($this->posts->removeElement($post)) {
            if ($post->getSchool() === $this) {
                $post->setSchool(null);
            }
        }
        return $this;
    }

    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'school')]
    private Collection $events;


    /**
     * @return Collection<int, Event>
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    #[ORM\ManyToOne(targetEntity: GeoLocation::class, inversedBy: 'schools')]
    private GeoLocation $location;

    public function getLocation(): ?GeoLocation
    {
        return $this->location;
    }

    public function setLocation(?GeoLocation $location): self
    {
        $this->location = $location;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: City::class, inversedBy: 'schools')]
    private City $cityLocation;

    public function getCityLocation(): ?City
    {
        return $this->cityLocation;
    }

    public function setCityLocation(?City $city): self
    {
        $this->cityLocation = $city;

        return $this;
    }

    /*
    * Methoden
    */

    public function __construct()
    {
        $this->alumniProfiles = new ArrayCollection();
        $this->posts = new ArrayCollection();
        $this->events = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->title;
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
     * @return School
     */
    public function setTitle(?string $title): School
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getTitleSoundEx(): ?string
    {
        return $this->titleSoundEx;
    }

    /**
     * @param string|null $titleSoundEx
     * @return School
     */
    public function setTitleSoundEx(?string $titleSoundEx): School
    {
        $this->titleSoundEx = $titleSoundEx;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     * @return School
     */
    public function setDescription(?string $description): School
    {
        $this->description = $description;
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
     * @return School
     */
    public function setCounty(?string $county): School
    {
        $this->county = $county;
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
    public function getCity(): ?string
    {
        return $this->city;
    }

    /**
     * @param string|null $city
     * @return School
     */
    public function setCity(?string $city): School
    {
        $this->city = $city;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getDistrict(): ?string
    {
        return $this->district;
    }

    /**
     * @param string|null $district
     * @return School
     */
    public function setDistrict(?string $district): School
    {
        $this->district = $district;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getSubDistrict(): ?string
    {
        return $this->subDistrict;
    }

    /**
     * @param string|null $subDistrict
     * @return School
     */
    public function setSubDistrict(?string $subDistrict): School
    {
        $this->subDistrict = $subDistrict;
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
     * @return School
     */
    public function setPlz(?string $plz): School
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
     * @return School
     */
    public function setStreet(?string $street): School
    {
        $this->street = $street;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getBsn(): ?string
    {
        return $this->bsn;
    }

    /**
     * @param string|null $bsn
     * @return School
     */
    public function setBsn(?string $bsn): School
    {
        $this->bsn = $bsn;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @param string|null $url
     * @return School
     */
    public function setUrl(?string $url): School
    {
        $this->url = $url;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getLat(): ?string
    {
        return $this->lat;
    }

    /**
     * @param string|null $lat
     * @return School
     */
    public function setLat(?string $lat): School
    {
        $this->lat = $lat;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getLon(): ?string
    {
        return $this->lon;
    }

    /**
     * @param string|null $lon
     * @return School
     */
    public function setLon(?string $lon): School
    {
        $this->lon = $lon;
        return $this;
    }


}