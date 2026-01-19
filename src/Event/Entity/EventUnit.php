<?php

namespace App\Event\Entity;

use App\System\Entity\DescriptionTrait;
use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class EventUnit
{

    use IdTrait;
    use LabelTrait;
    use DescriptionTrait;
    use TimestampTrait;

    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'eventUnits')]
    private Event $event;

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setEvent(?Event $event): self
    {
        $this->event = $event;
        return $this;
    }


    #[ORM\OneToMany(targetEntity: UnitMessage::class, mappedBy: 'eventUnit')]
    private Collection $writtenMessages;

    /**
     * @return Collection<int, UnitMessage>
     */
    public function getWrittenMessages(): Collection
    {
        return $this->writtenMessages;
    }

    #[ORM\ManyToMany(targetEntity: EventOrganizer::class, inversedBy: 'eventUnits')]
    private Collection $organizers;

    /**
     * @return Collection<int, EventOrganizer>
     */
    public function getOrganizers(): Collection
    {
        return $this->organizers;
    }

    public function addEventOrganizer(EventOrganizer $organizer): static
    {
        if (!$this->organizers->contains($organizer)) {
            $this->organizers->add($organizer);
            $organizer->addEventUnit($this);
        }

        return $this;
    }

    public function removeEventOrganizer(EventOrganizer $profileToUnfollow): static
    {
        if ($this->organizers->removeElement($profileToUnfollow)) {
            $profileToUnfollow->removeEventUnit($this);
        }

        return $this;
    }

    #[ORM\OneToMany(targetEntity: UnitFile::class, mappedBy: "unit", cascade: ["persist", "remove"])]
    private Collection $files;


    public function __construct()
    {
        $this->writtenMessages = new ArrayCollection();
        $this->organizers = new ArrayCollection();
        $this->files = new ArrayCollection();
    }

}