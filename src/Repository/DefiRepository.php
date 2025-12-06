<?php

namespace App\Repository;

use App\Entity\Defi;
use App\Entity\EtatModerationEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Defi>
 */
class DefiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Defi::class);
    }

    public function findRandomValide(): ?Defi
    {
        $defis = $this->createQueryBuilder('d')
            ->where('d.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::VALIDE)
            ->getQuery()
            ->getResult();

        if (empty($defis)) {
            return null;
        }

        return $defis[array_rand($defis)];
    }

    public function findAllValides()
    {
        return $this->createQueryBuilder('d')
            ->where('d.etatModeration = :etat')
            ->setParameter('etat', EtatModerationEnum::VALIDE)
            ->orderBy('d.dateCreation', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

