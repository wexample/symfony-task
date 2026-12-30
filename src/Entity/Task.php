<?php

namespace Wexample\SymfonyTask\Entity;

use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Wexample\SymfonyHelpers\Entity\AbstractEntity;
use Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface;
use Wexample\SymfonyHelpers\Entity\Traits\HasBodyTrait;
use Wexample\SymfonyHelpers\Entity\Traits\HasTitleTrait;
use Wexample\SymfonyHelpers\Entity\Traits\LinkedToEntityTrait;
use Wexample\SymfonyTask\Enum\TaskStatus;
use Wexample\SymfonyTask\Repository\TaskRepository;

/**
 * Something left to do on what the application holds, named by class and
 * identifier (`LinkedToEntityTrait`) rather than by relation: anything can have
 * tasks without a change to its table.
 *
 * Its body is markdown: the whole state of the work, what is done and what is
 * left. A date nobody wrote down is null, never made up.
 */
#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[ORM\Table(name: 'task')]
#[ORM\Index(columns: ['entity_type', 'entity_id', 'status'])]
class Task extends AbstractEntity
{
    use HasBodyTrait;
    use HasTitleTrait;
    use LinkedToEntityTrait;

    #[ORM\Column(type: Types::STRING, length: 16, enumType: TaskStatus::class)]
    protected TaskStatus $status = TaskStatus::Open;

    /**
     * Whose it is, an agent having held the pen for them or not. Null when
     * nobody said, and for a user since deleted.
     */
    #[ORM\ManyToOne(targetEntity: UserEntityInterface::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserEntityInterface $author = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateCreated = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateUpdated = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateClosed = null;

    public function getStatus(): TaskStatus
    {
        return $this->status;
    }

    public function setStatus(TaskStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function isDone(): bool
    {
        return TaskStatus::Done === $this->status;
    }

    public function getAuthor(): ?UserEntityInterface
    {
        return $this->author;
    }

    public function setAuthor(?UserEntityInterface $author): static
    {
        $this->author = $author;

        return $this;
    }

    /** What its author is called where they are shown, when their class says. */
    public function getAuthorLabel(): ?string
    {
        return $this->author && method_exists($this->author, 'getDisplayName')
            ? $this->author->getDisplayName()
            : null;
    }

    public function getDateCreated(): ?DateTimeInterface
    {
        return $this->dateCreated;
    }

    public function setDateCreated(?DateTimeInterface $dateCreated): static
    {
        $this->dateCreated = $dateCreated;

        return $this;
    }

    public function getDateUpdated(): ?DateTimeInterface
    {
        return $this->dateUpdated;
    }

    public function setDateUpdated(?DateTimeInterface $dateUpdated): static
    {
        $this->dateUpdated = $dateUpdated;

        return $this;
    }

    public function getDateClosed(): ?DateTimeInterface
    {
        return $this->dateClosed;
    }

    public function setDateClosed(?DateTimeInterface $dateClosed): static
    {
        $this->dateClosed = $dateClosed;

        return $this;
    }

    /** When something last happened to it, as far as it was written down. */
    public function getDateTouched(): ?DateTimeInterface
    {
        return $this->dateClosed ?? $this->dateUpdated ?? $this->dateCreated;
    }
}
