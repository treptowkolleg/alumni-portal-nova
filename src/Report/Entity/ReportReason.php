<?php

namespace App\Report\Entity;

use App\System\Entity\IdTrait;
use App\System\Entity\TimestampTrait;
use App\System\Entity\UniqueLabelTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class ReportReason
{

    use IdTrait;
    use UniqueLabelTrait;
    use TimestampTrait;

}