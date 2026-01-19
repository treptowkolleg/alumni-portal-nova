<?php

namespace App\Event\Entity;


use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class EventCategory
{

    use IdTrait;
    use LabelTrait;
    use TimestampTrait;

    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'category')]
    private Collection $events;

    /**
     * @return Collection<int, Event>
     */
    public function getEvents(): Collection
    {
        return $this->events;
    }

    public function __construct()
    {
        $this->events = new ArrayCollection();
    }

}