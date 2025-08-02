<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Task;

class TaskFixtures extends Fixture
{
public function load(ObjectManager $manager): void
{
    for ($i = 1; $i <= 6; $i++) {
    $task = new Task();
    $task->setTitle("Tâche n°$i");
    // Image aléatoire et gratuite (différente à chaque tâche)
    $task->setImage("https://picsum.photos/seed/task$i/300/150");
    $manager->persist($task);
}


    $manager->flush();
}

}
