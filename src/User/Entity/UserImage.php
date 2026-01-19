<?php

namespace App\User\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\User\Repository\UserImageRepository;
use Doctrine\ORM\Mapping as ORM;

use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Entity\File as EmbeddedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserImageRepository::class)]
class UserImage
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
        maxWidthMessage: 'Das Bild darf maximal 2000 Pixel breit sein.',
        maxHeightMessage: 'Das Bild darf maximal 2000 Pixel hoch sein.'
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

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'images')]
    private User $user;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

}