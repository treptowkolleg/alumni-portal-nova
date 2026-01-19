<?php

namespace App\Blog\Entity;


use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\System\Entity\DescriptionTrait;
use App\System\Entity\UniqueLabelTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class BlogType
{

    use IdTrait;
    use UniqueLabelTrait;
    use DescriptionTrait;
    use TimestampTrait;

    #[ORM\Column(length: 255, unique: true)]
    #[Gedmo\Slug(fields: ['label'])]
    private ?string $slug = null;

    /**
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /*
     * Relations
     */

    #[ORM\OneToMany(targetEntity: BlogPost::class, mappedBy: 'type')]
    private Collection $posts;

    /**
     * @return Collection<int, BlogPost>
     */
    public function getPosts(): Collection
    {
        return $this->posts;
    }

    public function addPost(BlogPost $post): static
    {
        if (!$this->posts->contains($post)) {
            $this->posts->add($post);
            $post->setType($this);
        }
        return $this;
    }

    public function removePost(BlogPost $post): static
    {
        if ($this->posts->removeElement($post)) {
            if ($post->getType() === $this) {
                $post->setType(null);
            }
        }
        return $this;
    }

    /*
     * Methoden
     */

    public function __construct()
    {
        $this->posts = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->label;
    }


}