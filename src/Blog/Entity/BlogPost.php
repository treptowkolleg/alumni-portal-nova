<?php

namespace App\Blog\Entity;

use App\Blog\Enum\BlogPostWorkflow;
use App\School\Entity\School;
use App\System\Entity\DescriptionTrait;
use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use App\System\Entity\UniqueLabelTrait;
use App\User\Entity\User;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity]
class BlogPost
{

    use IdTrait;
    use LabelTrait;
    use DescriptionTrait;
    use TimestampTrait;

    /*
     * Attribute
     */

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

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $content = null;

    /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string|null $content
     * @return BlogPost
     */
    public function setContent(?string $content): BlogPost
    {
        $this->content = $content;
        return $this;
    }

    #[ORM\Column(length: 32, options: ['default' => BlogPostWorkflow::DRAFT])]
    private ?BlogPostWorkflow $workflow = BlogPostWorkflow::DRAFT;

    /**
     * @return BlogPostWorkflow|null
     */
    public function getWorkflow(): ?BlogPostWorkflow
    {
        return $this->workflow;
    }

    /**
     * @param BlogPostWorkflow|null $workflow
     * @return BlogPost
     */
    public function setWorkflow(?BlogPostWorkflow $workflow): static
    {
        $this->workflow = $workflow;
        return $this;
    }

    public function canBe(BlogPostWorkflow $workflow): bool
    {
        return match($this->workflow) {
            BlogPostWorkflow::DRAFT => match($workflow) {
                BlogPostWorkflow::DRAFT, BlogPostWorkflow::PUBLISHED, BlogPostWorkflow::DEFERRED => false,
                BlogPostWorkflow::REVIEWED => true,
            },
            BlogPostWorkflow::REVIEWED => match($workflow) {
                BlogPostWorkflow::DRAFT, BlogPostWorkflow::PUBLISHED, BlogPostWorkflow::DEFERRED => true,
                BlogPostWorkflow::REVIEWED => false,
            },
            BlogPostWorkflow::PUBLISHED => match($workflow) {
                BlogPostWorkflow::PUBLISHED, BlogPostWorkflow::REVIEWED, BlogPostWorkflow::DEFERRED, BlogPostWorkflow::DRAFT => false,
            },
            BlogPostWorkflow::DEFERRED => match($workflow) {
                BlogPostWorkflow::PUBLISHED, BlogPostWorkflow::DRAFT, BlogPostWorkflow::DEFERRED => false,
                BlogPostWorkflow::REVIEWED => true,
            },
        };
    }


    #[ORM\Column(type: Types::BOOLEAN, options: ['default' => 0])]
    private bool $isDeleted = false;

    /**
     * @return bool
     */
    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    /**
     * @param bool $isDeleted
     * @return BlogPost
     */
    public function setIsDeleted(bool $isDeleted): static
    {
        $this->isDeleted = $isDeleted;
        return $this;
    }

    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'posts')]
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

    #[ORM\ManyToOne(targetEntity: BlogCategory::class, inversedBy: 'posts')]
    private BlogCategory $category;

    public function getCategory(): ?BlogCategory
    {
        return $this->category;
    }

    public function setCategory(?BlogCategory $category): self
    {
        $this->category = $category;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: BlogType::class, inversedBy: 'posts')]
    private BlogType $type;

    public function getType(): ?BlogType
    {
        return $this->type;
    }

    public function setType(?BlogType $type): self
    {
        $this->type = $type;

        return $this;
    }

    #[ORM\OneToMany(targetEntity: BlogImage::class, mappedBy: 'post')]
    private Collection $images;

    /**
     * @return Collection<int, BlogImage>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(BlogImage $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setPost($this);
        }
        return $this;
    }

    public function removeImage(BlogImage $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getPost() === $this) {
                $image->setPost(null);
            }
        }
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: School::class, inversedBy: 'posts')]
    private School $school;

    /**
     * @return School
     */
    public function getSchool(): School
    {
        return $this->school;
    }

    /**
     * @param School $school
     * @return BlogPost
     */
    public function setSchool(School $school): static
    {
        $this->school = $school;
        return $this;
    }

    /*
     * Methoden
     */

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->label;
    }

}