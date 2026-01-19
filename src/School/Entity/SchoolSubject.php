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
class SchoolSubject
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

    #[ORM\Column(length: 128, unique: true)]
    #[Gedmo\Slug(fields: ['label'])]
    private ?string $slug = null;

    /*
     * Relations
     */

    #[ORM\ManyToMany(targetEntity: AlumniProfile::class, mappedBy: 'advancedCourses')]
    private Collection $alumniProfilesWithAdvancedCourses;

    #[ORM\ManyToMany(targetEntity: AlumniProfile::class, mappedBy: 'favoriteSubjects')]
    private Collection $alumniProfilesWithFavoriteSubjects;

    /**
     * @return Collection<int, AlumniProfile>
     */
    public function getAlumniProfilesWithAdvancedCourses(): Collection
    {
        return $this->alumniProfilesWithAdvancedCourses;
    }

    /**
     * @return Collection<int, AlumniProfile>
     */
    public function getAlumniProfilesWithFavoriteSubjects(): Collection
    {
        return $this->alumniProfilesWithFavoriteSubjects;
    }

    // --- Methoden fuer Leistungskurse ---

    /**
     * Fuegt ein AlumniProfil zu denjenigen hinzu, die dieses Fach als Leistungskurs belegt haben.
     * Achtung: Diese Methode sollte normalerweise nicht direkt verwendet werden.
     * Stattdessen sollte die Methode `addAdvancedCourse` in `AlumniProfile` verwendet werden.
     */
    public function addAlumniProfileWithAdvancedCourses(AlumniProfile $alumniProfile): static
    {
        if (!$this->alumniProfilesWithAdvancedCourses->contains($alumniProfile)) {
            $this->alumniProfilesWithAdvancedCourses->add($alumniProfile);
            // Die inverse Seite wird in der add-Methode von AlumniProfile gehandhabt
        }

        return $this;
    }

    /**
     * Entfernt ein AlumniProfil von denjenigen, die dieses Fach als Leistungskurs belegt haben.
     * Achtung: Diese Methode sollte normalerweise nicht direkt verwendet werden.
     * Stattdessen sollte die Methode `removeAdvancedCourse` in `AlumniProfile` verwendet werden.
     */
    public function removeAlumniProfileWithAdvancedCourses(AlumniProfile $alumniProfile): static
    {
        if ($this->alumniProfilesWithAdvancedCourses->removeElement($alumniProfile)) {
            // Die inverse Seite wird in der remove-Methode von AlumniProfile gehandhabt
        }

        return $this;
    }

    // --- Methoden fuer Lieblingsfaecher ---

    /**
     * Fuegt ein AlumniProfil zu denjenigen hinzu, die dieses Fach als Lieblingsfach angegeben haben.
     * Achtung: Diese Methode sollte normalerweise nicht direkt verwendet werden.
     * Stattdessen sollte die Methode `addFavoriteSubject` in `AlumniProfile` verwendet werden.
     */
    public function addAlumniProfileWithFavoriteSubjects(AlumniProfile $alumniProfile): static
    {
        if (!$this->alumniProfilesWithFavoriteSubjects->contains($alumniProfile)) {
            $this->alumniProfilesWithFavoriteSubjects->add($alumniProfile);
            // Die inverse Seite wird in der add-Methode von AlumniProfile gehandhabt
        }

        return $this;
    }

    /**
     * Entfernt ein AlumniProfil von denjenigen, die dieses Fach als Lieblingsfach angegeben haben.
     * Achtung: Diese Methode sollte normalerweise nicht direkt verwendet werden.
     * Stattdessen sollte die Methode `removeFavoriteSubject` in `AlumniProfile` verwendet werden.
     */
    public function removeAlumniProfileWithFavoriteSubjects(AlumniProfile $alumniProfile): static
    {
        if ($this->alumniProfilesWithFavoriteSubjects->removeElement($alumniProfile)) {
            // Die inverse Seite wird in der remove-Methode von AlumniProfile gehandhabt
        }

        return $this;
    }

    /*
     * Methoden
     */

    public function __construct()
    {
        $this->alumniProfilesWithAdvancedCourses = new ArrayCollection();
        $this->alumniProfilesWithFavoriteSubjects = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getLabel();
    }

    /**
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }



}