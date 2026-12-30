<?php

namespace Wexample\SymfonyTask\Tests\Fixtures\App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;

/**
 * The application's user.
 */
#[ORM\Entity]
class Member extends AbstractEntity implements UserEntityInterface
{
    #[ORM\Column(type: Types::STRING, length: 30)]
    protected string $displayName = 'Jane';

    public function getDisplayName(): string
    {
        return $this->displayName;
    }
}
