<?php

namespace App\User\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class UserMessage
{

    use IdTrait;
    use LabelTrait;
    use TimestampTrait;

    #[ORM\Column(type: Types::TEXT)]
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
     * @return UserMessage
     */
    public function setContent(?string $content): UserMessage
    {
        $this->content = $content;
        return $this;
    }

    /*
     * Relations
     */

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'writtenMessages')]
    private User $sender;

    public function getSender(): ?User
    {
        return $this->sender;
    }

    public function setSender(?User $sender): self
    {
        $this->sender = $sender;

        return $this;
    }

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'receivedMessages')]
    private User $receiver;

    public function getReceiver(): ?User
    {
        return $this->receiver;
    }

    public function setReceiver(?User $receiver): self
    {
        $this->receiver = $receiver;

        return $this;
    }


}