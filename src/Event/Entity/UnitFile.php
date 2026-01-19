<?php

namespace App\Event\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class UnitFile
{

    use IdTrait;
    use TimestampTrait;

    #[ORM\ManyToOne(targetEntity: EventUnit::class, inversedBy: "files")]
    #[ORM\JoinColumn(nullable: false)]
    private EventUnit $unit;

    #[ORM\Column(length: 255)]
    private string $filename;

    #[ORM\Column(length: 255)]
    private string $path;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $mimeType = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $size = null;

    // --- Getter & Setter ---

    public function getUnit(): EventUnit
    {
        return $this->unit;
    }

    public function setUnit(EventUnit $unit): self
    {
        $this->unit = $unit;
        return $this;
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): self
    {
        $this->filename = $filename;
        return $this;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): self
    {
        $this->path = $path;
        return $this;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(?string $mimeType): self
    {
        $this->mimeType = $mimeType;
        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): self
    {
        $this->size = $size;
        return $this;
    }

}