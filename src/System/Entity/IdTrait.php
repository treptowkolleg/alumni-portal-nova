<?php

namespace App\System\Entity;

use Doctrine\ORM\Mapping as ORM;

trait IdTrait
{


    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

}