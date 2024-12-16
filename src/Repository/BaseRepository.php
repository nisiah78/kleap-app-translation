<?php

declare(strict_types=1);

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepositoryInterface;
use Doctrine\DBAL\Exception as DBALException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Gedmo\Exception\InvalidMappingException;
use Gedmo\Sortable\Entity\Repository\SortableRepository;
use Gedmo\Sortable\SortableListener;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpKernel\KernelInterface;

abstract class BaseRepository extends SortableRepository implements ServiceEntityRepositoryInterface
{
    /**
     * Sortable listener on event manager.
     *
     * @var SortableListener
     */
    protected $listener;

    protected $config;
    protected $meta;
    protected string $entityClass;
    private EntityManagerInterface $manager;
    private ManagerRegistry $managerRegistry;

    public function __construct(
        ManagerRegistry $registry,
        protected ?KernelInterface $kernel,
        protected ParameterBagInterface $parameterBag,
        protected EntityManagerInterface $em,
    ) {
        $manager = $registry->getManagerForClass($this->getEntityClass());

        if (null === $manager) {
            return;
        }

        $this->manager = $this->em;
        $this->managerRegistry = $registry;

        parent::__construct($this->em, $this->em->getClassMetadata($this->getEntityClass()));

        $sortableListener = null;
        $evtMnglisteners = $this->_em->getEventManager()->getAllListeners();
        $config = [];
        foreach ($evtMnglisteners as $event => $listeners) {
            foreach ($listeners as $hash => $listener) {
                if (
                    is_object($listener) &&
                    method_exists($listener, 'getConfiguration') &&
                    ($conf = $listener->getConfiguration($manager, $this->meta->name)) &&
                    !in_array($conf, $config, true)
                ) {
                    $config = array_merge($conf, $config);
                }
                if ($listener instanceof SortableListener) {
                    $sortableListener = $listener;
                }
            }
        }
        if (is_null($sortableListener)) {
            throw new InvalidMappingException('This repository can be attached only to ORM sortable listener');
        }

        $this->listener = $sortableListener;
        $this->meta = $this->getClassMetadata();
        $this->config = $config;
    }

    abstract public function getEntityClass(): string;

    public function create()
    {
        return new ($this->getEntityClass())();
    }

    /**
     * @throws ORMException
     */
    public function save(object $entity, bool $flush = true): void
    {
        $this->_em->persist($entity);

        if ($flush) {
            $this->flush();
        }
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function flush(): void
    {
        $this->_em->flush();
    }

    /**
     * @throws ORMException
     */
    public function remove(object $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);

        if ($flush) {
            $this->flush();
        }
    }

    public function reconnectDoctrine(): void
    {
        $connection = $this->manager->getConnection();

        try {
            $connection->executeQuery($connection->getDatabasePlatform()->getDummySelectSQL());
        } catch (DBALException) {
            $connection->close();
            $connection->connect();
        }

        if (!$this->manager->isOpen()) {
            // @TODO: support multi managers
            $this->managerRegistry->resetManager();
        }
    }

    public function getBySortableGroups(array $groupValues = []): array
    {
        $query = $this->getBySortableGroupsQuery($groupValues);

        return $query->getResult();
    }

    public function getBySortableGroupsQuery(array $groupValues = []): Query
    {
        return $this->getBySortableGroupsQueryBuilder($groupValues)->getQuery();
    }

    public function getBySortableGroupsQueryBuilder(array $groupValues = []): QueryBuilder
    {
        $groups = isset($this->config['groups'])
            ? array_combine(array_values($this->config['groups']), array_keys($this->config['groups']))
            : [];
        foreach ($groupValues as $name => $value) {
            if (!in_array($name, $this->config['groups'])) {
                throw new InvalidArgumentException(
                    'Sortable group "' . $name . '" is not defined in Entity ' . $this->meta->name
                );
            }
            unset($groups[$name]);
        }
        if (count($groups) > 0) {
            throw new InvalidArgumentException(
                'You need to specify values for the following groups to select by sortable groups: '
                . implode(', ', array_keys($groups))
            );
        }

        $qb = $this->createQueryBuilder('n');
        if (!array_key_exists('position', $this->config)) {
            return $qb;
        }

        $qb->orderBy('n.' . $this->config['position']);
        $i = 1;
        foreach ($groupValues as $group => $value) {
            $qb->andWhere('n.' . $group . ' = :group' . $i)
                ->setParameter('group' . $i, $value);
            ++$i;
        }

        return $qb;
    }

    public function executeQueryBuilder(QueryBuilder $queryBuilder)
    {
        return $queryBuilder
            ->getQuery()
            ->getResult();
    }

    public function findOneSlug($slug, $id)
    {
        return $this->createQueryBuilder('p')
            ->setParameter('slug', $slug)
            ->setParameter('id', $id)
            ->andWhere('p.id != :id')
            ->andWhere('p.slug = :slug')
            ->getQuery()
            ->getResult();
    }

    public function findOneIncludingArchive(array $criteria)
    {
        $filters = $this->_em->getFilters();
        if ($filters->isEnabled('softdeleteable')) {
            $filters->disable('softdeleteable');
        }

        return $this->findOneBy($criteria);
    }

    /**
     * Prepare attributes for entity
     * replace foreign keys with entity instances.
     *
     * @param array $attributes entity attributes
     *
     * @return array modified attributes values
     */
    public function prepareAttributes(array $attributes)
    {
        foreach ($attributes as $fieldName => &$fieldValue) {
            if ('@id' === $fieldName) {
                $attributes['id'] = preg_replace("/\/api\/.{0,}\//", '', $fieldValue);
            }
            // if the class has association manyto... or oneto...
            if (!$this->getClassMetadata()->hasAssociation($fieldName)) {
                continue;
            }

            $association = $this->getClassMetadata()
                ->getAssociationMapping($fieldName);

            if (is_null($fieldValue)) {
                continue;
            }

            $fieldValue = $this->getEntityManager()
                ->getReference($association['targetEntity'], $fieldValue);

            unset($fieldValue);
        }

        return $attributes;
    }

    public function getEntityManager()
    {
        return parent::getEntityManager(); // TODO: Change the autogenerated stub
    }
}
