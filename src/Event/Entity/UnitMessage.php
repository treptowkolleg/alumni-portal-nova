<?php

namespace App\Event\Entity;

use App\System\Entity\ContentTrait;
use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class UnitMessage
{

    use IdTrait;
    use ContentTrait;
    use TimestampTrait;

    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: EventUnit::class, inversedBy: 'writtenMessages')]
    private EventUnit $eventUnit;

    public function getEventUnit(): ?EventUnit
    {
        return $this->eventUnit;
    }

    public function setEventUnit(?EventUnit $eventUnit): self
    {
        $this->eventUnit = $eventUnit;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: EventOrganizer::class, inversedBy: 'writtenMessages')]
    private EventOrganizer $sender;

    public function getSender(): ?EventOrganizer
    {
        return $this->sender;
    }

    public function setSender(?EventOrganizer $sender): self
    {
        $this->sender = $sender;

        return $this;
    }

}