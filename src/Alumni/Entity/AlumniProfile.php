<?php

namespace App\Alumni\Entity;

use App\Alumni\Enum\NetworkState;
use App\Alumni\Enum\ProfileType;
use App\Alumni\Repository\AlumniProfileRepository;
use App\School\Entity\School;
use App\School\Entity\SchoolSubject;
use App\School\Entity\University;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\User\Entity\User;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AlumniProfileRepository::class)]
class AlumniProfile
{

    /*
     * Bausteine
     */

    use IdTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

    #[ORM\Column(length: 16, nullable: true)]
    private ?string $nickname = null;

    /**
     * @return string|null
     */
    public function getNickname(): ?string
    {
        return $this->nickname;
    }

    /**
     * @param string|null $nickname
     * @return AlumniProfile
     */
    public function setNickname(?string $nickname): static
    {
        $this->nickname = $nickname;
        return $this;
    }

    #[ORM\Column(type: Types::INTEGER, length: 4)]
    private ?int $inYear = null;

    /**
     * @return int|null
     */
    public function getInYear(): ?int
    {
        return $this->inYear;
    }

    /**
     * @param int|null $inYear
     * @return AlumniProfile
     */
    public function setInYear(?int $inYear): static
    {
        $this->inYear = $inYear;
        return $this;
    }

    #[ORM\Column(type: Types::INTEGER, length: 4, nullable: true)]
    private ?int $outYear = null;

    /**
     * @return int|null
     */
    public function getOutYear(): ?int
    {
        return $this->outYear;
    }

    /**
     * @param int|null $outYear
     * @return AlumniProfile
     */
    public function setOutYear(?int $outYear): static
    {
        $this->outYear = $outYear;
        return $this;
    }

    #[ORM\Column(type: Types::STRING, length: 32, enumType: NetworkState::class)]
    private ?NetworkState $networkState = null;

    /**
     * @return NetworkState|null
     */
    public function getNetworkState(): ?NetworkState
    {
        return $this->networkState;
    }

    /**
     * @param NetworkState|null $networkState
     * @return AlumniProfile
     */
    public function setNetworkState(?NetworkState $networkState): AlumniProfile
    {
        $this->networkState = $networkState;
        return $this;
    }

    #[ORM\Column(type: Types::STRING, length: 32, enumType: ProfileType::class)]
    private ?ProfileType $type = null;

    /**
     * @return ProfileType|null
     */
    public function getType(): ?ProfileType
    {
        return $this->type;
    }

    /**
     * @param ProfileType|null $type
     * @return $this
     */
    public function setType(?ProfileType $type): static
    {
        $this->type = $type;
        return $this;
    }

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $about = null;

    /**
     * @return string|null
     */
    public function getAbout(): ?string
    {
        return $this->about;
    }

    /**
     * @param string|null $about
     * @return AlumniProfile
     */
    public function setAbout(?string $about): AlumniProfile
    {
        $this->about = $about;
        return $this;
    }

    #[ORM\Column(nullable: true)]
    private ?string $studium = null;

    /**
     * @return string|null
     */
    public function getStudium(): ?string
    {
        return $this->studium;
    }

    /**
     * @param string|null $studium
     * @return AlumniProfile
     */
    public function setStudium(?string $studium): AlumniProfile
    {
        $this->studium = $studium;
        return $this;
    }

    /*
     * Relations
     */

    #[ORM\ManyToMany(targetEntity: StatusUpdate::class, inversedBy: 'likedBy')]
    private Collection $statusUpdateLikes;

    /**
     * @return Collection<int, StatusUpdate>
     */
    public function getStatusUpdateLikes(): Collection
    {
        return $this->statusUpdateLikes;
    }

    public function likeStatusUpdate(StatusUpdate $statusUpdate): static
    {
        if(!$this->statusUpdateLikes->contains($statusUpdate)) {
            $this->statusUpdateLikes->add($statusUpdate);
            $statusUpdate->addLikedBy($this);
        }
        return $this;
    }

    public function unlikeStatusUpdate(StatusUpdate $statusUpdate): static
    {
        if($this->statusUpdateLikes->removeElement($statusUpdate)) {
            $statusUpdate->removeLikedBy($this);
        }
        return $this;
    }

    #[ORM\ManyToMany(targetEntity: AlumniProfile::class, inversedBy: 'followedBy')]
    private Collection $followers;

    #[ORM\ManyToMany(targetEntity: AlumniProfile::class, mappedBy: 'followers')]
    private Collection $followedBy;

    /**
     * @return Collection<int, AlumniProfile>
     */
    public function getFollowers(): Collection
    {
        return $this->followers;
    }

    /**
     * Profil folgt einem anderen Profil
     */
    public function follow(AlumniProfile $profileToFollow): static
    {
        if (!$this->followers->contains($profileToFollow)) {
            $this->followers->add($profileToFollow);
            $profileToFollow->addFollowedBy($this);
        }

        return $this;
    }

