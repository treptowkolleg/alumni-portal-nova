<?php

namespace App\Blog\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\ORM\Mapping as ORM;

use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Entity\File as EmbeddedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class BlogImage
{

    use IdTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

    #[Vich\UploadableField(
        mapping: 'user_images',
        fileNameProperty: 'image.name',
        size: 'image.size'
    )]
    #[Assert\Image(
        maxSize: '2M',
        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        maxWidth: 4000,
        maxHeight: 4000,
        mimeTypesMessage: 'Bitte ein gültiges Bildformat hochladen (JPEG, PNG, WEBP).',
        maxWidthMessage: 'Das Bild darf maximal 4000 Pixel breit sein.',
        maxHeightMessage: 'Das Bild darf maximal 4000 Pixel hoch sein.'
    )]
    private ?File $imageFile = null;

    #[ORM\Embedded(class: EmbeddedFile::class)]
    private ?EmbeddedFile $image = null;

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(?File $imageFile): static
    {
        $this->imageFile = $imageFile;
        if (null !== $imageFile) {
            $this->updated = new \DateTimeImmutable();
        }
        return $this;
    }

    public function getImage(): ?EmbeddedFile
    {
        return $this->image;
    }

    public function setImage(?EmbeddedFile $image): static
    {
        $this->image = $image;
        return $this;
    }

    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: BlogPost::class, inversedBy: 'images')]
    private BlogPost $post;

    public function getPost(): ?BlogPost
    {
        return $this->post;
    }

    public function setPost(?BlogPost $post): self
    {
        $this->post = $post;

        return $this;
    }


}