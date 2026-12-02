<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\Soiree;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    public function rechercheParUtilisateurEtSoiree(Utilisateur $utilisateur, Soiree $soiree): ?Reservation
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.reserve = :utilisateur')
            ->andWhere('e.prend_part = :soiree')
            ->setParameter('utilisateur', $utilisateur)
            ->setParameter('soiree', $soiree)
            ->getQuery()
            ->getOneOrNullResult();
    }

//    /**
//     * @return Reservation[] Returns an array of Reservation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Reservation
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
