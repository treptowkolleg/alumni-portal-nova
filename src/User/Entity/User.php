<?php

namespace App\User\Entity;

use App\Alumni\Entity\AlumniProfile;
use App\Blog\Entity\BlogPost;
use App\Event\Entity\Event;
use App\Event\Entity\EventOrganizer;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\User\Enum\DisplayName;
use App\User\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use IdTrait;
    use TimestampTrait;


    #[ORM\Column(length: 128, unique: true)]
    #[Gedmo\Slug(fields: ['firstname', 'lastname'])]
    private ?string $slug = null;

    #[ORM\Column(length: 32)]
    private ?string $firstname = null;

    #[ORM\Column(length: 32)]
    private ?string $lastname = null;

    #[ORM\Column(length: 32, nullable: true, options: ['default' => DisplayName::FULL])]
    private ?DisplayName $displayName = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isVerified = false;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 1])]
    private bool $isActive = true;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isBlocked = false;

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isDeleted = false;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(nullable: true)]
    private ?string $currentProfession = null;

    #[ORM\Column(nullable: true)]
    private ?string $currentCompany = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $about = null;

    #[ORM\Column(nullable: true)]
    private ?string $portfolioLink = null;

    /**
     * @return string|null
     */
    public function getCurrentProfession(): ?string
    {
        return $this->currentProfession;
    }

    /**
     * @param string|null $currentProfession
     * @return User
     */
    public function setCurrentProfession(?string $currentProfession): User
    {
        $this->currentProfession = $currentProfession;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCurrentCompany(): ?string
    {
        return $this->currentCompany;
    }

    /**
     * @param string|null $currentCompany
     * @return User
     */
    public function setCurrentCompany(?string $currentCompany): User
    {
        $this->currentCompany = $currentCompany;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getAbout(): ?string
    {
        return $this->about;
    }

    /**
     * @param string|null $about
     * @return User
     */
    public function setAbout(?string $about): User
    {
        $this->about = $about;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getPortfolioLink(): ?string
    {
        return $this->portfolioLink;
    }

    /**
     * @param string|null $portfolioLink
     * @return User
     */
    public function setPortfolioLink(?string $portfolioLink): User
    {
        $this->portfolioLink = $portfolioLink;
        return $this;
    }

    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'user')]
    private Collection $events;

    /**
     * @return Collection<int, Event>
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    #[ORM\OneToMany(targetEntity: BlogPost::class, mappedBy: 'user')]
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
            $post->setUser($this);
        }
        return $this;
    }

    public function removePost(BlogPost $post): static
    {
        if ($this->posts->removeElement($post)) {
            if ($post->getUser() === $this) {
                $post->setUser(null);
            }
        }
        return $this;
    }

    #[ORM\OneToMany(targetEntity: UserImage::class, mappedBy: 'user')]
    private Collection $images;

    /**
     * @return Collection<int, UserImage>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(UserImage $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setUser($this);
        }
        return $this;
    }

    public function removeImage(UserImage $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getUser() === $this) {
                $image->setUser(null);
            }
        }
        return $this;
    }

    #[ORM\OneToMany(targetEntity: AlumniProfile::class, mappedBy: 'user')]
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
            $alumniProfile->setUser($this);
        }
        return $this;
    }

    public function removeAlumniProfile(AlumniProfile $alumniProfile): static
    {
        if ($this->alumniProfiles->removeElement($alumniProfile)) {
            if ($alumniProfile->getUser() === $this) {
                $alumniProfile->setUser(null);
            }
        }
        return $this;
    }

    #[ORM\OneToMany(targetEntity: UserMessage::class, mappedBy: 'sender')]
    private Collection $writtenMessages;

    /**
     * @return Collection<int, UserMessage>
     */
    public function getWrittenMessages(): Collection
    {
        return $this->writtenMessages;
    }

    #[ORM\OneToMany(targetEntity: UserMessage::class, mappedBy: 'receiver')]
    private Collection $receivedMessages;

    /**
     * @return Collection<int, UserMessage>
     */
    public function getReceivedMessages(): Collection
    {
        return $this->receivedMessages;
    }

    #[ORM\OneToMany(targetEntity: EventOrganizer::class, mappedBy: 'user')]
    private Collection $organizer;

    /**
     * @return Collection<int, EventOrganizer>
     */
    public function getOrganizer(): Collection
    {
        return $this->organizer;
    }

    /*
     * Getter und Setter
     */

    public function __construct()
    {
        $this->events = new ArrayCollection();
        $this->posts = new ArrayCollection();
        $this->images = new ArrayCollection();
        $this->alumniProfiles = new ArrayCollection();
        $this->writtenMessages = new ArrayCollection();
        $this->receivedMessages = new ArrayCollection();
        $this->organizer = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getDisplayedName();
    }

    /**
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }


    /**
     * @return string|null
     */
    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    /**
     * @param string|null $firstname
     */
    public function setFirstname(?string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    /**
     * @param string|null $lastname
     */
    public function setLastname(?string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getFullName(): string
    {
        return $this->firstname . " " . $this->lastname;
    }

    /**
     * @return DisplayName|null
     */
    public function getDisplayName(): ?DisplayName
    {
        return $this->displayName;
    }

    /**
     * @param DisplayName|null $displayName
     * @return User
     */
    public function setDisplayName(?DisplayName $displayName): User
    {
        $this->displayName = $displayName;
        return $this;
    }

    public function getDisplayedName(): string
    {
        return match ($this->displayName) {
            DisplayName::LASTNAME => ucfirst($this->firstname[0]) . '. ' . $this->lastname,
            DisplayName::FIRSTNAME => $this->firstname . ' ' . ucfirst($this->lastname[0]) . '.',
            default => $this->firstname . ' ' . $this->lastname,
        };
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string)$this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    /**
     * @return bool
     */
    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    /**
     * @param bool $isVerified
     * @return User
     */
    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;
        return $this;
    }

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->isActive;
    }

    /**
     * @param bool $isActive
     * @return User
     */
    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
        return $this;
    }

    /**
     * @return bool
     */
    public function isBlocked(): bool
    {
        return $this->isBlocked;
    }

    /**
     * @param bool $isBlocked
     * @return User
     */
    public function setIsBlocked(bool $isBlocked): static
    {
        $this->isBlocked = $isBlocked;
        return $this;
    }

    /**
     * @return bool
     */
    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    /**
     * @param bool $isDeleted
     * @return User
     */
    public function setIsDeleted(bool $isDeleted): static
    {
        $this->isDeleted = $isDeleted;
        return $this;
    }

}

