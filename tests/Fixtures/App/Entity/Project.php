<?php

namespace Wexample\SymfonyTask\Tests\Fixtures\App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;

/**
 * Something the application holds, with work left on it.
 */
#[ORM\Entity]
class Project extends AbstractEntity
{
}
