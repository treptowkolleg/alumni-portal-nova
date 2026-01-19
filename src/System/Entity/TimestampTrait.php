<?php

namespace App\System\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Doctrine\DBAL\Types\Types;

trait TimestampTrait
{

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, options: ['default'=> 'CURRENT_TIMESTAMP'])]
    #[Gedmo\Timestampable(on: 'create')]
    public ?DateTimeImmutable $created = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    #[Gedmo\Timestampable(on: 'update')]
    public ?DateTimeImmutable $updated = null;

    /**
     * @return DateTimeImmutable|null
     */
    public function getCreated(): ?DateTimeImmutable
    {
        return $this->created;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getUpdated(): ?DateTimeImmutable
    {
        return $this->updated;
    }

}