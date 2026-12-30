# Tasks

`wexample/symfony-task` holds the work left on anything an application holds — a project, an app, a page —: what it is, where it stands, what is left to do. Showing them is the application's, or symfony-task-ds's.

## A task

`Task` (table `task`) names what it is about by class and identifier (`LinkedToEntityTrait` of symfony-helpers) rather than by relation, so that anything has tasks without a change to its table. It may be about nothing: a task on its own, which no subject's list shows.

- its title, and its body in markdown: the whole state of the work;
- its status, `TaskStatus`: `Open` or `Done`. `TaskStatus::fromWord()` reads a word coming from elsewhere, one nobody knows being open — work left is never hidden behind a word misspelt;
- whose it is, `author`: one of the application's users, whoever held the pen for them — null when nobody said, and once the user is deleted. `getAuthorLabel()` is what they are called, when their class has a `getDisplayName()`;
- when it was created, updated and closed, each null when nobody wrote it down. `getDateTouched()` is the last of them.

```php
$task = $taskRepository->createNewTask('Publish the first version', $project);
$task->setBody("## Left to do\n\n1. The changelog");
$entityManager->persist($task);
```

## Reading them

```php
$taskRepository->findBySubject($project);            // the open ones first, then the last touched
$taskRepository->findOneOfSubject($project, $id);    // null when it is another subject's
$taskRepository->findBySubjectClass(Project::class); // those of every project
$taskRepository->findByAuthor($user);                // a user's own, whatever they are about
$taskRepository->findOneOfAuthor($user, $id);        // null when it is another user's
```

The table comes with the bundle's mapping: generate and run a migration once, after saying which class the application's users are:

```yaml
doctrine:
    orm:
        resolve_target_entities:
            Wexample\SymfonyHelpers\Entity\Interfaces\UserEntityInterface: App\Entity\User
```
