<?php

namespace App\Event\Entity;

use App\Alumni\Enum\NetworkState;
use App\Event\Enum\OrganizerType;
use App\System\Entity\DescriptionTrait;
use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use App\User\Entity\User;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class EventOrganizer
{

    use IdTrait;
    use LabelTrait;
    use DescriptionTrait;
    use TimestampTrait;

    #[ORM\Column(type: Types::STRING, length: 32, enumType: OrganizerType::class, options: ['default' => OrganizerType::MEMBER])]
    private ?OrganizerType $type = OrganizerType::MEMBER;

    /**
     * @return NetworkState|null
     */
    public function getType(): ?OrganizerType
    {
        return $this->type;
    }

    /**
     * @param OrganizerType|null $type
     * @return EventOrganizer
     */
    public function setType(?OrganizerType $type): static
    {
        $this->type = $type;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'organizer')]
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

    #[ORM\OneToMany(targetEntity: UnitMessage::class, mappedBy: 'sender')]
    private Collection $writtenMessages;

    /**
     * @return Collection<int, UnitMessage>
     */
    public function getWrittenMessages(): Collection
    {
        return $this->writtenMessages;
    }

    #[ORM\ManyToMany(targetEntity: EventUnit::class, mappedBy: 'organizers')]
    private Collection $eventUnits;

    public function addEventUnit(EventUnit $eventUnit): static
    {
        if (!$this->eventUnits->contains($eventUnit)) {
            $this->eventUnits->add($eventUnit);
        }
        return $this;
    }

    /**
     * Wird nicht mehr von einem anderen Profil gefolgt (interne Methode)
     */
    public function removeEventUnit(EventUnit $eventUnit): static
    {
        if ($this->eventUnits->removeElement($eventUnit)) {
            if ($eventUnit->getOrganizers()->contains($this)) {
                $eventUnit->removeEventOrganizer($this);
            }
        }
        return $this;
    }

    public function __construct()
    {
        $this->writtenMessages = new ArrayCollection();
        $this->eventUnits = new ArrayCollection();
    }

}