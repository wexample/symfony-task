<?php

namespace Wexample\SymfonyTask\Tests\Integration;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Wexample\SymfonyTask\Entity\Task;
use Wexample\SymfonyTask\Enum\TaskStatus;
use Wexample\SymfonyTask\Repository\TaskRepository;
use Wexample\SymfonyTask\Tests\Fixtures\App\Entity\Member;
use Wexample\SymfonyTask\Tests\Fixtures\App\Entity\Project;

class TaskRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    private TaskRepository $tasks;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        (new SchemaTool($this->entityManager))->createSchema($this->entityManager->getMetadataFactory()->getAllMetadata());
        $this->tasks = self::getContainer()->get('test.task_repository');
    }

    public function testATaskIsOpenOnItsSubjectAndDatesNothingByItself(): void
    {
        $project = $this->persist(new Project());
        $task = $this->tasks->createNewTask('Publier', $project);

        $this->assertFalse($task->isDone());
        $this->assertSame(Project::class, $task->getEntityType());
        $this->assertTrue($project->getId()->equals($task->getEntityId()));
        $this->assertNull($task->getDateTouched());
    }

    public function testTheOpenOnesComeFirstThenTheLastTouched(): void
    {
        $project = $this->persist(new Project());
        $other = $this->persist(new Project());

        $this->task($project, 'Finie hier')->setStatus(TaskStatus::Done)->setDateClosed(new DateTime('2026-05-02'));
        $this->task($project, 'Sans date');
        $this->task($project, 'Ancienne')->setDateCreated(new DateTime('2026-01-01'));
        $this->task($project, 'Reprise')->setDateCreated(new DateTime('2025-01-01'))->setDateUpdated(new DateTime('2026-04-01'));
        $this->task($project, 'Finie sans date')->setStatus(TaskStatus::Done);
        $this->task($other, 'Ailleurs');
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->assertSame(
            ['Reprise', 'Ancienne', 'Sans date', 'Finie hier', 'Finie sans date'],
            array_map(static fn (Task $task): string => $task->getTitle(), $this->tasks->findBySubject($project))
        );
        $this->assertCount(6, $this->tasks->findBySubjectClass(Project::class));
    }

    public function testATaskIsFoundUnderItsOwnSubjectOnly(): void
    {
        $project = $this->persist(new Project());
        $other = $this->persist(new Project());
        $task = $this->task($project, 'Publier');
        $this->entityManager->flush();

        $this->assertSame($task, $this->tasks->findOneOfSubject($project, $task->getId()));
        $this->assertNull($this->tasks->findOneOfSubject($other, $task->getId()));
    }

    public function testATaskMayBeAboutNothing(): void
    {
        $project = $this->persist(new Project());
        $id = $this->persist($this->tasks->createNewTask('Racheter du café'))->getId();
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->assertFalse($this->tasks->find($id)->hasLinkedEntity());
        $this->assertSame([], $this->tasks->findBySubject($project));
        $this->assertSame([], $this->tasks->findBySubjectClass(Project::class));
    }

    public function testATaskIsItsAuthorsAndOutlivesThem(): void
    {
        $member = $this->persist(new Member());
        $id = $this->task($this->persist(new Project()), 'Publier')->setAuthor($member)->getId();
        $this->entityManager->flush();
        $this->entityManager->clear();

        $task = $this->tasks->find($id);
        $this->assertTrue($member->getId()->equals($task->getAuthor()->getId()));
        $this->assertSame('Jane', $task->getAuthorLabel());

        $this->entityManager->getConnection()->executeStatement('PRAGMA foreign_keys = ON');
        $this->entityManager->remove($task->getAuthor());
        $this->entityManager->flush();
        $this->entityManager->clear();

        $task = $this->tasks->find($id);
        $this->assertNull($task->getAuthor());
        $this->assertNull($task->getAuthorLabel());
    }

    public function testAStatusNobodyKnowsReadsAsOpen(): void
    {
        $this->assertSame(TaskStatus::Done, TaskStatus::fromWord('done'));
        $this->assertSame(TaskStatus::Open, TaskStatus::fromWord('en cours'));
        $this->assertSame(TaskStatus::Open, TaskStatus::fromWord(null));
    }

    private function task(
        Project $project,
        string $title
    ): Task {
        return $this->persist($this->tasks->createNewTask($title, $project));
    }

    /**
     * @template T of object
     *
     * @param T $entity
     *
     * @return T
     */
    private function persist(object $entity): object
    {
        $this->entityManager->persist($entity);

        return $entity;
    }
}
