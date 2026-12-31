<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Metric;
use App\Entity\Observation;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('test@wykresix.pl');
        $user->setPasswordHash(password_hash('Haslo123!', PASSWORD_BCRYPT));
        $manager->persist($user);

        $category = new Category();
        $category->setName('Sylwetka');
        $category->setUser($user);
        $manager->persist($category);

        $bodyFat = new Metric();
        $bodyFat->setName('Tkanka tłuszczowa');
        $bodyFat->setUnit('%');
        $bodyFat->setMinValue(3.0);
        $bodyFat->setMaxValue(60.0);
        $bodyFat->setCategory($category);
        $manager->persist($bodyFat);

        $weight = new Metric();
        $weight->setName('Masa ciała');
        $weight->setUnit('kg');
        $weight->setMinValue(30.0);
        $weight->setMaxValue(250.0);
        $weight->setCategory($category);
        $manager->persist($weight);

        $waist = new Metric();
        $waist->setName('Obwód pasa');
        $waist->setUnit('cm');
        $waist->setMinValue(40.0);
        $waist->setMaxValue(200.0);
        $waist->setCategory($category);
        $manager->persist($waist);

        $bfValues = [
            16.8, 16.7, 16.8, 16.6, 16.5, 16.6, 16.4, 16.3, 16.4, 16.2,
            16.1, 16.2, 16.0, 15.9, 16.0, 15.9, 15.8, 15.9, 15.8, 15.7,
            15.6, 15.7, 15.6, 15.5, 15.6, 15.5, 15.4, 15.5, 15.4, 15.4,
        ];

        $today = new \DateTimeImmutable('today');

        foreach ($bfValues as $index => $value) {
            $daysAgo = 29 - $index;
            $date = $today->modify("-{$daysAgo} days");

            $obs = new Observation();
            $obs->setUser($user);
            $obs->setMetric($bodyFat);
            $obs->setMeasuredAt($date);
            $obs->setValue($value);
            $obs->setNote($index % 5 === 0 ? 'Pomiar poranny na czczo' : null);
            $manager->persist($obs);

            if ($index % 2 === 0) {
                $weightObs = new Observation();
                $weightObs->setUser($user);
                $weightObs->setMetric($weight);
                $weightObs->setMeasuredAt($date);
                $weightObs->setValue(round(80.5 - ($index * 0.07), 1));
                $manager->persist($weightObs);
            }

            if ($index % 3 === 0) {
                $waistObs = new Observation();
                $waistObs->setUser($user);
                $waistObs->setMetric($waist);
                $waistObs->setMeasuredAt($date);
                $waistObs->setValue(round(84.0 - ($index * 0.07), 1));
                $manager->persist($waistObs);
            }
        }

        $manager->flush();
    }
}