    /**
     * Profil entfolgt einem anderen Profil
     */
    public function unfollow(AlumniProfile $profileToUnfollow): static
    {
        if ($this->followers->removeElement($profileToUnfollow)) {
            $profileToUnfollow->removeFollowedBy($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, AlumniProfile>
     */
    public function getFollowedBy(): Collection
    {
        return $this->followedBy;
    }

    /**
     * Wird von einem anderen Profil gefolgt (interne Methode)
     */
    private function addFollowedBy(AlumniProfile $follower): static
    {
        if (!$this->followedBy->contains($follower)) {
            $this->followedBy->add($follower);
        }
        return $this;
    }

    /**
     * Wird nicht mehr von einem anderen Profil gefolgt (interne Methode)
     */
    private function removeFollowedBy(AlumniProfile $follower): static
    {
        if ($this->followedBy->removeElement($follower)) {
            if ($follower->getFollowers()->contains($this)) {
                $follower->unfollow($this);
            }
        }
        return $this;
    }

    /**
     * Prüft, ob dieses Profil einem anderen Profil folgt
     */
    public function isFollowing(AlumniProfile $profile): bool
    {
        return $this->followers->contains($profile);
    }

    /**
     * Prüft, ob dieses Profil von einem anderen Profil gefolgt wird
     */
    public function isFollowedBy(AlumniProfile $profile): bool
    {
        return $this->followedBy->contains($profile);
    }

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'alumniProfiles')]
    private User $user;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: School::class, inversedBy: 'alumniProfiles')]
    private ?School $school = null;

    /**
     * @return School|null
     */
    public function getSchool(): ?School
    {
        return $this->school;
    }

    /**
     * @param School|null $school
     * @return AlumniProfile
     */
    public function setSchool(?School $school): static
    {
        $this->school = $school;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: University::class, inversedBy: 'alumniProfiles')]
    private University $university;

    /**
     * @return University
     */
    public function getUniversity(): University
    {
        return $this->university;
    }

    /**
     * @param University $university
     * @return AlumniProfile
     */
    public function setUniversity(University $university): static
    {
        $this->university = $university;
        return $this;
    }

    #[ORM\ManyToMany(targetEntity: SchoolSubject::class, inversedBy: 'alumniProfilesWithFavoriteSubjects')]
    #[ORM\JoinTable(name: 'alumni_profile_favorite_subject')]
    private Collection $favoriteSubjects;

    /**
     * @return Collection<int, SchoolSubject>
     */
    public function getFavoriteSubjects(): Collection
    {
        return $this->favoriteSubjects;
    }

    /**
     * Fuegt ein Lieblingsfach hinzu.
     * Stellt sicher, dass die Beziehung auf beiden Seiten korrekt gesetzt wird.
     */
    public function addFavoriteSubject(SchoolSubject $subject): static
    {
        if (!$this->favoriteSubjects->contains($subject)) {
            $this->favoriteSubjects->add($subject);
            $subject->addAlumniProfileWithFavoriteSubjects($this); // Inverse Seite aktualisieren
        }

        return $this;
    }

    /**
     * Entfernt ein Lieblingsfach.
     * Stellt sicher, dass die Beziehung auf beiden Seiten korrekt entfernt wird.
     */
    public function removeFavoriteSubject(SchoolSubject $subject): static
    {
        if ($this->favoriteSubjects->removeElement($subject)) {
            $subject->removeAlumniProfileWithFavoriteSubjects($this); // Inverse Seite aktualisieren
        }

        return $this;
    }

    #[ORM\ManyToMany(targetEntity: SchoolSubject::class, inversedBy: 'alumniProfilesWithAdvancedCourses')]
    #[ORM\JoinTable(name: 'alumni_profile_advanced_course')]
    private Collection $advancedCourses;

    /**
     * @return Collection<int, SchoolSubject>
     */
    public function getAdvancedCourses(): Collection
    {
        return $this->advancedCourses;
    }

    /**
     * Fuegt ein Leistungskurs-Fach hinzu.
     * Stellt sicher, dass die Beziehung auf beiden Seiten korrekt gesetzt wird.
     */
    public function addAdvancedCourse(SchoolSubject $subject): static
    {
        if (!$this->advancedCourses->contains($subject)) {
            $this->advancedCourses->add($subject);
            $subject->addAlumniProfileWithAdvancedCourses($this); // Inverse Seite aktualisieren
        }

        return $this;
    }

    /**
     * Entfernt ein Leistungskurs-Fach.
     * Stellt sicher, dass die Beziehung auf beiden Seiten korrekt entfernt wird.
     */
    public function removeAdvancedCourse(SchoolSubject $subject): static
    {
        if ($this->advancedCourses->removeElement($subject)) {
            $subject->removeAlumniProfileWithAdvancedCourses($this); // Inverse Seite aktualisieren
        }

        return $this;
    }

    #[ORM\OneToMany(targetEntity: StatusComment::class, mappedBy: 'alumniProfile')]
    private Collection $statusComments;

    /**
     * @return Collection<int, StatusComment>
     */
    public function getStatusComments(): Collection
    {
        return $this->statusComments;
    }

    #[ORM\OneToMany(targetEntity: StatusUpdate::class, mappedBy: 'alumniProfile')]
    private Collection $statusUpdates;

    /**
     * @return Collection<int, StatusUpdate>
     */
    public function getStatusUpdates(): Collection
    {
        return $this->statusUpdates;
    }


    /*
     * Methoden
     */

    public function __construct()
    {
        $this->followers = new ArrayCollection();
        $this->followedBy = new ArrayCollection();
        $this->advancedCourses = new ArrayCollection();
        $this->favoriteSubjects = new ArrayCollection();
        $this->statusComments = new ArrayCollection();
        $this->statusUpdates = new ArrayCollection();
        $this->statusUpdateLikes = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getUser()?->getDisplayedName();
    }

}