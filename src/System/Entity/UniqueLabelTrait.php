<?php

namespace App\System\Entity;

use Doctrine\ORM\Mapping as ORM;

trait UniqueLabelTrait
{

    #[ORM\Column(length: 255, unique: true)]
    private ?string $label = null;

    /**
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label;
    }

    /**
     * @param string|null $label
     */
    public function setLabel(?string $label): static
    {
        $this->label = $label;
        return $this;
    }

}