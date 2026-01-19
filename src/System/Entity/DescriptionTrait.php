<?php

namespace App\System\Entity;

use Doctrine\ORM\Mapping as ORM;

trait DescriptionTrait
{

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }


}