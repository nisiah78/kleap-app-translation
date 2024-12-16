<?php

    declare(strict_types=1);

    namespace App\Components;

    use App\Configuration\ActionUrl;
    use App\Configuration\Table\Table;
    use App\Configuration\Table\TableAction;
    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\ORM\Tools\Pagination\Paginator;
    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\Routing\RouterInterface;
    use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
    use Symfony\UX\LiveComponent\Attribute\LiveAction;
    use Symfony\UX\LiveComponent\Attribute\LiveArg;
    use Symfony\UX\LiveComponent\Attribute\LiveProp;
    use Symfony\UX\LiveComponent\DefaultActionTrait;
    use Symfony\UX\TwigComponent\Attribute\PostMount;

    #[AsLiveComponent('table', template: 'components/table.html.twig')]
class TableComponent extends AbstractController
{
    use DefaultActionTrait;

    #[LiveProp]
    public int $start = 0;
    #[LiveProp]
    public int $limit = 50;
    #[LiveProp]
    public int $total = 0;

    //  #[LiveProp(writable: true)]
    //  public Table $table;
    #[LiveProp]
    public int $maxPage = 0;
    #[LiveProp]
    public string $indexPath = '';
    #[LiveProp(writable: true)]
    public int $page = 1;
    /** @var array|ArrayCollection|Collection|ActionUrl[] */
    private array|ArrayCollection|Collection $actions = [];
    private bool $defaultActionsAdded = false;
    private ?Request $request;
    private Paginator $results;

    public function __construct(
        private readonly RouterInterface $router,
        public Table $table,
    ) {
    }

    /** @return  array|ArrayCollection|Collection|ActionUrl[] */
    public function getActions(): ArrayCollection|Collection|array
    {
        return $this->actions;
    }

    #[PostMount]
    public function postMount(): array
    {
        $this->results = $this->fetchResults();

        return [];
    }

    private function fetchResults(): ?Paginator
    {
        if (! isset($this->table)) {
            return null;
        }
        $queryBuilder = $this->table->getQueryBuilder();
        if (! $queryBuilder) {
            $queryBuilder = $this->table->getContentRepository()
                ->createQueryBuilder('content');

            $i = 0;
            foreach ($this->table->getCriterias() as $key => $value) {
                $queryBuilder
                    ->andWhere('content.' . $key . '=:key' . $i)
                    ->setParameter('key' . $i, $value);
                ++$i;
            }

            $queryBuilder->addOrderBy(
                'content.' . $this->table->getDefaultSortField(),
                $this->table->getDefaultSortDir()
            );
        }
        $this->start = $this->limit * ($this->page - 1);
        $queryBuilder->setFirstResult($this->start);
        $queryBuilder->setMaxResults($this->limit);

        $query     = $queryBuilder->getQuery();
        $paginator = new Paginator($query, true);

        $this->total   = $paginator->count();
        $this->maxPage = (int)round($paginator->count() / $this->limit);

        return $paginator;
    }

    public function getActionUrl(TableAction $action, $content = null, array $extraParams = []): string
    {
        $parameters = array_merge($action->getRouteParameters([
            'content' => $content,
        ]), $extraParams);

        return $this->router->generate($action->getRoute(), $parameters);
    }

    public function getColumns(): array
    {
        return $this->table->getColumns();
    }

    #[LiveAction]
    public function getResults(): Paginator
    {
        $this->results = $this->fetchResults();

        return $this->results;
    }

    #[LiveAction]
    public function setPage(#[LiveArg] int $page): void
    {
        $this->page = $page;
        $this->fetchResults();
    }

    public function setTable(Table $table): void
    {
        $this->table = $table;
    }

    public function getTable(): Table
    {
        return $this->table;
    }
}
