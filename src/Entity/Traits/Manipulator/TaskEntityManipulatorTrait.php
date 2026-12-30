<?php

namespace Wexample\SymfonyTask\Entity\Traits\Manipulator;

use Wexample\SymfonyTask\Entity\Task;
use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;

trait TaskEntityManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return Task::class;
    }
}
