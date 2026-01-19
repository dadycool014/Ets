<?php

namespace App\DataFixtures;

use App\Document\Session;
use Doctrine\Bundle\MongoDBBundle\Fixture\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $languages = ['English', 'French', 'Spanish', 'German', 'Italian'];
        $locations = ['Paris', 'London', 'Berlin', 'Madrid', 'Rome'];
        $times = ['09:00', '11:00', '14:00', '16:00'];

        for ($i = 0; $i < 20; $i++) {
            $session = new Session();
            $session->setLanguage($languages[array_rand($languages)]);
            $session->setLocation($locations[array_rand($locations)]);
            $session->setTime($times[array_rand($times)]);
            $session->setCapacity(rand(10, 50));

            $date = new \DateTime();
            $date->modify('+' . rand(1, 30) . ' days');
            $session->setDate($date);

            $manager->persist($session);
        }

        $manager->flush();
    }
}
