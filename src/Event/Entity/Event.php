<?php

namespace App\Event\Entity;

use App\School\Entity\School;
use App\System\Entity\ContentTrait;
use App\System\Entity\DescriptionTrait;
use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use App\User\Entity\User;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Entity\File as EmbeddedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Event
{

    use IdTrait;
    use LabelTrait;
    use DescriptionTrait;
    use ContentTrait;
    use TimestampTrait;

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

    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isDeleted = false;

    /**
     * @return bool
     */
    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    public ?DateTimeImmutable $validFrom = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    public ?DateTimeImmutable $validThrough = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    public ?DateTimeImmutable $startDate = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    public ?DateTimeImmutable $endDate = null;

    #[ORM\Column]
    public ?float $price = 0;

    #[ORM\Column]
    public ?string $currency = "EUR";

    #[ORM\Column(nullable: true)]
    public ?string $ticketUrl = null;

    #[Vich\UploadableField(
        mapping: 'event_images',
        fileNameProperty: 'image.name',
        size: 'image.size'
    )]
    #[Assert\Image(
        maxSize: '2M',
        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        maxWidth: 4000,
        maxHeight: 4000,
        mimeTypesMessage: 'Bitte ein gültiges Bildformat hochladen (JPEG, PNG, WEBP).',
        maxWidthMessage: 'Das Bild darf maximal 4000 Pixel breit sein.',
        maxHeightMessage: 'Das Bild darf maximal 4000 Pixel hoch sein.'
    )]
    private ?File $imageFile = null;

    #[ORM\Embedded(class: EmbeddedFile::class)]
    private ?EmbeddedFile $image = null;

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(?File $imageFile): static
    {
        $this->imageFile = $imageFile;
        if (null !== $imageFile) {
            $this->updated = new \DateTimeImmutable();
        }
        return $this;
    }

    public function getImage(): ?EmbeddedFile
    {
        return $this->image;
    }

    public function setImage(?EmbeddedFile $image): static
    {
        $this->image = $image;
        return $this;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getValidFrom(): ?DateTimeImmutable
    {
        return $this->validFrom;
    }

    /**
     * @param DateTimeImmutable|null $validFrom
     * @return Event
     */
    public function setValidFrom(?DateTimeImmutable $validFrom): Event
    {
        $this->validFrom = $validFrom;
        return $this;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getValidThrough(): ?DateTimeImmutable
    {
        return $this->validThrough;
    }

    /**
     * @param DateTimeImmutable|null $validThrough
     * @return Event
     */
    public function setValidThrough(?DateTimeImmutable $validThrough): Event
    {
        $this->validThrough = $validThrough;
        return $this;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return $this->startDate;
    }

    /**
     * @param DateTimeImmutable|null $startDate
     * @return Event
     */
    public function setStartDate(?DateTimeImmutable $startDate): Event
    {
        $this->startDate = $startDate;
        return $this;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getEndDate(): ?DateTimeImmutable
    {
        return $this->endDate;
    }

    /**
     * @param DateTimeImmutable|null $endDate
     * @return Event
     */
    public function setEndDate(?DateTimeImmutable $endDate): Event
    {
        $this->endDate = $endDate;
        return $this;
    }

    /**
     * @return float|null
     */
    public function getPrice(): ?float
    {
        return $this->price;
    }

    /**
     * @param float|null $price
     * @return Event
     */
    public function setPrice(?float $price): Event
    {
        $this->price = $price;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    /**
     * @param string|null $currency
     * @return Event
     */
    public function setCurrency(?string $currency): Event
    {
        $this->currency = $currency;
        return $this;
    }


    /**
     * @param bool $isDeleted
     * @return Event
     */
    public function setIsDeleted(bool $isDeleted): static
    {
        $this->isDeleted = $isDeleted;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'events')]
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

    #[ORM\ManyToOne(targetEntity: EventCategory::class, inversedBy: 'events')]
    private EventCategory $category;

    public function getCategory(): ?EventCategory
    {
        return $this->category;
    }

    public function setCategory(?EventCategory $category): self
    {
        $this->category = $category;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: School::class, inversedBy: 'events')]
    private School $school;

    /**
     * @return School
     */
    public function getSchool(): School
    {
        return $this->school;
    }

    /**
     * @param School $school
     * @return Event
     */
    public function setSchool(School $school): static
    {
        $this->school = $school;
        return $this;
    }

    #[ORM\OneToMany(targetEntity: EventUnit::class, mappedBy: 'event')]
    private Collection $eventUnits;

    /**
     * @return Collection<int, EventUnit>
     */
    public function getEventUnits(): Collection
    {
        return $this->eventUnits;
    }

    public function __construct()
    {
        $this->eventUnits = new ArrayCollection();
    }

}