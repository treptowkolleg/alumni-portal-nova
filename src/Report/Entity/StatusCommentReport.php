<?php

namespace App\Report\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\LabelTrait;
use App\System\Entity\TimestampTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class StatusCommentReport
{

    use IdTrait;
    use LabelTrait;
    use TimestampTrait;

}