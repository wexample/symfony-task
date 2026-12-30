<?php

namespace Wexample\SymfonyTask\Repository;

use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;
use Wexample\SymfonyHelpers\Entity\Interfaces\AbstractEntityInterface;
use Wexample\SymfonyHelpers\Repository\AbstractRepository;
use Wexample\SymfonyTask\Entity\Task;
use Wexample\SymfonyTask\Entity\Traits\Manipulator\TaskEntityManipulatorTrait;
use Wexample\SymfonyTask\Enum\TaskStatus;

/**
 * The tasks of what they are about, whatever its class.
 *
 * @method Task|null find($id, $lockMode = null, $lockVersion = null)
 */
class TaskRepository extends AbstractRepository
{
    use TaskEntityManipulatorTrait;

    /** An open task, on $subject or on nothing in particular. */
    public function createNewTask(
        string $title,
        ?AbstractEntityInterface $subject = null
    ): Task {
        $task = (new Task())->setTitle($title);

        return $subject ? $task->setLinkedEntity($subject) : $task;
    }

    /**
     * @return list<Task> the open ones first, then the last touched, those
     *                    nobody dated at the end of their run
     */
    public function findBySubject(AbstractEntityInterface $subject): array
    {
        return $this->createQueryBuilder('task')
            ->addSelect('CASE WHEN task.status = :open THEN 0 ELSE 1 END AS HIDDEN closed')
            ->addSelect('COALESCE(task.dateClosed, task.dateUpdated, task.dateCreated) AS HIDDEN touched')
            // Said apart: where a null falls in an order is the database's to choose.
            ->addSelect('CASE WHEN COALESCE(task.dateClosed, task.dateUpdated, task.dateCreated) IS NULL THEN 1 ELSE 0 END AS HIDDEN undated')
            ->where('task.entityType = :type')
            ->andWhere('task.entityId = :id')
            ->setParameter('open', TaskStatus::Open)
            ->setParameter('type', $this->typeOf($subject))
            ->setParameter('id', $subject->getId(), UuidType::NAME)
            ->orderBy('closed', 'ASC')
            ->addOrderBy('undated', 'ASC')
            ->addOrderBy('touched', 'DESC')
            ->addOrderBy('task.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** That task, and only if it is one of $subject's. */
    public function findOneOfSubject(
        AbstractEntityInterface $subject,
        Uuid $id
    ): ?Task {
        return $this->findOneBy([
            'id' => $id,
            'entityType' => $this->typeOf($subject),
            'entityId' => $subject->getId(),
        ]);
    }

    /**
     * @param class-string $class
     *
     * @return list<Task> those of every subject of that class
     */
    public function findBySubjectClass(string $class): array
    {
        return $this->findBy(['entityType' => $class]);
    }

    /** The class a subject is mapped as: a proxy's, the one it stands for. */
    private function typeOf(AbstractEntityInterface $subject): string
    {
        return $this->getEntityManager()->getClassMetadata($subject::class)->getName();
    }
}
