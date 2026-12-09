<?php
namespace App\Repository;

use App\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class ContactRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Contact::class); }

    public function existsRecentlyForEmail(string $email, \DateTimeImmutable $since): bool
    {
        return null !== $this->createQueryBuilder('contact')
            ->select('contact.id')
            ->andWhere('LOWER(contact.email) = LOWER(:email)')
            ->andWhere('contact.dateOfCreation > :since')
            ->setParameter('email', $email)
            ->setParameter('since', $since)
            ->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }
}
