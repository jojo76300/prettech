<?php

namespace App\Repository;

use App\Entity\Materiel;
use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

//    /**
//     * @return Materiel[] Returns an array of Materiel objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }
    public function findByFiltres(?Categorie $categorie, ?string $etat, ?string $motCle): array
    {
        $qb = $this->createQueryBuilder('m')
            ->innerJoin('m.categorie', 'c')->addSelect('c')
            ->orderBy('m.nom', 'ASC');

        if ($categorie) {
            $qb->andWhere('m.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($etat) {
            $qb->andWhere('m.etat = :etat')
                ->setParameter('etat', $etat);
        }

        if ($motCle) {
            $qb->andWhere('m.nom LIKE :motCle OR m.reference LIKE :motCle')
                ->setParameter('motCle', '%'.$motCle.'%');
        }

        return $qb->getQuery()->getResult();
    }

//    public function findOneBySomeField($value): ?Materiel
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
