<?php

namespace App\System\Entity;

use App\Event\Entity\UnitMessage;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait ContentTrait
{

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): static
    {
        $this->content = $content;
        return $this;
    }


}